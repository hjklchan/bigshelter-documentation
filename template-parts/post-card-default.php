<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

if ($args) {
    extract($args);
}


// $headings = wp_documentation_get_level_2_headings(get_the_content());
// 
// Lucask: 自定义的 wp_documentation_get_level_2_headings_lucask(内容, 最大匹配数) 功能函数
// 		   用于扫描文章的 h2 标签，若 h2 标签的数量匹配到最大的限制（默认 6 个），则不再匹配，而应该显示 "..."。
// 		   此函数用于优化标签匹配数量，防止全章文扫面。
$headings = wp_documentation_get_level_2_headings_lucask(get_the_content(), 4, '[...]');
$author_id = get_the_author_meta('ID');

?>

<article class="relative group border border-frost-200 bg-frost-0 p-6 flex flex-col overflow-hidden">
    <?php if(has_post_thumbnail()): ?>
        <a href="<?php the_permalink(); ?>" class="block w-full h-auto rounded overflow-hidden mb-6 border-frost-300 border-1 border-solid">
            <?php the_post_thumbnail('large', ['class' => 'w-full h-auto object-cover']); ?>
        </a>
    <?php endif; ?>

    <div class="flex flex-col grow gap-2">
        <a href="<?php the_permalink(); ?>" class="block text-xs text-frost-700">
            <span class="sr-only"><?php esc_html_e('Posted on: ', 'wp-documentation'); ?></span>
            <?php echo date_i18n('F jS, Y', strtotime(get_the_date())); ?>
        </a>            

        <h2 class="text-2xl mt-4">
            <a class="block text-frost-800 hover:underline" href="<?php the_permalink(); ?>">
                <?php the_title(); ?>
            </a>
        </h2>
        
        <div><?php the_excerpt(); ?></div>

        <ul class="list-disc mt-4 pl-4 space-y-2 mb-4">
			<!-- Lucask: 最大的 index 下标值 -->
			<?php $max_index_of_headings = count($headings) - 1; ?>
            <?php foreach($headings as $index => $heading): ?>
				<!-- Lucask: 如果最大的 index 值与当前循环的 index 匹配，则输出最后一个元素并退出循环 -->
				<?php if ($index === $max_index_of_headings): ?>
					<!-- 输出 "..." -->
					<?php echo $headings[$max_index_of_headings] ?>
					<?php break; ?>
				<?php endif ?>
                <li>
                    <a class="text-sm font-medium underline hover:no-underline" href="<?php the_permalink(); ?>#<?php echo sanitize_title($heading); ?>">
                        <?php echo esc_html($heading); ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>

        <div class="flex justify-start items-center gap-2 pt-6 mt-auto font-medium border-t-2 border-frost-900">
			<!-- Lucask: TODO: 如果没有头像则不展示 -->
            <span class="w-8 h-8 rounded-full overflow-hidden">
                <?php echo get_avatar($author_id, 100); ?>
            </span>

            <a class="text-sm" href="<?php echo esc_url(get_author_posts_url($author_id)); ?>">
                <?php the_author(); ?>
            </a>
        </div>
    </div>
</article>

