<?php
$documents = isset($documentation_documents) && is_array($documentation_documents)
    ? $documentation_documents
    : [];
$groups = isset($documentation_groups) && is_array($documentation_groups)
    ? $documentation_groups
    : [];
$doc = isset($documentation_doc) && is_array($documentation_doc)
    ? $documentation_doc
    : null;
$list_href = $documentation_list_href ?? add_query_arg(['action' => 'documentation'], $page_url);
$doc_error = isset($documentation_error) ? (string) $documentation_error : '';
$doc_query = isset($documentation_query) ? (string) $documentation_query : '';
$doc_category = isset($documentation_category) ? (string) $documentation_category : 'all';
$doc_count = count($documents);

$rm_doc_tones = [
    'indigo' => [
        'band'  => 'bg-indigo-50',
        'label' => 'text-indigo-700',
        'icon'  => 'bg-indigo-100 text-indigo-700',
    ],
    'emerald' => [
        'band'  => 'bg-emerald-50',
        'label' => 'text-emerald-700',
        'icon'  => 'bg-emerald-100 text-emerald-700',
    ],
    'sky' => [
        'band'  => 'bg-sky-50',
        'label' => 'text-sky-700',
        'icon'  => 'bg-sky-100 text-sky-700',
    ],
    'amber' => [
        'band'  => 'bg-amber-50',
        'label' => 'text-amber-800',
        'icon'  => 'bg-amber-100 text-amber-800',
    ],
    'violet' => [
        'band'  => 'bg-violet-50',
        'label' => 'text-violet-700',
        'icon'  => 'bg-violet-100 text-violet-700',
    ],
    'rose' => [
        'band'  => 'bg-rose-50',
        'label' => 'text-rose-700',
        'icon'  => 'bg-rose-100 text-rose-700',
    ],
    'teal' => [
        'band'  => 'bg-teal-50',
        'label' => 'text-teal-700',
        'icon'  => 'bg-teal-100 text-teal-700',
    ],
    'slate' => [
        'band'  => 'bg-slate-100',
        'label' => 'text-slate-700',
        'icon'  => 'bg-white text-slate-600',
    ],
];
?>

