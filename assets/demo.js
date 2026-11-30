// Los formularios son de muestra: no envían ni guardan nada.
document.querySelectorAll('form.demo').forEach(function (form) {
  form.addEventListener('submit', function (ev) {
    ev.preventDefault();
    var aviso = form.querySelector('.resultado');
    if (!aviso) {
      aviso = document.createElement('p');
      aviso.className = 'resultado';
      aviso.setAttribute('role', 'status');
      form.appendChild(aviso);
    }
    aviso.textContent = 'Demostración: no se envió ni se guardó nada.';
    form.reset();
  });
});
