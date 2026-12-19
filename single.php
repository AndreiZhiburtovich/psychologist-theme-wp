<?php get_header(); ?>
<main class="container">
    <?php while (have_posts()) : the_post(); ?>
        <article class="single-post">
            <h1><?php the_title(); ?></h1>
            <time><?php echo get_the_date(); ?></time>
            <div class="post-content"><?php the_content(); ?></div>
        </article>
    <?php endwhile; ?>
</main>
<?php get_footer(); ?>
