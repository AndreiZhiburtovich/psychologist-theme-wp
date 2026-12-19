<?php
$front_id = get_option('page_on_front');
$tg       = get_field('contact_tg', $front_id);
$phone    = get_field('contact_phone', $front_id);
$privacy  = get_privacy_policy_url();
?>
<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-col">
            <strong class="footer-logo"><?php bloginfo('name'); ?></strong>
            <p class="footer-note">Индивидуальное психологическое консультирование. Конфиденциально и бережно.</p>
        </div>

        <div class="footer-col">
            <span class="footer-title">Навигация</span>
            <?php wp_nav_menu(['theme_location' => 'main_menu', 'container' => false, 'menu_class' => 'footer-menu']); ?>
        </div>

        <div class="footer-col">
            <span class="footer-title">Связь и документы</span>
            <?php if ($phone): ?>
                <p><a href="tel:<?php echo esc_attr($phone); ?>"><?php echo esc_html($phone); ?></a></p>
            <?php endif; ?>
            <?php if ($tg): ?>
                <p><a href="<?php echo esc_url($tg); ?>" target="_blank">Telegram</a></p>
            <?php endif; ?>
            <?php if ($privacy): ?>
                <p><a href="<?php echo esc_url($privacy); ?>">Политика конфиденциальности</a></p>
            <?php endif; ?>
        </div>
    </div>
    <div class="container footer-bottom">
        <span>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?></span>
        <span>Не является медицинской услугой</span>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
