<?php

/**
 * @return array<string, mixed>
 */
function rm_build_context(): array
{
    $view_action = rm_get_view_action();

    if ($view_action === 'manage-group') {
        return rm_build_manage_group_context();
    }

    if ($view_action === 'add-guests' || $view_action === 'add-guests-payment-return') {
        return rm_build_add_guests_context();
    }

    if (rm_is_public_view($view_action)) {
        return rm_build_register_context();
    }

    return rm_build_dashboard_context();
}

/**
 * @return array<string, mixed>
 */
function rm_build_register_context(): array
{
    $view_action = rm_get_view_action();
    if ($view_action === 'payment-return') {
        rm_handle_payment_return();
    }

    $event_code = rm_get_event_code();
    $package_slug = rm_get_registration_package_slug();
    $url_args = [];
    if ($event_code !== '') {
        $url_args['event_code'] = $event_code;
    }
    if ($package_slug !== '') {
        $url_args['package'] = $package_slug;
    }
    $page_url = rm_registration_url($url_args);
    $form_input = rm_get_registration_form_input();

    $context = [
        'view_action'         => 'register',
        'is_public_layout'    => true,
        'page_url'            => $page_url,
        'event_code'          => $event_code,
        'package_slug'        => $package_slug,
        'event'               => null,
        'event_present'       => null,
        'event_not_found'     => false,
        'active_promotion'    => null,
        'promotion_present'   => null,
        'form_input'          => $form_input,
        'form_errors'         => [],
        'success_message'     => '',
        'order_number'        => '',
        'registration_receipt'=> null,
        'error_message'       => '',
        'individual_href'     => '',
    ];

    if ($event_code === '') {
        $context['error_message'] = 'No event was selected. Please use a valid registration link.';
        $context['event_not_found'] = true;

        return $context;
    }

    $event_fetch = rm_fetch_event($event_code);
    $event = is_array($event_fetch['event']) && $event_fetch['event'] !== []
        ? $event_fetch['event']
        : null;

    if ($event === null) {
        $context['selected_event_code'] = $event_code;
        $context['error_message'] = $event_fetch['error'] !== ''
            ? $event_fetch['error']
            : 'This event could not be found.';

        if (rm_is_event_not_found($event_code, null, $event_fetch['error'])) {
            $context['event_not_found'] = true;
        }

        return $context;
    }
    $context['event'] = $event;
    $context['event_present'] = rm_present_registration_event($event);
    $context['uses_v2'] = rm_event_uses_v2_registration($event);
    $context['individual_href'] = rm_registration_url(array_filter([
        'event_code' => $event_code,
        'lang'       => rm_get_request_lang() !== '' ? rm_get_request_lang() : null,
    ]));

    $promotion = null;
    if ($context['uses_v2']) {
        $resolved = rm_resolve_registration_promotion($event);
        if (!$resolved['ok']) {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST' && $package_slug !== '') {
                wp_safe_redirect(rm_registration_url(['event_code' => $event_code]));
                exit;
            }

            $context['error_message'] = $resolved['error'];
            $context['event_present'] = null;
            if (is_array($resolved['promotion']) && $resolved['promotion'] !== []) {
                $resolved['promotion']['_currency'] = rm_registration_currency($event);
                $context['promotion_present'] = rm_present_event_promotion($resolved['promotion'], $event);
            }

            return $context;
        }
        $promotion = $resolved['promotion'];
    } elseif ($package_slug !== '') {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            wp_safe_redirect(rm_registration_url(['event_code' => $event_code]));
            exit;
        }

        $context['error_message'] = 'This registration package is not available.';
        $context['event_present'] = null;

        return $context;
    }

    $context['active_promotion'] = $promotion;
    if ($promotion !== null) {
        $promotion['_currency'] = rm_registration_currency($event);
    }
    $context['promotion_present'] = $promotion !== null
        ? rm_present_event_promotion($promotion, $event)
        : null;
    $context['registration_config'] = rm_effective_registration_config($event, $promotion);
    $context['event_currency'] = rm_registration_currency($event);
    $context['locale'] = rm_resolve_locale($event, rm_get_request_lang() !== '' ? rm_get_request_lang() : null);
    $context['html_lang'] = rm_locale_html_lang($context['locale']);
    $context['ui_strings'] = rm_public_ui_strings($context['locale']);
    $context['form_schema'] = rm_parse_form_schema($event, $context['locale']);
    $context['guest_schema'] = rm_parse_guest_form_schema($event);
    $context['is_group_mode'] = rm_effective_is_group_mode($event, $promotion);
    $context['group_limits'] = rm_effective_group_limits($event, $promotion);
    $context['pricing_preview'] = rm_present_registration_pricing(
        $event,
        rm_calculate_registration_pricing($event, [[]], $promotion)
    );
    $context['members_input'] = [];
    $context['guests_input'] = [];

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        $flash = rm_consume_registration_success_flash(rm_get_registration_flash_key());
        if ($flash !== null) {
            $context['success_message'] = rm_registration_success_message($flash['status']);
            $context['order_number'] = $flash['order_number'];
            $context['registration_receipt'] = rm_present_registration_receipt(
                $flash['order_number'],
                $flash['status'],
                $event,
                $context['event_present'],
                is_array($flash['debug'] ?? null) ? $flash['debug'] : [],
                $package_slug
            );
        }

        return $context;
    }

    if (
        !isset($_POST['rm_register_nonce'])
        || !wp_verify_nonce(
            sanitize_text_field(wp_unslash((string) $_POST['rm_register_nonce'])),
            'rm_register'
        )
    ) {
        $context['error_message'] = 'Your session has expired. Please submit the form again.';

        return $context;
    }

    $form_errors = [];
    if ($context['uses_v2']) {
        $members_post = rm_parse_members_from_post();
        if ($members_post !== []) {
            $context['members_input'] = $members_post;
        } elseif (!$context['is_group_mode']) {
            $context['members_input'] = [rm_form_responses_from_post(
                $context['form_schema'],
                '',
                rm_registration_coverage(is_array($context['registration_config'] ?? null) ? $context['registration_config'] : [])
            )];
        }

        $guests_post = rm_parse_guests_from_post();
        if ($guests_post !== []) {
            $context['guests_input'] = $guests_post;
        }
    } else {
        $form_errors = rm_validate_registration_input($form_input);
    }

    if ($form_errors !== []) {
        $context['form_errors'] = $form_errors;

        return $context;
    }

    $result = rm_submit_registration($event, $form_input);
    if (!$result['ok']) {
        $context['error_message'] = $result['error'];
        if (!empty($result['form_errors']) && is_array($result['form_errors'])) {
            $context['form_errors'] = $result['form_errors'];
        }

        return $context;
    }

    $checkout_registrant = $form_input;
    if ($context['uses_v2'] && $result['pending_id'] > 0) {
        $pending_row = rm_payment_load_pending($result['pending_id']);
        if (is_array($pending_row) && !empty($pending_row['_primary'])) {
            $checkout_registrant = rm_v2_registrant_for_payment($pending_row['_primary']);
        }
    }

    if ($result['status'] === 'pending_payment' && $result['pending_id'] > 0) {
        $checkout = rm_payment_initiate_checkout(
            $result['pending_id'],
            $event,
            $checkout_registrant,
            $event_code
        );

        if ($checkout['ok'] && $checkout['url'] !== '') {
            if (!rm_payment_redirect_to_checkout($checkout['url'])) {
                $context['error_message'] = 'Payment could not be started. Please try again or contact us.';

                return $context;
            }
        }

        $context['error_message'] = $checkout['error'] !== ''
            ? $checkout['error']
            : 'Payment could not be started. Please try again or contact us.';

        return $context;
    }

    $flash_key = rm_store_registration_success_flash(
        $result['order_number'],
        $result['status']
    );
    $redirect_args = [
        'event_code' => $event_code,
        'registered' => $flash_key,
    ];
    if ($package_slug !== '') {
        $redirect_args['package'] = $package_slug;
    }
    if (!empty($context['locale'])) {
        $redirect_args['lang'] = $context['locale'];
    }
    wp_safe_redirect(rm_registration_url($redirect_args));
    exit;
}

