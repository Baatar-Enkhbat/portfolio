/** タイピング効果: data-typed='["A","B"]' の単語を順に表示 */
import { $, parseJSON, reducedMotion } from './utils.js';

export function initTyped() {
  const el = $('[data-typed]');
  if (!el) return;
  const words = parseJSON(el.dataset.typed);
  if (words.length < 2 || reducedMotion()) return;

  let wi = 0, ci = words[0].length, deleting = true;
  const tick = () => {
    const word = words[wi];
    ci += deleting ? -1 : 1;
    el.textContent = word.slice(0, ci);
    let wait = deleting ? 40 : 85;
    if (!deleting && ci === word.length) { deleting = true; wait = 2000; }
    else if (deleting && ci === 0) { deleting = false; wi = (wi + 1) % words.length; wait = 300; }
    setTimeout(tick, wait);
  };
  setTimeout(tick, 2200);
}
