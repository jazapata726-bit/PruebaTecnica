document.querySelectorAll('form[data-eliminar]').forEach((formulario) => {
    formulario.addEventListener('submit', (evento) => {
        if (!window.confirm('¿Seguro que quieres eliminar esta tarea?')) {
            evento.preventDefault();
        }
    });
    formulario.querySelector('button').disabled = false;
});

document.querySelectorAll('[data-contador]').forEach((contador) => {
    const campo = document.getElementById(contador.dataset.contador);
    const limite = Number(campo.dataset.limite);

    function actualizar() {
        const longitud = Array.from(campo.value).length;
        contador.textContent = longitud + ' / ' + limite;
        contador.classList.toggle('excedido', longitud > limite);
    }

    campo.addEventListener('input', actualizar);
    contador.hidden = false;
    actualizar();
});

const filtros = document.querySelector('.filtros');
if (filtros) {
    const botones = filtros.querySelectorAll('button');
    const tareas = document.querySelectorAll('[data-estado]');
    const mensaje = document.querySelector('.sin-resultados');

    botones.forEach((boton) => {
        boton.addEventListener('click', () => {
            const filtro = boton.dataset.filtro;
            botones.forEach((otro) => otro.setAttribute('aria-pressed', String(otro === boton)));
            tareas.forEach((tarea) => {
                tarea.hidden = filtro !== 'todas' && tarea.dataset.estado !== filtro;
            });
            mensaje.hidden = Boolean(document.querySelector('[data-estado]:not([hidden])'));
            mensaje.textContent = filtro === 'pendiente'
                ? 'No tienes tareas pendientes.'
                : 'Todavía no has completado ninguna tarea.';
        });
    });
    filtros.hidden = false;
}
