document.addEventListener('DOMContentLoaded', () => {
  const dateInput = document.querySelector('[name="booking_date"]');
  if (dateInput) {
    const today = new Date();
    const local = new Date(today.getTime() - today.getTimezoneOffset()*60000).toISOString().slice(0,10);
    dateInput.min = local;
  }
  document.querySelectorAll('[data-confirm]').forEach(el => {
    el.addEventListener('click', e => {
      if (!confirm(el.dataset.confirm || 'Yakin ingin melanjutkan?')) e.preventDefault();
    });
  });
});
