document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.pos-role-choice input').forEach((input) => {
    input.addEventListener('change', () => {
      document.querySelectorAll('.pos-role-choice').forEach((choice) => choice.classList.remove('is-selected'));
      input.closest('.pos-role-choice')?.classList.add('is-selected');
    });
  });

  const toggle = document.getElementById('toggle-password');
  const input = document.getElementById(toggle?.getAttribute('aria-controls') || 'password');
  const icon = toggle?.querySelector('i');

  if (!toggle || !input || !icon) return;

  toggle.addEventListener('click', () => {
    const isHidden = input.type === 'password';
    input.type = isHidden ? 'text' : 'password';
    icon.classList.toggle('bx-hide', !isHidden);
    icon.classList.toggle('bx-show', isHidden);
    toggle.setAttribute('aria-pressed', String(isHidden));
    toggle.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    input.focus();
  });
});
