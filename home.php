<?php get_header(); ?>
<main class="blog-page">
    <div class="container">
        <div class="section-header">
            <h1>Блог и статьи</h1>
            <p>Заметки о психологии, бережном отношении к себе и работе с тревогой</p>
        </div>

        <?php if (have_posts()) : ?>
            <div class="posts-grid">
                <?php while (have_posts()) : the_post(); ?>
                    <article class="post-card">
                        <?php if (has_post_thumbnail()) : ?>
                            <a href="<?php the_permalink(); ?>" class="post-thumb">
                                <?php the_post_thumbnail('medium_large'); ?>
                            </a>
                        <?php endif; ?>
                        <div class="post-body">
                            <time class="post-date"><?php echo get_the_date(); ?></time>
                            <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                            <div class="post-excerpt"><?php the_excerpt(); ?></div>
                            <a href="<?php the_permalink(); ?>" class="post-more">Читать статью &rarr;</a>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>
            <?php the_posts_pagination(['prev_text' => '&larr; Назад', 'next_text' => 'Вперед &rarr;']); ?>
        <?php else : ?>
            <p class="empty-msg">Скоро здесь появятся первые статьи.</p>
        <?php endif; ?>
    </div>
</main>
<?php get_footer(); ?>
