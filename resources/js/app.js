import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
  const panel = document.getElementById('tipsPanel');
  const closeBtn = document.getElementById('tipsCloseBtn');
  const hideBtn = document.getElementById('tipsHideBtn');

  if (!panel) return;

  const close = () => panel.classList.remove('is-open');

  closeBtn?.addEventListener('click', close);
  hideBtn?.addEventListener('click', close);
});
