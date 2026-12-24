<?php
/* Template Name: Sitemap Page */

get_header();
?>

<h1>Website Sitemap</h1>

<h2>Pages</h2>
<ul>
<?php
wp_list_pages([
  'title_li' => ''
]);
?>
</ul>

<h2>Posts</h2>
<ul>
<?php
$posts = get_posts(['numberposts' => -1]);
foreach ($posts as $post) {
  echo '<li><a href="' . get_permalink($post->ID) . '">' . $post->post_title . '</a></li>';
}
?>
</ul>

<h2>Categories</h2>
<ul>
<?php
wp_list_categories([
  'title_li' => ''
]);
?>
</ul>

<?php get_footer(); ?>