<style>
    [x-cloak] { display: none !important; }
    .rm-markdown { color: #0f172a; font-size: 0.95rem; line-height: 1.7; }
    .rm-markdown > :first-child { margin-top: 0; }
    .rm-markdown > :last-child { margin-bottom: 0; }
    .rm-markdown h1 { font-size: 1.75rem; font-weight: 700; margin: 1.5rem 0 0.75rem; color: #0f172a; }
    .rm-markdown h2 { font-size: 1.35rem; font-weight: 650; margin: 1.5rem 0 0.6rem; color: #1e293b; }
    .rm-markdown h3 { font-size: 1.1rem; font-weight: 600; margin: 1.25rem 0 0.5rem; color: #334155; }
    .rm-markdown p { margin: 0.75rem 0; }
    .rm-markdown a { color: #4f46e5; text-decoration: underline; text-underline-offset: 2px; }
    .rm-markdown a:hover { color: #3730a3; }
    .rm-markdown ul, .rm-markdown ol { margin: 0.75rem 0; padding-left: 1.35rem; }
    .rm-markdown ul { list-style: disc; }
    .rm-markdown ol { list-style: decimal; }
    .rm-markdown li { margin: 0.25rem 0; }
    .rm-markdown blockquote {
        margin: 1rem 0; padding: 0.75rem 1rem; border-left: 4px solid #c7d2fe;
        background: #eef2ff; color: #312e81; border-radius: 0 0.5rem 0.5rem 0;
    }
    .rm-markdown code {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 0.85em; background: #f1f5f9; padding: 0.15rem 0.35rem; border-radius: 0.25rem;
    }
    .rm-markdown pre {
        margin: 1rem 0; padding: 1rem; overflow-x: auto; background: #0f172a; color: #e2e8f0;
        border-radius: 0.75rem;
    }
    .rm-markdown pre code { background: transparent; padding: 0; color: inherit; font-size: 0.85rem; }
    .rm-markdown table { width: 100%; border-collapse: collapse; margin: 1rem 0; font-size: 0.9rem; }
    .rm-markdown th, .rm-markdown td { border: 1px solid #e2e8f0; padding: 0.55rem 0.75rem; text-align: left; }
    .rm-markdown th { background: #f8fafc; font-weight: 600; }
    .rm-markdown hr { border: 0; border-top: 1px solid #e2e8f0; margin: 1.5rem 0; }
    .rm-markdown img {
        display: block; max-width: 100%; height: auto; margin: 0.75rem 0 1rem;
        border: 1px solid #e2e8f0; border-radius: 0.75rem;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.06);
    }
</style>

<section class="grid grid-cols-1 gap-6 items-start">
    <?php if ($doc !== null) : ?>
        <?php
        $doc_tone_key = (string) ($doc['tone'] ?? 'slate');
        $doc_tone = $rm_doc_tones[$doc_tone_key] ?? $rm_doc_tones['slate'];
        ?>
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
            <div class="<?php echo esc_attr($doc_tone['band']); ?> px-5 py-3 border-b border-slate-200/70 flex items-center justify-between gap-3">
                <span class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wide <?php echo esc_attr($doc_tone['label']); ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                    </svg>
                    <?php echo esc_html((string) ($doc['category'] ?? 'General')); ?>
                </span>
                <?php if (!empty($doc['updated_at'])) : ?>
                    <span class="text-xs text-slate-500">Updated <?php echo esc_html((string) $doc['updated_at']); ?></span>
                <?php endif; ?>
            </div>
            <div class="p-5 border-b border-slate-200">
                <a
                    href="<?php echo esc_url($list_href); ?>"
                    class="inline-flex items-center gap-1 text-sm text-indigo-600 hover:text-indigo-800"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                    Back to documentation
                </a>
                <h2 class="text-lg font-semibold mt-2"><?php echo esc_html((string) ($doc['title'] ?? '')); ?></h2>
                <?php if (!empty($doc['filename'])) : ?>
                    <p class="text-xs text-slate-500 mt-1 font-mono"><?php echo esc_html((string) $doc['filename']); ?></p>
                <?php endif; ?>
            </div>
            <div class="p-5 sm:p-8">
                <article class="rm-markdown">
                    <?php echo $doc['html']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- sanitized via wp_kses_post ?>
                </article>
            </div>
        </div>
    <?php else : ?>
        <div
            class="space-y-6"
            x-data="rmDocumentationBrowser()"
            data-initial-query="<?php echo esc_attr($doc_query); ?>"
            data-initial-category="<?php echo esc_attr($doc_category); ?>"
        >
            <div class="bg-white border border-slate-200 rounded-xl shadow-sm">
                <div class="p-5 border-b border-slate-200">
                    <div class="flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
                        <div>
                            <h2 class="text-lg font-semibold">Documentation</h2>
                            <p class="text-sm text-slate-500 mt-1 max-w-2xl">
                                Guides for Event Portal v2.0, grouped by topic. Put a
                                <span class="font-mono text-slate-600">.md</span> file in a folder such as
                                <span class="font-mono text-slate-600">documentation/events/</span>
                                and that folder name becomes the category.
                            </p>
                        </div>
                        <p class="text-sm text-slate-500 shrink-0" x-text="resultLabel()" x-cloak>
                            <?php echo esc_html($doc_count === 1 ? '1 guide' : $doc_count . ' guides'); ?>
                        </p>
                    </div>
                </div>
                <div class="p-5 space-y-4">
                    <?php if ($doc_error !== '') : ?>
                        <div class="p-4 bg-rose-50 border border-rose-200 rounded-lg text-rose-800 text-sm">
                            <?php echo esc_html($doc_error); ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($documents !== []) : ?>
                        <div class="flex flex-col gap-3 lg:flex-row lg:items-center">
                            <div class="relative flex-1">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-slate-400" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                                </svg>
                                <label class="sr-only" for="doc_search">Search documentation</label>
                                <input
                                    id="doc_search"
                                    type="search"
                                    x-model="query"
                                    placeholder="Search by title, topic, or file name"
                                    class="w-full rounded-lg border border-slate-300 bg-white py-2 pl-9 pr-3 text-sm focus:border-indigo-500 focus:outline-none"
                                />
                            </div>
                            <button
                                type="button"
                                class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50"
                                x-show="query !== '' || category !== 'all'"
                                x-cloak
                                @click="clearFilters()"
                            >
                                Clear
                            </button>
                        </div>

                        <div class="flex flex-wrap gap-2" role="tablist" aria-label="Documentation categories">
                            <button
                                type="button"
                                role="tab"
                                class="rounded-full border px-3 py-1 text-sm transition"
                                :class="category === 'all' ? 'border-slate-900 bg-slate-900 text-white' : 'border-slate-200 bg-white text-slate-700 hover:border-slate-300'"
                                :aria-selected="category === 'all'"
                                @click="category = 'all'"
                            >
                                All
                                <span class="ml-1 text-xs opacity-80"><?php echo esc_html((string) $doc_count); ?></span>
                            </button>
                            <?php foreach ($groups as $group) : ?>
                                <?php if (!is_array($group)) {
                                    continue;
                                } ?>
                                <?php $group_slug = (string) ($group['slug'] ?? ''); ?>
                                <button
                                    type="button"
                                    role="tab"
                                    class="rounded-full border px-3 py-1 text-sm transition"
                                    :class="category === '<?php echo esc_attr($group_slug); ?>' ? 'border-slate-900 bg-slate-900 text-white' : 'border-slate-200 bg-white text-slate-700 hover:border-slate-300'"
                                    :aria-selected="category === '<?php echo esc_attr($group_slug); ?>'"
                                    @click="category = '<?php echo esc_attr($group_slug); ?>'"
                                >
                                    <?php echo esc_html((string) ($group['label'] ?? '')); ?>
                                    <span class="ml-1 text-xs opacity-80"><?php echo esc_html((string) ($group['count'] ?? 0)); ?></span>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <?php if ($documents === []) : ?>
                <div class="rounded-xl border border-dashed border-slate-300 bg-white px-4 py-10 text-center">
                    <p class="text-sm text-slate-600">No documentation files found yet.</p>
                    <p class="text-xs text-slate-500 mt-2">
                        Upload markdown files to a category folder, for example
                        <span class="font-mono">documentation/events/how-to-create-event.md</span>.
                    </p>
                </div>
            <?php else : ?>
                <div
                    class="rounded-xl border border-dashed border-slate-300 bg-white px-4 py-10 text-center"
                    x-show="visibleCount === 0"
                    x-cloak
                >
                    <p class="text-sm text-slate-600">No guides match that search.</p>
                    <button type="button" class="mt-3 text-sm font-medium text-indigo-700 hover:text-indigo-800" @click="clearFilters()">
                        Show all guides
                    </button>
                </div>

                <div class="space-y-8">
                    <?php foreach ($groups as $group) : ?>
                        <?php
                        if (!is_array($group)) {
                            continue;
                        }
                        $group_slug = (string) ($group['slug'] ?? 'general');
                        $group_docs = isset($group['documents']) && is_array($group['documents']) ? $group['documents'] : [];
                        ?>
                        <section x-show="sectionVisible($el)" data-doc-section="<?php echo esc_attr($group_slug); ?>">
                            <div class="mb-3 flex items-center justify-between gap-3">
                                <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-500">
                                    <?php echo esc_html((string) ($group['label'] ?? 'General')); ?>
                                </h3>
                                <span class="text-xs text-slate-400">
                                    <?php
                                    $group_count = (int) ($group['count'] ?? count($group_docs));
                                    echo esc_html($group_count === 1 ? '1 guide' : $group_count . ' guides');
                                    ?>
                                </span>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                                <?php foreach ($group_docs as $card) : ?>
                                    <?php
                                    if (!is_array($card)) {
                                        continue;
                                    }
                                    $tone_key = (string) ($card['tone'] ?? 'slate');
                                    $tone = $rm_doc_tones[$tone_key] ?? $rm_doc_tones['slate'];
                                    ?>
                                    <a
                                        href="<?php echo esc_url((string) ($card['href'] ?? '#')); ?>"
                                        data-doc-card
                                        data-category="<?php echo esc_attr((string) ($card['category_slug'] ?? '')); ?>"
                                        data-search="<?php echo esc_attr((string) ($card['search'] ?? '')); ?>"
                                        x-show="cardVisible($el)"
                                        class="group flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:border-indigo-300 hover:shadow-md"
                                    >
                                        <div class="flex items-center justify-between gap-3 px-4 py-3 <?php echo esc_attr($tone['band']); ?>">
                                            <span class="inline-flex items-center gap-2 min-w-0">
                                                <span class="inline-flex size-7 shrink-0 items-center justify-center rounded-lg <?php echo esc_attr($tone['icon']); ?>">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                                    </svg>
                                                </span>
                                                <!-- <span class="truncate text-xs font-semibold uppercase tracking-wide <?php //echo esc_attr($tone['label']); ?>">
                                                    <?php //echo esc_html((string) ($card['category'] ?? 'General')); ?>
                                                </span> -->
                                                <h4 class="text-sm font-semibold text-slate-900 group-hover:text-indigo-700">
                                                    <?php echo esc_html((string) ($card['title'] ?? '')); ?>
                                                </h4>
                                            </span>
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4 shrink-0 text-slate-400 transition group-hover:text-indigo-600" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                                            </svg>
                                        </div>
                                        <div class="flex flex-1 flex-col p-4">
                                            <!-- <h4 class="text-base font-semibold text-slate-900 group-hover:text-indigo-700">
                                                <?php //echo esc_html((string) ($card['title'] ?? '')); ?>
                                            </h4> -->
                                            <?php if (!empty($card['summary'])) : ?>
                                                <p class="mt-2 flex-1 text-sm leading-6 text-slate-600 line-clamp-3">
                                                    <?php echo esc_html((string) $card['summary']); ?>
                                                </p>
                                            <?php endif; ?>
                                            <div class="mt-4 flex items-center justify-between gap-3 border-t border-slate-100 pt-3 text-xs text-slate-400">
                                                <span class="truncate font-mono"><?php echo esc_html((string) ($card['filename'] ?? '')); ?></span>
                                                <?php if (!empty($card['updated_at'])) : ?>
                                                    <span class="shrink-0"><?php echo esc_html((string) $card['updated_at']); ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </section>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <script>
            function rmDocumentationBrowser() {
                return {
                    query: '',
                    category: 'all',
                    cardCount: 0,
                    visibleCount: 0,
                    init() {
                        this.query = this.$root.dataset.initialQuery || '';
                        this.category = this.$root.dataset.initialCategory || 'all';
                        this.cardCount = this.$root.querySelectorAll('[data-doc-card]').length;
                        this.$watch('query', () => {
                            this.recount();
                            this.syncUrl();
                        });
                        this.$watch('category', () => {
                            this.recount();
                            this.syncUrl();
                        });
                        this.recount();
                    },
                    cardVisible(el) {
                        const cat = el.getAttribute('data-category') || '';
                        if (this.category !== 'all' && cat !== this.category) {
                            return false;
                        }
                        const hay = (el.getAttribute('data-search') || '').toLowerCase();
                        const tokens = this.query.toLowerCase().trim().split(/\s+/).filter(Boolean);
                        return tokens.every((token) => hay.includes(token));
                    },
                    sectionVisible(el) {
                        const cards = el.querySelectorAll('[data-doc-card]');
                        for (const card of cards) {
                            if (this.cardVisible(card)) {
                                return true;
                            }
                        }
                        return false;
                    },
                    recount() {
                        const cards = this.$root.querySelectorAll('[data-doc-card]');
                        let visible = 0;
                        cards.forEach((card) => {
                            if (this.cardVisible(card)) {
                                visible += 1;
                            }
                        });
                        this.visibleCount = visible;
                    },
                    resultLabel() {
                        if (this.cardCount === 0) {
                            return 'No guides';
                        }
                        if (this.visibleCount === this.cardCount) {
                            return this.cardCount === 1 ? '1 guide' : this.cardCount + ' guides';
                        }
                        return 'Showing ' + this.visibleCount + ' of ' + this.cardCount;
                    },
                    clearFilters() {
                        this.query = '';
                        this.category = 'all';
                    },
                    syncUrl() {
                        const url = new URL(window.location.href);
                        if (this.category && this.category !== 'all') {
                            url.searchParams.set('category', this.category);
                        } else {
                            url.searchParams.delete('category');
                        }
                        const query = this.query.trim();
                        if (query !== '') {
                            url.searchParams.set('q', query);
                        } else {
                            url.searchParams.delete('q');
                        }
                        url.searchParams.delete('doc');
                        window.history.replaceState({}, '', url);
                    },
                };
            }
        </script>
    <?php endif; ?>
</section>
