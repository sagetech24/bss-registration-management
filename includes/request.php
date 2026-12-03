<?php

function rm_module_dir_name(): string
{
    // Folder this module is deployed under (e.g. registration-manager locally,
    // registration-v2 in production). Derived from the code location so the
    // same repo works regardless of the directory name.
    return basename(dirname(__DIR__));
}

function rm_page_url(): string
{
    return home_url('/' . rm_module_dir_name() . '/');
}

function rm_event_filter_options(): array
{
    return [
        'upcoming' => 'Upcoming Events',
        'past_30'  => 'Past 30-day',
        'past_90'  => 'Past 90-day',
    ];
}

/**
 * @return array<string, string>
 */
function rm_event_option_options(): array
{
    return [
        'new'    => 'New Version Events',
        'legacy' => 'Legacy Events',
        'both'   => 'Both New & Legacy',
    ];
}

function rm_get_event_option(): string
{
    $options = rm_event_option_options();
    $default = 'both';

    if (!isset($_GET['event_option'])) {
        return $default;
    }

    $option = sanitize_key(wp_unslash((string) $_GET['event_option']));

    return array_key_exists($option, $options) ? $option : $default;
}

/**
 * @param array<string, array<int, array<string, mixed>>> $events_by_year
 * @return list<string>
 */
function rm_get_available_event_years(array $events_by_year): array
{
    $years = [];

    foreach (array_keys($events_by_year) as $year) {
        if (is_numeric($year)) {
            $years[] = (string) $year;
        }
    }

    rsort($years, SORT_NUMERIC);

    return $years;
}

/**
 * @param list<string> $available_years
 */
function rm_get_event_year(array $available_years): string
{
    if (!isset($_GET['event_year'])) {
        return '';
    }

    $year = sanitize_text_field(wp_unslash((string) $_GET['event_year']));

    return in_array($year, $available_years, true) ? $year : '';
}

function rm_get_view_action(): string
{
    return isset($_GET['action']) ? sanitize_key(wp_unslash((string) $_GET['action'])) : '';
}

function rm_is_past_event_year(string $year): bool
{
    if ($year === '') {
        return false;
    }

    return (int) $year < (int) current_time('Y');
}

function rm_get_event_filter(string $event_year = ''): string
{
    if (rm_is_past_event_year($event_year)) {
        return '';
    }

    $options = rm_event_filter_options();

    if (!isset($_GET['event_filter'])) {
        return '';
    }

    $filter = sanitize_key(wp_unslash((string) $_GET['event_filter']));

    if ($filter === '') {
        return '';
    }

    return array_key_exists($filter, $options) ? $filter : '';
}

function rm_has_active_event_filters(string $filter, string $year, string $search, string $event_option = 'new'): bool
{
    return $filter !== '' || $year !== '' || $search !== '' || $event_option !== 'new';
}

function rm_get_event_search(): string
{
    return isset($_GET['event_search'])
        ? sanitize_text_field(wp_unslash((string) $_GET['event_search']))
        : '';
}

function rm_get_event_code(): string
{
    return isset($_GET['event_code'])
        ? sanitize_text_field(wp_unslash((string) $_GET['event_code']))
        : '';
}

function rm_get_registration_package_slug(): string
{
    if (!isset($_GET['package'])) {
        return '';
    }

    return rm_sanitize_package_slug(
        sanitize_text_field(wp_unslash((string) $_GET['package']))
    );
}

function rm_get_package_filter(): string
{
    if (!isset($_GET['package_filter'])) {
        return 'all';
    }

    $filter = sanitize_text_field(wp_unslash((string) $_GET['package_filter']));
    if ($filter === '' || $filter === 'all') {
        return 'all';
    }

    if ($filter === 'individual') {
        return 'individual';
    }

    if (ctype_digit($filter)) {
        return $filter;
    }

    return 'all';
}

/**
 * @return 'unreported'|'all'
 */
function rm_get_export_mode(): string
{
    if (!isset($_GET['mode'])) {
        return 'unreported';
    }

    $mode = sanitize_key(wp_unslash((string) $_GET['mode']));

    return $mode === 'all' ? 'all' : 'unreported';
}

