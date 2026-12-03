<?php

/**
 * Staff documentation: markdown files under /documentation/.
 * A subfolder name is the category (documentation/events/how-to-create-event.md).
 * Optional front matter can override it:
 *
 * ---
 * category: Events
 * keywords: create event, program code
 * sort: 10
 * ---
 *
 * Lower `sort` values appear first within a category. Missing sort defaults to 100.
 * New .md files dropped via FTP appear on the next page load.
 */

function rm_documentation_dir(): string
{
    return dirname(__DIR__) . '/documentation';
}

/**
 * @return list<array{path: string, relative: string, filename: string, slug: string}>
 */
function rm_documentation_collect_files(): array
{
    $root = realpath(rm_documentation_dir());
    if ($root === false || !is_dir($root)) {
        return [];
    }

    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS)
    );

    $files = [];
    $prefix = $root . DIRECTORY_SEPARATOR;

    foreach ($iterator as $file) {
        if (!$file instanceof SplFileInfo || !$file->isFile()) {
            continue;
        }

        $resolved = $file->getRealPath();
        if ($resolved === false || !is_file($resolved)) {
            continue;
        }

        if (strpos($resolved, $prefix) !== 0) {
            continue;
        }

        if (strtolower((string) $file->getExtension()) !== 'md') {
            continue;
        }

        $relative = substr($resolved, strlen($prefix));
        $relative = str_replace('\\', '/', $relative);
        if ($relative === '' || strpos($relative, '..') !== false) {
            continue;
        }

        $filename = basename($relative);
        if (!preg_match('/^[a-zA-Z0-9][a-zA-Z0-9._-]*\.md$/', $filename)) {
            continue;
        }

        $files[] = [
            'path'     => $resolved,
            'relative' => $relative,
            'filename' => $filename,
            'slug'     => '',
        ];
    }

    return rm_documentation_assign_slugs($files);
}

/**
 * Unique filenames keep a short slug. Duplicates use the folder path.
 *
 * @param list<array{path: string, relative: string, filename: string, slug: string}> $files
 * @return list<array{path: string, relative: string, filename: string, slug: string}>
 */
function rm_documentation_assign_slugs(array $files): array
{
    $counts = [];
    foreach ($files as $file) {
        $base = strtolower((string) pathinfo($file['filename'], PATHINFO_FILENAME));
        $counts[$base] = ($counts[$base] ?? 0) + 1;
    }

    foreach ($files as $index => $file) {
        $base = strtolower((string) pathinfo($file['filename'], PATHINFO_FILENAME));
        if (($counts[$base] ?? 0) > 1) {
            $stem = strtolower((string) preg_replace('/\.md$/i', '', $file['relative']));
            $stem = str_replace('/', '--', $stem);
            $slug = preg_replace('/[^a-z0-9._-]/', '', $stem) ?? '';
        } else {
            $slug = $base;
        }

        $files[$index]['slug'] = $slug;
    }

    return array_values(array_filter(
        $files,
        static function (array $file): bool {
            return $file['slug'] !== '';
        }
    ));
}

/**
 * @return array{meta: array<string, string>, body: string}
 */
function rm_documentation_split_frontmatter(string $raw): array
{
    if (preg_match("/\A---\r?\n(.*?)\r?\n---\r?\n?(.*)\z/s", $raw, $matches) !== 1) {
        return [
            'meta' => [],
            'body' => $raw,
        ];
    }

    $meta = [];
    $lines = preg_split("/\r\n|\n|\r/", (string) $matches[1]) ?: [];
    foreach ($lines as $line) {
        if (preg_match('/^([A-Za-z0-9_-]+):\s*(.*)$/', trim((string) $line), $pair) !== 1) {
            continue;
        }

        $key = strtolower((string) $pair[1]);
        $value = trim((string) $pair[2]);
        $value = trim($value, "\"'");
        $meta[$key] = $value;
    }

    return [
        'meta' => $meta,
        'body' => (string) $matches[2],
    ];
}

/**
 * @param array<string, string> $meta
 * @return array{slug: string, label: string}
 */
function rm_documentation_category(string $relative, array $meta): array
{
    $raw = trim((string) ($meta['category'] ?? ''));
    if ($raw === '') {
        $parts = explode('/', str_replace('\\', '/', $relative));
        $raw = count($parts) > 1 ? (string) $parts[0] : 'general';
    }

    $slug = strtolower($raw);
    $slug = str_replace(['_', ' '], '-', $slug);
    $slug = preg_replace('/[^a-z0-9-]/', '', $slug) ?? '';
    $slug = preg_replace('/-+/', '-', $slug) ?? '';
    $slug = trim($slug, '-');
    if ($slug === '') {
        $slug = 'general';
    }

    return [
        'slug'  => $slug,
        'label' => ucwords(str_replace('-', ' ', $slug)),
    ];
}

