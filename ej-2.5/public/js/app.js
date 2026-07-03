document.addEventListener('DOMContentLoaded', () => {
  inicializarBusqueda();
  inicializarContador();
  inicializarModalEliminar();
});

/**
 * Búsqueda en vivo: filtra las tarjetas de apuntes mientras el usuario
 * escribe, sin recargar la página ni consultar el servidor.
 */
function inicializarBusqueda() {
  const input = document.getElementById('buscador-apuntes');
  if (!input) return;

  const tarjetas = document.querySelectorAll('.apunte-card');
  const sinResultados = document.getElementById('sin-resultados');

  input.addEventListener('input', () => {
    const termino = input.value.trim().toLowerCase();
    let visibles = 0;

    tarjetas.forEach((tarjeta) => {
      const titulo = tarjeta.dataset.titulo || '';
      const materia = tarjeta.dataset.materia || '';
      const coincide = titulo.includes(termino) || materia.includes(termino);

      tarjeta.hidden = !coincide;
      if (coincide) visibles++;
    });

    if (sinResultados) {
      sinResultados.hidden = visibles !== 0 || tarjetas.length === 0;
    }
  });
}

/**
 * Contador de caracteres en el textarea de contenido del apunte.
 */
function inicializarContador() {
  const textarea = document.getElementById('contenido-apunte');
  const contador = document.getElementById('contador-caracteres');
  if (!textarea || !contador) return;

  const actualizar = () => {
    contador.textContent = textarea.value.length;
  };

  actualizar();
  textarea.addEventListener('input', actualizar);
}

/**
 * Modal de confirmación elegante antes de eliminar un apunte,
 * en vez de usar el confirm() nativo del navegador.
 */
function inicializarModalEliminar() {
  const modal = document.getElementById('modal-eliminar');
  const tituloEl = document.getElementById('modal-titulo-apunte');
  const form = document.getElementById('form-eliminar');
  const btnCancelar = document.getElementById('modal-cancelar');
  if (!modal) return;

  document.querySelectorAll('.btn-eliminar').forEach((boton) => {
    boton.addEventListener('click', () => {
      const id = boton.dataset.id;
      const titulo = boton.dataset.titulo;

      tituloEl.textContent = `"${titulo}"`;
      form.action = `index.php?accion=apunte-eliminar&id=${id}`;
      modal.hidden = false;
    });
  });

  const cerrarModal = () => { modal.hidden = true; };

  btnCancelar.addEventListener('click', cerrarModal);
  modal.addEventListener('click', (e) => {
    if (e.target === modal) cerrarModal();
  });
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && !modal.hidden) cerrarModal();
  });
}
