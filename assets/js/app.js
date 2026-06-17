document.addEventListener('DOMContentLoaded', function () {
  // Cierra las alertas flash automáticamente después de unos segundos
  document.querySelectorAll('.alert').forEach(function (alertEl) {
    setTimeout(function () {
      alertEl.style.transition = 'opacity 0.4s ease';
      alertEl.style.opacity = '0';
      setTimeout(function () { alertEl.remove(); }, 400);
    }, 4000);
  });
});