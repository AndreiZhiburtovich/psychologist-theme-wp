<?php $source = $args['source'] ?? 'Общая форма'; ?>
<form class="js-lead-form lead-form">
    <input type="hidden" name="form_source" value="<?php echo esc_attr($source); ?>">
    <input type="text" name="website_url" style="display:none;" tabindex="-1" autocomplete="off">
    <input type="text" name="client_name" placeholder="Ваше имя" required>
    <input type="text" name="client_contact" placeholder="Телефон или ник в Telegram" required>
    <label class="consent-label">
        <input type="checkbox" required>
        Согласен(а) на обработку персональных данных
    </label>
    <button type="submit">Записаться</button>
    <div class="form-status" aria-live="polite"></div>
</form>