/**
 * Addon role filter for the registrants export API.
 *
 * @return 'no-addon'|'include'|'addon-only'
 */
function rm_get_export_addon_filter(): string
{
    if (isset($_GET['addon_filter'])) {
        $raw = sanitize_key(wp_unslash((string) $_GET['addon_filter']));
        if (in_array($raw, ['no-addon', 'include', 'addon-only'], true)) {
            return $raw;
        }

        // Friendly aliases
        if (in_array($raw, ['exclude', 'none', 'primary-member'], true)) {
            return 'no-addon';
        }
        if (in_array($raw, ['with-addon', 'with-addons', 'all'], true)) {
            return 'include';
        }
        if (in_array($raw, ['addons-only', 'addon', 'guests'], true)) {
            return 'addon-only';
        }
    }

    // Backward compatible with include_addons=0|1
    if (isset($_GET['include_addons'])) {
        $legacy = sanitize_text_field(wp_unslash((string) $_GET['include_addons']));
        if (in_array($legacy, ['1', 'true', 'yes'], true)) {
            return 'include';
        }
        if (in_array($legacy, ['0', 'false', 'no'], true)) {
            return 'no-addon';
        }
    }

    return 'no-addon';
}

function rm_get_event_id(): int
{
    if (!isset($_GET['event_id'])) {
        return 0;
    }

    return absint(wp_unslash((string) $_GET['event_id']));
}

/**
 * Disambiguate bss_events vs CPT event ids (event_source=cpt).
 */
function rm_get_event_source(): string
{
    if (!isset($_GET['event_source'])) {
        return '';
    }

    return rm_normalize_event_source(
        sanitize_key(wp_unslash((string) $_GET['event_source']))
    );
}

function rm_active_nav(string $view_action): string
{
    if ($view_action === 'get-event-registrants') {
        return 'registrants';
    }

    if ($view_action === 'payment-transactions') {
        return 'payment-transactions';
    }

    if ($view_action === 'migrate-registrant') {
        return 'migrate-registrant';
    }

    if ($view_action === 'documentation') {
        return 'documentation';
    }

    if ($view_action === 'get-event-profile') {
        return 'events';
    }

    return 'events';
}

function rm_is_public_view(string $view_action): bool
{
    return in_array($view_action, [
        'register',
        'payment-return',
        'manage-group',
        'add-guests',
        'add-guests-payment-return',
    ], true);
}

function rm_get_addon_purchase_id(): int
{
    if (!isset($_GET['purchase_id'])) {
        return 0;
    }

    return absint(wp_unslash((string) $_GET['purchase_id']));
}

function rm_get_pending_id(): int
{
    if (!isset($_GET['pending_id'])) {
        return 0;
    }

    return absint(wp_unslash((string) $_GET['pending_id']));
}

function rm_get_payment_reference(): string
{
    if (!isset($_GET['reference'])) {
        return '';
    }

    return sanitize_text_field(wp_unslash((string) $_GET['reference']));
}

function rm_get_payment_confirmation(): string
{
    if (!isset($_GET['confirmation'])) {
        return '';
    }

    return sanitize_text_field(wp_unslash((string) $_GET['confirmation']));
}

function rm_get_payment_status(): string
{
    if (!isset($_GET['status'])) {
        return '';
    }

    return sanitize_key(wp_unslash((string) $_GET['status']));
}

/**
 * @param array<string, string|int> $args
 */
function rm_registration_url(array $args = []): string
{
    $defaults = [
        'action' => 'register',
    ];

    if (!isset($args['lang']) && isset($_GET['lang'])) {
        $lang = rm_normalize_locale((string) wp_unslash($_GET['lang']));
        if ($lang !== '') {
            $defaults['lang'] = $lang;
        }
    }

    return add_query_arg(array_merge($defaults, $args), rm_page_url());
}

/**
 * Current request lang query value when valid.
 */
function rm_get_request_lang(): string
{
    if (isset($_GET['lang'])) {
        $from_get = rm_normalize_locale((string) wp_unslash($_GET['lang']));
        if ($from_get !== '') {
            return $from_get;
        }
    }

    if (isset($_POST['lang'])) {
        return rm_normalize_locale((string) wp_unslash($_POST['lang']));
    }

    return '';
}