function rm_documentation_category_tone(string $slug): string
{
    $known = [
        'events'       => 'indigo',
        'registration' => 'emerald',
        'guests'       => 'sky',
        'payments'     => 'amber',
        'media'        => 'violet',
        'email'        => 'rose',
        'general'      => 'slate',
    ];

    if (isset($known[$slug])) {
        return $known[$slug];
    }

    $palette = ['indigo', 'emerald', 'sky', 'amber', 'violet', 'rose', 'teal'];
    $index = abs((int) crc32($slug)) % count($palette);

    return $palette[$index];
}

function rm_documentation_category_rank(string $slug): int
{
    $order = [
        'events'       => 10,
        'registration' => 20,
        'guests'       => 30,
        'payments'     => 40,
        'media'        => 50,
        'email'        => 60,
        'general'      => 90,
    ];

    return $order[$slug] ?? 70;
}

/**
 * @param list<array<string, mixed>> $documents
 * @return list<array{slug: string, label: string, tone: string, count: int, documents: list<array<string, mixed>>}>
 */
function rm_group_documentation_documents(array $documents): array
{
    $groups = [];

    foreach ($documents as $document) {
        if (!is_array($document)) {
            continue;
        }

        $slug = (string) ($document['category_slug'] ?? 'general');
        if ($slug === '') {
            $slug = 'general';
        }

        if (!isset($groups[$slug])) {
            $groups[$slug] = [
                'slug'      => $slug,
                'label'     => (string) ($document['category'] ?? 'General'),
                'tone'      => (string) ($document['tone'] ?? 'slate'),
                'count'     => 0,
                'documents' => [],
            ];
        }

        $groups[$slug]['documents'][] = $document;
        $groups[$slug]['count']++;
    }

    foreach ($groups as $slug => $group) {
        usort(
            $groups[$slug]['documents'],
            static function (array $a, array $b): int {
                $sort = ((int) ($a['sort'] ?? 100)) <=> ((int) ($b['sort'] ?? 100));
                if ($sort !== 0) {
                    return $sort;
                }

                return strcasecmp((string) ($a['title'] ?? ''), (string) ($b['title'] ?? ''));
            }
        );
    }

    uasort(
        $groups,
        static function (array $a, array $b): int {
            $rank = rm_documentation_category_rank((string) $a['slug'])
                <=> rm_documentation_category_rank((string) $b['slug']);
            if ($rank !== 0) {
                return $rank;
            }

            return strcasecmp((string) $a['label'], (string) $b['label']);
        }
    );

    return array_values($groups);
}

/**
 * @return list<array<string, mixed>>
 */
function rm_list_documentation_documents(string $page_url): array
{
    $documents = [];

    foreach (rm_documentation_collect_files() as $file) {
        $raw = file_get_contents($file['path']);
        if (!is_string($raw)) {
            continue;
        }

        $parts = rm_documentation_split_frontmatter($raw);
        $meta = rm_documentation_file_meta($parts['body'], $file['filename']);
        $category = rm_documentation_category($file['relative'], $parts['meta']);
        $keywords = trim((string) ($parts['meta']['keywords'] ?? ''));
        $sort = rm_documentation_sort_value($parts['meta']['sort'] ?? null);
        if (!empty($parts['meta']['summary'])) {
            $meta['summary'] = rm_documentation_plain_excerpt((string) $parts['meta']['summary'], 180);
        }

        $search = strtolower(implode(' ', array_filter([
            $meta['title'],
            $meta['summary'],
            $file['filename'],
            $file['relative'],
            $category['label'],
            $category['slug'],
            $keywords,
        ])));
        $search = preg_replace('/\s+/', ' ', $search) ?? $search;

        $updated = (int) filemtime($file['path']);

        $documents[] = [
            'slug'          => $file['slug'],
            'filename'      => $file['filename'],
            'relative'      => $file['relative'],
            'title'         => $meta['title'],
            'summary'       => $meta['summary'],
            'keywords'      => $keywords,
            'sort'          => $sort,
            'category'      => $category['label'],
            'category_slug' => $category['slug'],
            'tone'          => rm_documentation_category_tone($category['slug']),
            'search'        => trim($search),
            'updated_at'    => $updated > 0 ? wp_date('j M Y', $updated) : '',
            'href'          => add_query_arg(
                [
                    'action' => 'documentation',
                    'doc'    => $file['slug'],
                ],
                $page_url
            ),
        ];
    }

    usort(
        $documents,
        static function (array $a, array $b): int {
            $sort = ((int) ($a['sort'] ?? 100)) <=> ((int) ($b['sort'] ?? 100));
            if ($sort !== 0) {
                return $sort;
            }

            return strcasecmp((string) $a['title'], (string) $b['title']);
        }
    );

    return $documents;
}

