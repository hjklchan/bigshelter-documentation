<?php

/**
 * Template Name: Docs (Home)
 *
 */

get_header(); 

$theme_options = function_exists('get_field') ? get_field('wp_documentation_options', 'option') : wp_documentation_get_default_options();

if(empty($theme_options)) {
  $theme_options = wp_documentation_get_default_options();
};

$document_args = [
  'post_type'      => 'docs',
  'posts_per_page' => 10000,
  'orderby'        => 'menu_order',
  'order' => 'ASC',
];

if(!empty($parent)) {
  $document_args['post_parent'] = $parent->ID;
};

$documents = wp_documentation_get_document_hierarchy($document_args);
$colors = ['teal', 'purple', 'yellow', 'rose', 'indigo', 'pink', 'amber', 'sky', 'emerald', 'fuchsia', 'lime'];

if(!empty($theme_options['icon_style'])) {
  if($theme_options['icon_style'] === 'monochromatic') {
    $colors = ['frost'];
  } elseif($theme_options['icon_style'] === 'single_color') {
    $colors = [$theme_options['icon_color']];
  }
};

$hero_layout = !empty($theme_options['docs_home_hero_layout']) ? $theme_options['docs_home_hero_layout'] : 'searchbar';
$grid_card = !empty($theme_options['docs_home_grid_card']) ? $theme_options['docs_home_grid_card'] : 'informative';
$faq_layout = !empty($theme_options['docs_home_faq_layout']) ? $theme_options['docs_home_faq_layout'] : 'default';

$title = !empty($theme_options['docs_home_hero_content']['title']) ? $theme_options['docs_home_hero_content']['title'] : null;
$description = !empty($theme_options['docs_home_hero_content']['description']) ? $theme_options['docs_home_hero_content']['description'] : null;
$commmand = !empty($theme_options['docs_home_hero_content']['command']) ? $theme_options['docs_home_hero_content']['command'] : null;
$link = !empty($theme_options['docs_home_hero_content']['link']) ? $theme_options['docs_home_hero_content']['link'] : null;

?>

<div id="content">
  <?php 
    get_template_part('template-parts/docs-hero', $hero_layout, [
      'title' => $title,
      'description' => $description,
      'command' => !empty($commmand) ? $commmand : null,
      'link' => !empty($link) ? $link : [
        'url' => '#grid',
        'title' => __('Get Started', 'wp-documentation'),
      ],
    ]);
  ?>

  <?php 
    get_template_part('template-parts/docs-grid', $grid_card, [
      'documents' => $documents,
      'colors' => $colors,
    ]); 
  ?>
  <?php get_template_part('template-parts/docs-faq', $faq_layout); ?>
</div>


<?php
get_footer();
