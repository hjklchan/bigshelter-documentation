<?php

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

if ($args) {
    extract($args);
}

?>

<?php if (!empty($icon) && 'media_library' === $icon['type'] ):
    $attachment_id = $icon['value']['ID'];
    $size = 'full'; // (thumbnail, medium, large, full, or custom size)

    $image_html = wp_get_attachment_image( $attachment_id, $size, false, array(
        'class' => 'w-auto h-auto max-w-[2.5rem] max-h-8',
        'alt'   => esc_attr( $icon['value']['alt'] ),
    ) );
    echo wp_kses_post( $image_html );
?>
<?php elseif(!empty($icon) && 'url' === $icon['type']): ?>
    <img class="w-auto h-auto max-w-[2.5rem] max-h-8 shrink-0" src="<?php echo esc_attr( $icon['value'] ); ?>" alt="">
<?php else: ?>
    <span class="w-8 h-8 inline-flex justify-center items-center rounded-md p-2 border border-solid shrink-0 bg-<?php echo esc_attr($color); ?>-50 text-<?php echo esc_attr($color); ?>-700 border-<?php echo esc_attr($color); ?>-700 dark:bg-<?php echo esc_attr($color); ?>-900 dark:text-<?php echo esc_attr($color); ?>-100 dark:border-<?php echo esc_attr($color); ?>-700">
        <?php if (!empty($icon) && 'dashicons' === $icon['type']): ?>
            <span class="dashicons <?php echo esc_attr($icon['value']); ?>"></span>
        <?php else: ?>
            <?php echo wp_documentation_svg('book'); ?>
        <?php endif; ?>
    </span>
<?php endif; ?>