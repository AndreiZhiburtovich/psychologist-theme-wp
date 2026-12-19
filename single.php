<?php get_header(); ?>
<main class="single-page">
    <div class="container">
        <?php while (have_posts()) : the_post(); ?>
            <article class="single-post">
                <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>" class="back-link">&larr; Все статьи блога</a>
                <time class="post-date"><?php echo get_the_date(); ?></time>
                <h1><?php the_title(); ?></h1>
                
                <?php if (has_post_thumbnail()) : ?>
                    <div class="single-thumb"><?php the_post_thumbnail('large'); ?></div>
                <?php endif; ?>

                <div class="post-content"><?php the_content(); ?></div>

                <div class="single-cta">
                    <h3>Откликается тема статьи?</h3>
                    <p>Вы можете записаться на консультацию, чтобы разобрать вашу ситуацию бережно и конфиденциально.</p>
                    <a href="<?php echo esc_url(home_url('/#contacts')); ?>" class="btn-header">Записаться на сессию</a>
                </div>
            </article>
        <?php endwhile; ?>
    </div>
</main>
<?php get_footer(); ?>
