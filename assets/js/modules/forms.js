/** Ajax フォーム送信 (お問い合わせ / 購読): form[data-ajax-form] */
import { $, $$ } from './utils.js';

export function initForms() {
  $$('form[data-ajax-form]').forEach(form => form.addEventListener('submit', async e => {
    e.preventDefault();
    const btn = $('button', form);
    const msg = $('[data-form-msg]', form);
    const label = btn.innerHTML;
    btn.disabled = true;
    btn.textContent = '送信中…';

    const show = (text, ok) => {
      msg.textContent = text;
      msg.classList.remove('text-emerald-600', 'text-rose-600');
      msg.classList.add(ok ? 'text-emerald-600' : 'text-rose-600');
    };

    try {
      const res = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' } });
      const data = await res.json();
      show(data.ok ? data.message : data.error, data.ok);
      if (data.ok) form.reset();
    } catch {
      show('通信エラーが発生しました。時間をおいて再度お試しください。', false);
    } finally {
      btn.disabled = false;
      btn.innerHTML = label;
    }
  }));
}
