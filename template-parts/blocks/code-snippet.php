<?php

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

$title = !empty($args['title']) ? $args['title'] : get_field('title');
$language = !empty($args['language']) ? $args['language'] : get_field('language');
$code_snippet = !empty($args['code_snippet']) ? $args['code_snippet'] : get_field('code_snippet');

?>

<div class="w-full border-frost-300 bg-frost-0 border border-solid my-7">
    <div class="flex justify-start items-center w-full h-10 border-b border-frost-300 font-semibold">
        <div class="grow px-4 text-xs flex justify-start items-center gap-1.5">
            <?php echo wp_documentation_svg('brand-'.esc_html($language), 'w-4 h-4 inline-flex justify-center items-center'); ?>
            <span><?php echo esc_html( $title ); ?></span>
        </div>

        <button 
            x-copy 
            data-copy="<?php echo esc_html($code_snippet); ?>"
            class="w-auto px-4 gap-1 h-full flex justify-center items-center text-xs font-semibold border-l border-frost-300 hover:bg-frost-100 active:bg-frost-200 focus:outline-none focus:ring-2 focus:ring-frost-500 focus:ring-opacity-50 transition duration-150 ease-in-out" 
            type="button" 
            aria-label="<?php esc_attr_e('Copy to clipboard', 'wp-documentation'); ?>">
            <span class="w-4 h-4 inline-flex justify-center items-center">
                <?php echo wp_documentation_svg('copy'); ?>
            </span>
            <span class="sr-only"><?php esc_html_e('Copy to clipboard', 'wp-documentation') ?></span>
        </button>
    </div>

    <pre class="!m-0 !p-0 w-full h-auto !border-0 !bg-frost-0"><code class="language-<?php echo esc_attr($language); ?>"><?php echo esc_html($code_snippet); ?></code></pre>
</div>
