<?php

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
};

if (!empty($args)) {
    extract($args);
};

$labels = get_the_terms($document['ID'], 'doc_label');  

?>


<?php if ($labels && !is_wp_error($labels)): ?>
    <?php 
        $label = (array) $labels[0];
        $label_color = get_field('color', 'doc_label_' . $label['term_id']);
        $label_icon = get_field('icon', 'doc_label_' . $label['term_id']);
    ?>

    <span class="<?php echo !empty($label_color) ? 'bg-[' . esc_attr($label_color) . ']/10' .' text-['. esc_attr($label_color).']' : 'bg-primary-100 text-primary' ?> text-[0.625rem] leading-none !font-bold px-1.5 py-1 rounded !no-underline ml-1 inline-flex justify-center items-center gap-1">
        <?php if (!empty($label_icon) && 'dashicons' === $label_icon['type']): ?>
            <i class="dashicons <?php echo esc_attr($label_icon['value']); ?> !text-[0.625rem] !w-auto !h-auto"></i>
        <?php endif; ?>

        <?php echo esc_html($label['name']); ?>
    </span>
<?php endif; ?>