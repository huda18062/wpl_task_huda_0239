document.addEventListener('DOMContentLoaded', () => {
  const navToggleBtn = document.getElementById('navToggle');
  const navMobile = document.getElementById('navMobile');
  if (navToggleBtn && navMobile) {
    navToggleBtn.addEventListener('click', () => navMobile.classList.toggle('active'));
  }
  const yearEl = document.getElementById('year');
  if (yearEl) yearEl.textContent = new Date().getFullYear();
});