function rm_get_registration_flash_key(): string
{
    if (!isset($_GET['registered'])) {
        return '';
    }

    return sanitize_key(wp_unslash((string) $_GET['registered']));
}

function rm_payment_transactions_per_page(): int
{
    return 10;
}

function rm_get_payment_transactions_page(): int
{
    if (!isset($_GET['tx_page'])) {
        return 1;
    }

    return max(1, absint(wp_unslash((string) $_GET['tx_page'])));
}

function rm_registrants_per_page(): int
{
    return 15;
}

function rm_get_registrants_page(): int
{
    if (!isset($_GET['reg_page'])) {
        return 1;
    }

    return max(1, absint(wp_unslash((string) $_GET['reg_page'])));
}

function rm_get_registrant_search(): string
{
    if (!isset($_GET['reg_search'])) {
        return '';
    }

    return sanitize_text_field(wp_unslash((string) $_GET['reg_search']));
}

function rm_addons_per_page(): int
{
    return 12;
}

function rm_get_addons_page(): int
{
    if (!isset($_GET['addon_page'])) {
        return 1;
    }

    return max(1, absint(wp_unslash((string) $_GET['addon_page'])));
}

function rm_get_addon_search(): string
{
    if (!isset($_GET['addon_search'])) {
        return '';
    }

    return sanitize_text_field(wp_unslash((string) $_GET['addon_search']));
}

function rm_get_registrant_payment_request_id(): string
{
    if (!isset($_GET['payment_request_id'])) {
        return '';
    }

    return sanitize_text_field(wp_unslash((string) $_GET['payment_request_id']));
}

function rm_get_registrant_id(): int
{
    if (!isset($_GET['registrant_id'])) {
        return 0;
    }

    return absint(wp_unslash((string) $_GET['registrant_id']));
}

/**
 * Base event profile tabs. The addons tab label is overridden per-event
 * from guests.label_plural when Accept Guests is enabled.
 *
 * @return array<string, string>
 */
function rm_event_profile_tabs(): array
{
    return [
        'packages'       => 'Promotion Packages',
        'promo-codes'    => 'Promo Codes',
        'registrants'    => 'Registrants',
        'addons'         => 'Guests',
        'custom-form'    => 'Custom Form Options',
        'settings'       => 'Event Settings',
        'email-settings' => 'Email Settings',
    ];
}

/**
 * Event profile tabs for a specific event — includes the addons tab only when
 * Accept Guests is enabled, labelled with guests.label_plural and usage count.
 *
 * Examples: "Workmates (4)", "Workmates (4/30)" when event_max is set.
 *
 * @param array<string, mixed>|null $registration_config
 * @param array<string, mixed>|null $event
 * @return array<string, string>
 */
function rm_event_profile_tabs_for_event(?array $registration_config = null, ?array $event = null): array
{
    $tabs = rm_event_profile_tabs();
    $guests = is_array($registration_config['guests'] ?? null) ? $registration_config['guests'] : [];

    if (empty($guests['enabled'])) {
        unset($tabs['addons']);

        return $tabs;
    }

    $plural = trim((string) ($guests['label_plural'] ?? 'Guests'));
    if ($plural === '') {
        $plural = 'Guests';
    }

    $used = 0;
    $event_max = max(0, (int) ($guests['event_max'] ?? 0));
    if (is_array($event) && function_exists('rm_guest_event_capacity')) {
        $capacity = rm_guest_event_capacity($event);
        $used = (int) ($capacity['used'] ?? 0);
        $event_max = max(0, (int) ($capacity['event_max'] ?? $event_max));
    }

    if ($event_max > 0) {
        $tabs['addons'] = sprintf('%s (%d/%d)', $plural, $used, $event_max);
    } else {
        $tabs['addons'] = sprintf('%s (%d)', $plural, $used);
    }

    return $tabs;
}

function rm_get_event_profile_tab(): string
{
    $tabs = rm_event_profile_tabs();
    $default = 'packages';

    if (!isset($_GET['tab'])) {
        return $default;
    }

    $tab = sanitize_key(wp_unslash((string) $_GET['tab']));

    return array_key_exists($tab, $tabs) ? $tab : $default;
}
