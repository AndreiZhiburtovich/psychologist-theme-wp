document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.js-lead-form').forEach(form => {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const status = form.querySelector('.form-status');
            const btn = form.querySelector('button[type="submit"]');
            const formData = new FormData(form);
            formData.append('action', 'send_lead');
            formData.append('nonce', themeAjax.nonce);

            btn.disabled = true;
            status.textContent = 'Отправка...';

            try {
                const res = await fetch(themeAjax.url, { method: 'POST', body: formData });
                const data = await res.json();
                status.textContent = data.data.message;
                if (data.success) form.reset();
            } catch {
                status.textContent = 'Ошибка сети. Напишите, пожалуйста, в мессенджер.';
            } finally {
                btn.disabled = false;
            }
        });
    });
});
