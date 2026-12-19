<?php get_header(); ?>
<main>
    <section class="hero">
        <div class="container hero-grid">
            <div class="hero-content">
                <span class="badge">Бережная психологическая помощь</span>
                <h1><?php echo esc_html(get_field('hero_title') ?: get_bloginfo('name')); ?></h1>
                <?php if ($sub = get_field('hero_subtitle')): ?>
                    <p class="hero-subtitle"><?php echo esc_html($sub); ?></p>
                <?php endif; ?>
                
                <div class="hero-form-box">
                    <p class="form-title">Записаться на первую консультацию</p>
                    <?php get_template_part('template-parts/form-callback', null, ['source' => 'Первый экран']); ?>
                </div>
            </div>

            <div class="hero-media">
                <?php if ($photo = get_field('hero_photo')): ?>
                    <img src="<?php echo esc_url($photo['url']); ?>" alt="<?php echo esc_attr($photo['alt']); ?>">
                <?php else: ?>
                    <div class="photo-placeholder">Загрузите ваше портретное фото во вкладке «Первый экран»</div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section id="issues" class="issues">
        <div class="container">
            <div class="section-header">
                <h2>С какими запросами я работаю</h2>
                <p>Если вы не нашли свою ситуацию в списке, напишите мне — мы обсудим это на первой встрече</p>
            </div>
            <?php if (have_rows('issues_list')): ?>
                <ul class="issues-grid">
                    <?php while (have_rows('issues_list')): the_row(); ?>
                        <li>
                            <span class="issue-dot"></span>
                            <span><?php echo esc_html(get_sub_field('issue_text')); ?></span>
                        </li>
                    <?php endwhile; ?>
                </ul>
            <?php endif; ?>
        </div>
    </section>

    <section id="education" class="education section-alt">
        <div class="container">
            <h2>Образование и квалификация</h2>
            <div class="about-content"><?php echo wp_kses_post(get_field('about_text')); ?></div>
            <?php if ($diplomas = get_field('diplomas_gallery')): ?>
                <div class="diplomas-grid">
                    <?php foreach ($diplomas as $img): ?>
                        <a href="<?php echo esc_url($img['url']); ?>" target="_blank" class="diploma-item">
                            <img src="<?php echo esc_url($img['sizes']['medium']); ?>" alt="<?php echo esc_attr($img['alt']); ?>">
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section id="prices" class="prices">
        <div class="container">
            <h2>Форматы работы и стоимость</h2>
            <?php if (have_rows('services_list')): ?>
                <div class="services-grid">
                    <?php while (have_rows('services_list')): the_row(); ?>
                        <div class="service-card">
                            <div class="service-top">
                                <h3><?php echo esc_html(get_sub_field('service_name')); ?></h3>
                                <div class="service-meta">
                                    <span><?php echo esc_html(get_sub_field('service_duration')); ?></span>
                                    <strong><?php echo esc_html(get_sub_field('service_price')); ?></strong>
                                </div>
                            </div>
                            <p class="service-desc"><?php echo esc_html(get_sub_field('service_desc')); ?></p>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section id="faq" class="faq section-alt">
        <div class="container">
            <div class="section-header">
                <h2>Частые вопросы</h2>
                <p>Ответы на то, что обычно волнует перед первой консультацией</p>
            </div>
            <?php if (have_rows('faq_list')): ?>
                <div class="faq-list">
                    <?php while (have_rows('faq_list')): the_row(); ?>
                        <details class="faq-item">
                            <summary><?php echo esc_html(get_sub_field('faq_q')); ?></summary>
                            <div class="faq-answer">
                                <p><?php echo nl2br(esc_html(get_sub_field('faq_a'))); ?></p>
                            </div>
                        </details>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section id="contacts" class="contacts">
        <div class="container contacts-grid">
            <div class="contacts-info">
                <h2>Запись на консультацию</h2>
                <p class="contacts-lead">Оставьте контакты в форме или напишите напрямую в мессенджер — я отвечу в течение дня и помогу подобрать удобное время.</p>
                
                <div class="contact-links">
                    <?php if ($tg = get_field('contact_tg')): ?>
                        <a href="<?php echo esc_url($tg); ?>" target="_blank" class="btn-tg">Написать в Telegram</a>
                    <?php endif; ?>
                    <?php if ($phone = get_field('contact_phone')): ?>
                        <div class="contact-item">
                            <span>Телефон:</span>
                            <a href="tel:<?php echo esc_attr($phone); ?>"><?php echo esc_html($phone); ?></a>
                        </div>
                    <?php endif; ?>
                    <?php if ($address = get_field('contact_address')): ?>
                        <div class="contact-item">
                            <span>Кабинет:</span>
                            <strong><?php echo esc_html($address); ?></strong>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="contacts-form-card">
                <?php get_template_part('template-parts/form-callback', null, ['source' => 'Блок контактов']); ?>
            </div>
        </div>
    </section>
</main>
<?php get_footer(); ?>
