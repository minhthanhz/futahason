<?php
if (is_front_page()) {
    include get_template_directory() . '/front-page.php';
    exit;
}
get_header();
?>
<main><h1><?php the_title(); ?></h1><?php while (have_posts()) : the_post(); the_content(); endwhile; ?></main>
<?php get_footer(); ?>