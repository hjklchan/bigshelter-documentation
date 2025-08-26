<?php

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

if (!empty($args)) {
    extract($args);
}

$title = !empty($args['title']) ? $args['title'] : get_field('title');
$content = !empty($args['content']) ? $args['content'] : get_field('content');
$type_value = !empty($args['type']) ? $args['type'] : get_field('type');
$link = !empty($args['link']) ? $args['link'] : get_field('link');

// Define type options based on ACF JSON and Tabler icons
$type_options = [
    'note' => [
        'color' => 'frost',
        'icon' => 'note',
    ],
    'tip' => [
        'color' => 'green',
        'icon' => 'bulb-filled',
    ],
    'info' => [
        'color' => 'blue',
        'icon' => 'info-circle-filled',
    ],
    'warning' => [
        'color' => 'orange',
        'icon' => 'alert-triangle-filled',
    ],
    'danger' => [
        'color' => 'red',
        'icon' => 'alert-circle-filled',
    ],
];

$type_key = isset($type_options[$type_value]) ? $type_value : 'note';
$type = $type_options[$type_key];

?>

<div class="bg-frost-0 border-2 border-solid border-<?php echo esc_attr($type['color']); ?>-300 mt-6 mb-8 dark:border-<?php echo esc_attr($type['color']); ?>-900">
    <div class="flex justify-start items-center gap-1.5 shrink-0 px-4 py-2.5 border-b-2 border-<?php echo esc_attr($type['color']); ?>-300 bg-<?php echo esc_attr($type['color']); ?>-50 dark:bg-<?php echo esc_attr($type['color']); ?>-900 dark:border-<?php echo esc_attr($type['color']); ?>-900">
      <span class="w-3.5 h-auto inline-flex justify-center items-center text-<?php echo esc_attr($type['color']); ?>-600 dark:text-<?php echo esc_attr($type['color']); ?>-100"><?php echo wp_documentation_svg($type['icon']); ?></span>
      <div class="text-xs font-semibold m-0 text-<?php echo esc_attr($type['color']); ?>-600 dark:text-<?php echo esc_attr($type['color']); ?>-100"><?php echo esc_html($title); ?></div>
    </div>

    <div class="px-4 py-2">
        <?php echo wp_kses_post($content); ?>

        <?php if(!empty($link)): ?>
            <div class="my-4">
                <a 
                    href="<?php echo esc_url($link['url']); ?>" 
                    class="inline-flex justify-center items-center !text-<?php echo esc_attr($type['color']); ?>-600 text-sm underline font-semibold transition duration-200 ease-in-out" 
                    target="<?php echo esc_attr($link['target']); ?>">
                    <?php echo esc_html($link['title']); ?>
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>