/**
 * Parse an optional front-matter sort value. Lower numbers appear first.
 */
function rm_documentation_sort_value($raw): int
{
    if ($raw === null || $raw === '') {
        return 100;
    }

    if (is_int($raw)) {
        return $raw;
    }

    if (is_float($raw)) {
        return (int) $raw;
    }

    $value = trim((string) $raw);
    if ($value === '' || !preg_match('/^-?\d+$/', $value)) {
        return 100;
    }

    return (int) $value;
}

function rm_documentation_slug_from_filename(string $filename): string
{
    if (!preg_match('/^([a-zA-Z0-9][a-zA-Z0-9._-]*)\.md$/i', $filename, $matches)) {
        return '';
    }

    return strtolower((string) $matches[1]);
}

function rm_get_documentation_slug(): string
{
    if (!isset($_GET['doc'])) {
        return '';
    }

    $slug = strtolower(sanitize_file_name(wp_unslash((string) $_GET['doc'])));
    $slug = preg_replace('/\.md$/i', '', $slug) ?? '';
    $slug = preg_replace('/[^a-z0-9._-]/', '', $slug) ?? '';

    return $slug;
}

function rm_get_documentation_filter_category(): string
{
    if (!isset($_GET['category'])) {
        return 'all';
    }

    $slug = strtolower(sanitize_title(wp_unslash((string) $_GET['category'])));
    $slug = preg_replace('/[^a-z0-9-]/', '', $slug) ?? '';

    return $slug === '' ? 'all' : $slug;
}

function rm_get_documentation_filter_query(): string
{
    if (!isset($_GET['q'])) {
        return '';
    }

    $query = sanitize_text_field(wp_unslash((string) $_GET['q']));
    if (strlen($query) > 120) {
        $query = substr($query, 0, 120);
    }

    return $query;
}

/**
 * Resolve a safe absolute path for a documentation slug, or null if missing/unsafe.
 */
function rm_documentation_resolve_path(string $slug): ?string
{
    $slug = strtolower(trim($slug));
    if ($slug === '' || !preg_match('/^[a-z0-9][a-z0-9._-]*$/', $slug)) {
        return null;
    }

    foreach (rm_documentation_collect_files() as $file) {
        if ($file['slug'] === $slug) {
            return $file['path'];
        }
    }

    return null;
}

/**
 * @return array{title: string, summary: string}
 */
function rm_documentation_file_meta(string $raw, string $filename): array
{
    $title = '';
    $summary = '';
    $lines = preg_split("/\r\n|\n|\r/", $raw) ?: [];

    foreach ($lines as $line) {
        $trimmed = trim((string) $line);
        if ($trimmed === '') {
            continue;
        }

        if ($title === '' && preg_match('/^#\s+(.+)$/', $trimmed, $matches)) {
            $title = trim((string) $matches[1]);
            continue;
        }

        if ($trimmed[0] === '#' || strpos($trimmed, '```') === 0 || strpos($trimmed, '---') === 0) {
            if ($title !== '' && $summary !== '') {
                break;
            }
            continue;
        }

        if ($title === '') {
            $title = rm_documentation_title_from_filename($filename);
        }

        if ($summary === '') {
            $summary = rm_documentation_plain_excerpt($trimmed);
            break;
        }
    }

    if ($title === '') {
        $title = rm_documentation_title_from_filename($filename);
    }

    return [
        'title'   => $title,
        'summary' => $summary,
    ];
}

function rm_documentation_title_from_filename(string $filename): string
{
    $base = (string) preg_replace('/\.md$/i', '', $filename);
    $base = str_replace(['-', '_', '.'], ' ', $base);
    $base = preg_replace('/\s+/', ' ', $base) ?? $base;

    return ucwords(trim($base));
}

