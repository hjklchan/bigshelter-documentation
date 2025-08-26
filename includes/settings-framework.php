<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

function wp_documentation_register_settings_framework($page_title, $menu_title, $option_name) {
    $fields = [];

    add_action('admin_menu', function() use ($page_title, $menu_title, $option_name, &$fields) {
        wp_documentation_add_settings_page($page_title, $menu_title, $option_name, $fields);
    });

    return function($field) use (&$fields) {
        $fields[] = $field;
    };
}

function wp_documentation_add_settings_page($page_title, $menu_title, $option_name, &$fields) {
    add_menu_page(
        $page_title,
        $menu_title,
        'manage_options',
        $option_name,
        function() use ($page_title, $option_name, &$fields) {
            wp_documentation_render_settings_page($page_title, $option_name, $fields);
        },
        'dashicons-media-document',
    );
}

function wp_documentation_render_settings_page($page_title, $option_name, &$fields) {
    ?>
    <div class="wrap">
        <h1 class="text-2xl font-bold mb-8">
            <?php echo esc_html($page_title); ?>
        </h1>

        <?php get_template_part('template-parts/admin/upgrade'); ?>
        <?php get_template_part('template-parts/admin/plugins'); ?>
        <?php get_template_part('template-parts/admin/onboarding'); ?>
        <?php get_template_part('template-parts/admin/pricing'); ?>

    </div>
    <?php
}