function rm_handle_payment_return(): void
{
    $event_code = rm_get_event_code();
    $pending_id = rm_get_pending_id();
    $payment_reference = rm_get_payment_reference();
    $payment_status = rm_get_payment_status();
    $confirmation = rm_get_payment_confirmation();

    if ($event_code === '' || $pending_id < 1) {
        wp_safe_redirect(rm_registration_url(['event_code' => $event_code]));
        exit;
    }

    // PayNow QR on a second device often opens redirect_url without HitPay's
    // status/reference. Resolve the payment request from pending/transient.
    // Migration pending → paid is webhook-only; this path is display-only.
    $payment_request_id = rm_payment_resolve_return_request_id($pending_id, $payment_reference);
    $hitpay_state = rm_payment_probe_return_state($pending_id, $payment_request_id, $payment_status);

    $debug_return = [
        'event_code'            => $event_code,
        'pending_id'            => $pending_id,
        'query_status'          => $payment_status,
        'query_reference'       => $payment_reference,
        'query_confirmation'    => $confirmation,
        'resolved_request_id'   => $payment_request_id,
        'hitpay_state'          => $hitpay_state,
        'finalize_source'       => 'webhook_only',
        'get'                   => isset($_GET) && is_array($_GET) ? $_GET : [],
        'request_uri'           => isset($_SERVER['REQUEST_URI']) ? (string) $_SERVER['REQUEST_URI'] : '',
    ];

    $order_number = rm_payment_find_finalized_order_for_return($pending_id, $confirmation);
    $debug_return['already_paid_order'] = $order_number;

    // Successful pay can land here before the webhook finishes. Wait briefly
    // when HitPay already reports completed (or status is unknown, e.g. PayNow).
    if ($order_number === '' && ($hitpay_state === 'completed' || $hitpay_state === 'unknown')) {
        $wait_attempts = $hitpay_state === 'completed' ? 4 : 2;
        $order_number = rm_payment_wait_for_finalized_order($pending_id, $confirmation, $wait_attempts);
        $debug_return['already_paid_order'] = $order_number;
        $debug_return['webhook_wait_attempts'] = $wait_attempts;
    }

    if ($order_number !== '') {
        // Webhook is the primary email sender; this call is idempotent via
        // is_email_confirmation_sent and covers race-window returns.
        if (function_exists('rm_email_send_payment_confirmation')) {
            $email_result = rm_email_send_payment_confirmation($order_number);
            if (!$email_result['ok']) {
                error_log(
                    '[rm_payment] Confirmation email failed for order '
                    . $order_number . ': ' . ($email_result['error'] ?? '')
                );
            } elseif (!empty($email_result['dry_run'])) {
                error_log(
                    '[rm_payment] Confirmation email dry-run for order ' . $order_number
                );
            }
        }

        $flash_key = rm_store_registration_success_flash(
            $order_number,
            'confirmed',
            $debug_return
        );
        wp_safe_redirect(
            rm_registration_url([
                'event_code' => $event_code,
                'registered' => $flash_key,
            ])
        );
        exit;
    }

    // Not finalized — never call rm_payment_handle_completed() here.
    if ($hitpay_state === 'completed') {
        $flash_status = 'payment_processing';
        error_log(
            '[rm_payment] Payment return: HitPay completed but webhook has not finalized yet.'
            . ' pending_id=' . $pending_id
            . ' request_id=' . ($payment_request_id !== '' ? 'yes' : 'no')
        );
    } else {
        $flash_status = 'payment_failed';
        error_log(
            '[rm_payment] Payment return could not confirm success.'
            . ' pending_id=' . $pending_id
            . ' status=' . ($payment_status !== '' ? $payment_status : '(empty)')
            . ' hitpay_state=' . $hitpay_state
            . ' reference=' . ($payment_reference !== '' ? $payment_reference : '(empty)')
            . ' resolved_request_id=' . ($payment_request_id !== '' ? 'yes' : 'no')
            . ' confirmation=' . ($confirmation !== '' ? 'yes' : 'no')
        );
    }

    $flash_key = rm_store_registration_success_flash('', $flash_status, $debug_return);
    wp_safe_redirect(
        rm_registration_url([
            'event_code' => $event_code,
            'registered' => $flash_key,
        ])
    );
    exit;
}