function rm_documentation_plain_excerpt(string $text, int $max = 160): string
{
    $text = preg_replace('/[`*_>#\[\]\(\)!]/', '', $text) ?? $text;
    $text = preg_replace('/\s+/', ' ', trim($text)) ?? trim($text);

    if (strlen($text) <= $max) {
        return $text;
    }

    return rtrim(substr($text, 0, $max - 1)) . '…';
}

/**
 * @return array<string, mixed>
 */
function rm_load_documentation_document(string $slug): array
{
    $empty = [
        'ok'            => false,
        'slug'          => $slug,
        'filename'      => '',
        'title'         => '',
        'html'          => '',
        'category'      => '',
        'category_slug' => '',
        'tone'          => 'slate',
        'updated_at'    => '',
        'error'         => '',
    ];

    $path = rm_documentation_resolve_path($slug);
    if ($path === null) {
        $empty['error'] = 'This documentation page could not be found.';

        return $empty;
    }

    $raw = file_get_contents($path);
    if (!is_string($raw)) {
        $empty['error'] = 'This documentation page could not be read.';

        return $empty;
    }

    $root = realpath(rm_documentation_dir());
    $relative = $path;
    if ($root !== false && strpos($path, $root . DIRECTORY_SEPARATOR) === 0) {
        $relative = substr($path, strlen($root) + 1);
        $relative = str_replace('\\', '/', $relative);
    }

    $parts = rm_documentation_split_frontmatter($raw);
    $filename = basename($path);
    $meta = rm_documentation_file_meta($parts['body'], $filename);
    $body = preg_replace('/\A\s*#\s+[^\r\n]+(?:\r?\n)+/', '', $parts['body'], 1) ?? $parts['body'];
    $category = rm_documentation_category($relative, $parts['meta']);
    $updated = (int) filemtime($path);

    return [
        'ok'            => true,
        'slug'          => $slug,
        'filename'      => $filename,
        'title'         => $meta['title'],
        'html'          => rm_markdown_to_html($body, $slug, dirname($relative)),
        'category'      => $category['label'],
        'category_slug' => $category['slug'],
        'tone'          => rm_documentation_category_tone($category['slug']),
        'updated_at'    => $updated > 0 ? wp_date('j M Y', $updated) : '',
        'error'         => '',
    ];
}

function rm_markdown_to_html(string $markdown, string $doc_slug = '', string $doc_directory = ''): string
{
    if (!class_exists('Parsedown', false)) {
        require_once __DIR__ . '/lib/Parsedown.php';
    }

    /** @var Parsedown $parser */
    $parser = new Parsedown();
    $parser->setSafeMode(true);
    $parser->setBreaksEnabled(true);

    $html = $parser->text($markdown);
    if ($doc_slug !== '') {
        $html = rm_documentation_rewrite_image_srcs($html, $doc_slug, $doc_directory);
    }

    return wp_kses_post($html);
}

/**
 * Relative image paths are resolved beside the guide and served after login.
 */
function rm_documentation_rewrite_image_srcs(string $html, string $doc_slug, string $doc_directory): string
{
    $rewritten = preg_replace_callback(
        '/<img\b[^>]*\bsrc=(["\'])([^"\']+)\1/i',
        static function (array $matches) use ($doc_slug, $doc_directory): string {
            $src = html_entity_decode($matches[2], ENT_QUOTES, 'UTF-8');
            $url = rm_documentation_image_url($src, $doc_slug, $doc_directory);
            if ($url === '') {
                return $matches[0];
            }

            return str_replace($matches[2], esc_url($url), $matches[0]);
        },
        $html
    );

    return is_string($rewritten) ? $rewritten : $html;
}

function rm_documentation_image_url(string $src, string $doc_slug, string $doc_directory): string
{
    $file = rm_documentation_normalize_relative_path($src);
    if ($file === '') {
        return '';
    }

    if (rm_documentation_resolve_asset($doc_slug, $file, $doc_directory) === null) {
        return '';
    }

    return add_query_arg(
        [
            'action' => 'documentation-asset',
            'doc'    => $doc_slug,
            'file'   => $file,
        ],
        rm_page_url()
    );
}

