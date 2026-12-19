<?php
add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    register_nav_menus(['main_menu' => 'Главное меню']);
});

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('theme-main', get_template_directory_uri() . '/assets/css/main.css', [], '1.0');
    wp_enqueue_script('theme-forms', get_template_directory_uri() . '/assets/js/forms.js', [], '1.0', true);
    wp_localize_script('theme-forms', 'themeAjax', [
        'url'   => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('lead_form_nonce')
    ]);
});

add_action('wp_ajax_send_lead', 'handle_lead_form');
add_action('wp_ajax_nopriv_send_lead', 'handle_lead_form');

function handle_lead_form() {
    check_ajax_referer('lead_form_nonce', 'nonce');

    if (!empty($_POST['website_url'])) {
        wp_send_json_error(['message' => 'Ошибка проверки.']);
    }

    $name    = sanitize_text_field($_POST['client_name'] ?? '');
    $contact = sanitize_text_field($_POST['client_contact'] ?? '');
    $source  = sanitize_text_field($_POST['form_source'] ?? 'Сайт');

    if (empty($name) || empty($contact)) {
        wp_send_json_error(['message' => 'Заполните имя и контакт.']);
    }

    $text = "Новая заявка ({$source})\nИмя: {$name}\nКонтакт: {$contact}";
    wp_mail(get_option('admin_email'), 'Заявка с сайта психолога', $text);

    $bot_token = 'ВАШ_ТОКЕН_БОТА';
    $chat_id   = 'ВАШ_CHAT_ID';
    if ($bot_token !== 'ВАШ_ТОКЕН_БОТА') {
        wp_remote_post("https://telegram.org{$bot_token}/sendMessage", [
            'body' => ['chat_id' => $chat_id, 'text' => $text]
        ]);
    }

    wp_send_json_success(['message' => 'Спасибо! Я свяжусь с вами в ближайшее время.']);
}

add_filter('use_block_editor_for_post', function ($use_block_editor, $post) {
    if ($post->ID == get_option('page_on_front')) {
        remove_post_type_support('page', 'editor');
        return false;
    }
    return $use_block_editor;
}, 10, 2);