/**
 * @return array<string, mixed>
 */
function rm_build_dashboard_context(): array
{
    rm_require_login();

    $view_action = rm_get_view_action();

    if ($view_action === 'get-event-profile' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        rm_handle_event_profile_post();
    }

    $event_search = rm_get_event_search();
    $event_option = rm_get_event_option();
    $page_url = rm_page_url();

    $skip_events_list = $view_action === 'documentation'
        || (
            $view_action === 'get-event-profile'
            && (rm_get_event_id() > 0 || rm_get_event_code() !== '')
        );

    if ($skip_events_list) {
        $fetch = ['events' => [], 'error' => ''];
        $cpt_fetch = ['events' => [], 'error' => ''];
        $event_years = [];
        $event_year = '';
        $event_filter = rm_get_event_filter($event_year);
        $events = [];
        $cpt_events = [];
    } else {
        $fetch = rm_fetch_registration_events();
        $cpt_fetch = rm_fetch_cpt_events();
        $event_years = rm_merge_event_years($cpt_fetch['events'], $fetch['events']);
        $event_year = rm_get_event_year($event_years);
        $event_filter = rm_get_event_filter($event_year);
        $events = rm_filter_events($fetch['events'], $event_filter, $event_search, $event_year);
        $cpt_events = rm_filter_events($cpt_fetch['events'], $event_filter, $event_search, $event_year);

        if ($event_option === 'new') {
            $events = [];
        } elseif ($event_option === 'legacy') {
            $cpt_events = [];
        }
    }

    $context = [
        'event_count'              => rm_count_filtered_events($events) + rm_count_filtered_events($cpt_events),
        'has_active_event_filters' => rm_has_active_event_filters($event_filter, $event_year, $event_search, $event_option),
        'welcome_name'         => rm_get_welcome_name(),
        'view_action'          => $view_action,
        'active_nav'           => rm_active_nav($view_action),
        'page_url'             => $page_url,
        'event_filter'         => $event_filter,
        'event_filter_options' => rm_event_filter_options(),
        'event_option'         => $event_option,
        'event_option_options' => rm_event_option_options(),
        'event_year'           => $event_year,
        'event_years'          => $event_years,
        'event_search'         => $event_search,
        'cpt_events'           => $cpt_events,
        'events'               => $events,
        'error_message'        => $fetch['error'],
    ];

    if ($view_action === 'get-event-registrants') {
        $event_code = rm_get_event_code();
        if ($event_code === '' && rm_get_event_id() < 1) {
            wp_safe_redirect(rm_page_url());
            exit;
        }

        $combined_events = $fetch['events'];
        foreach ($cpt_fetch['events'] as $year => $list) {
            if (!isset($combined_events[$year])) {
                $combined_events[$year] = [];
            }
            $combined_events[$year] = array_merge(
                is_array($combined_events[$year]) ? $combined_events[$year] : [],
                is_array($list) ? $list : []
            );
        }

        $registrants_context = rm_build_registrants_context($combined_events, $event_code, rm_get_event_id());

        if (!empty($registrants_context['event_not_found'])) {
            $context['event_not_found'] = true;
            $context['selected_event_code'] = $registrants_context['selected_event_code'];
        } else {
            $context = array_merge($context, $registrants_context);
        }
    }

    if ($view_action === 'get-event-profile') {
        $event_code = rm_get_event_code();
        $event_id = rm_get_event_id();
        if ($event_code === '' && $event_id < 1) {
            wp_safe_redirect(rm_page_url());
            exit;
        }

        $combined_events = $fetch['events'];
        foreach ($cpt_fetch['events'] as $year => $list) {
            if (!isset($combined_events[$year])) {
                $combined_events[$year] = [];
            }
            $combined_events[$year] = array_merge(
                is_array($combined_events[$year]) ? $combined_events[$year] : [],
                is_array($list) ? $list : []
            );
        }

        $profile_context = rm_build_event_profile_context($combined_events, $event_code, $event_id);

        if (!empty($profile_context['event_not_found'])) {
            $context['event_not_found'] = true;
            $context['selected_event_code'] = $profile_context['selected_event_code'] ?? $event_code;
        } elseif (($profile_context['selected_event'] ?? null) === null && $event_code === '' && $event_id < 1) {
            wp_safe_redirect(rm_page_url());
            exit;
        } else {
            $context = array_merge($context, $profile_context);
        }
    }

    if ($view_action === 'payment-transactions') {
        $context = array_merge($context, rm_build_payment_transactions_shell_context());
    }

    if ($view_action === 'migrate-registrant') {
        $context = array_merge($context, rm_build_migrate_registrant_shell_context($fetch['events']));
    }

    if ($view_action === 'documentation') {
        $context = array_merge($context, rm_build_documentation_context());
    }

    return $context;
}