function rm_documentation_normalize_relative_path(string $path): string
{
    $path = trim(str_replace('\\', '/', $path));
    if ($path === '' || preg_match('#^[a-z][a-z0-9+.-]*:#i', $path) === 1 || strpos($path, '//') === 0) {
        return '';
    }

    $path = ltrim($path, '/');
    $parts = [];
    foreach (explode('/', $path) as $part) {
        if ($part === '' || $part === '.') {
            continue;
        }
        if ($part === '..') {
            return '';
        }
        $parts[] = $part;
    }

    $path = implode('/', $parts);
    if ($path === '' || preg_match('#^[a-zA-Z0-9][a-zA-Z0-9._/-]*$#', $path) !== 1) {
        return '';
    }

    return $path;
}

function rm_get_documentation_asset_file(): string
{
    if (!isset($_GET['file'])) {
        return '';
    }

    return rm_documentation_normalize_relative_path(rawurldecode(wp_unslash((string) $_GET['file'])));
}

function rm_documentation_resolve_asset(string $slug, string $file, ?string $doc_directory = null): ?string
{
    $file = rm_documentation_normalize_relative_path($file);
    if ($file === '') {
        return null;
    }

    $doc_path = rm_documentation_resolve_path($slug);
    if ($doc_path === null) {
        return null;
    }

    $root = realpath(rm_documentation_dir());
    if ($root === false) {
        return null;
    }

    if ($doc_directory === null) {
        $relative = $doc_path;
        if (strpos($doc_path, $root . DIRECTORY_SEPARATOR) === 0) {
            $relative = substr($doc_path, strlen($root) + 1);
        }
        $doc_directory = dirname(str_replace('\\', '/', $relative));
    }

    $doc_directory = str_replace('\\', '/', $doc_directory);
    if ($doc_directory === '.' || $doc_directory === '') {
        $base = $root;
    } else {
        $base = $root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $doc_directory);
    }

    $candidate = $base . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $file);
    $resolved = realpath($candidate);
    if ($resolved === false || !is_file($resolved)) {
        return null;
    }

    $prefix = $root . DIRECTORY_SEPARATOR;
    if (strpos($resolved, $prefix) !== 0) {
        return null;
    }

    if (!isset(rm_documentation_image_types()[strtolower((string) pathinfo($resolved, PATHINFO_EXTENSION))])) {
        return null;
    }

    return $resolved;
}

/**
 * @return array<string, string>
 */
function rm_documentation_image_types(): array
{
    return [
        'gif'  => 'image/gif',
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png'  => 'image/png',
        'webp' => 'image/webp',
    ];
}

function rm_stream_documentation_asset(): void
{
    rm_require_login();

    $path = rm_documentation_resolve_asset(
        rm_get_documentation_slug(),
        rm_get_documentation_asset_file()
    );
    if ($path === null) {
        status_header(404);
        nocache_headers();
        exit;
    }

    $type = rm_documentation_image_types()[strtolower((string) pathinfo($path, PATHINFO_EXTENSION))] ?? 'application/octet-stream';
    $size = filesize($path);

    nocache_headers();
    header('Content-Type: ' . $type);
    header('X-Content-Type-Options: nosniff');
    if (is_int($size) && $size > 0) {
        header('Content-Length: ' . (string) $size);
    }

    readfile($path);
    exit;
}

/**
 * @return array<string, mixed>
 */
function rm_build_documentation_context(): array
{
    $page_url = rm_page_url();
    $slug = rm_get_documentation_slug();
    $documents = rm_list_documentation_documents($page_url);
    $groups = rm_group_documentation_documents($documents);
    $query = rm_get_documentation_filter_query();
    $category = rm_get_documentation_filter_category();

    $known = [];
    foreach ($groups as $group) {
        $known[(string) $group['slug']] = true;
    }
    if ($category !== 'all' && !isset($known[$category])) {
        $category = 'all';
    }

    $context = [
        'documentation_documents' => $documents,
        'documentation_groups'    => $groups,
        'documentation_list_href' => add_query_arg(['action' => 'documentation'], $page_url),
        'documentation_doc'       => null,
        'documentation_error'     => '',
        'documentation_query'     => $query,
        'documentation_category'  => $category,
    ];

    if ($slug === '') {
        return $context;
    }

    $loaded = rm_load_documentation_document($slug);
    if (!$loaded['ok']) {
        $context['documentation_error'] = $loaded['error'];

        return $context;
    }

    $back_args = ['action' => 'documentation'];
    if (!empty($loaded['category_slug'])) {
        $back_args['category'] = (string) $loaded['category_slug'];
    }
    if ($query !== '') {
        $back_args['q'] = $query;
    }

    $context['documentation_doc'] = $loaded;
    $context['documentation_list_href'] = add_query_arg($back_args, $page_url);

    return $context;
}
