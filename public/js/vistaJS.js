// ✅ FIX #16: eliminados todos los console.log de debug

// Modal agregar curso
const openModal  = document.querySelector('.abrirModalModulos');
const modal      = document.querySelector('.modalModulos');
const closeModal = document.querySelector('.modalModulos__close');
const formularioAgregar    = document.getElementById('formAgregarCurso');
const formularioActualizar = document.getElementById('formActualizarCurso');

openModal.addEventListener('click', (e) => {
    e.preventDefault();
    modal.classList.add('modal--show');
});

formularioAgregar.addEventListener('submit', function(e) {
    const nombre      = document.getElementById('nombreAgregarCurso').value.trim();
    const kit         = document.getElementById('kitAgregarCurso').value.trim();
    const descripcion = document.getElementById('descripcionAgregarCurso').value.trim();
    const archivo     = document.getElementById('agregarImgCurso');
    const mensajeError = document.getElementById('mensajeErrorAgregar');

    if (nombre === '' || kit === '' || descripcion === '' || archivo.files.length === 0) {
        mensajeError.textContent = 'Por favor, completa todos los campos.';
        mensajeError.style.display = 'block';
        e.preventDefault();
        return;
    }
    mensajeError.style.display = 'none';
});

closeModal.addEventListener('click', (e) => {
    e.preventDefault();
    modal.classList.remove('modal--show');
});

// Modal actualizar curso
const openModal2  = document.querySelectorAll('.abrirModalCursosActualizar');
const modal2      = document.querySelector('.modalCursosActualizar');
const closeModal2 = document.querySelector('.modalCurosActualizar__close');

openModal2.forEach(boton => {
    boton.addEventListener('click', (e) => {
        e.preventDefault();
        modal2.classList.add('modal--show');

        const id          = e.currentTarget.dataset.id;
        const nombre      = e.currentTarget.dataset.nombre;
        const idKit       = e.currentTarget.dataset.idkit;
        const kit         = e.currentTarget.dataset.kit;
        const descripcion = e.currentTarget.dataset.descripcion;
        const idEncargado = e.currentTarget.dataset.idEncargado;

        document.getElementById('actualizarID').value          = id;
        document.getElementById('actualizarIDKit').value       = idKit;
        document.getElementById('actualizarNombre').value      = nombre;
        document.getElementById('actualizarKit').value         = kit;
        document.getElementById('actualizarDescripcion').value = descripcion;
        document.getElementById('encargadoActualizar').value   = idEncargado;
    });
});

formularioActualizar.addEventListener('submit', function(e) {
    const nombre       = document.getElementById('actualizarNombre').value.trim();
    const kit          = document.getElementById('actualizarKit').value.trim();
    const descripcion  = document.getElementById('actualizarDescripcion').value.trim();
    const mensajeError = document.getElementById('mensajeErrorActualizar');

    if (nombre === '' || kit === '' || descripcion === '') {
        mensajeError.textContent = 'Por favor, completa todos los campos.';
        mensajeError.style.display = 'block';
        e.preventDefault();
        return;
    }
    mensajeError.style.display = 'none';
});

closeModal2.addEventListener('click', (e) => {
    e.preventDefault();
    modal2.classList.remove('modal--show');
});

// Modal eliminar curso
const openModal3  = document.querySelectorAll('.abrirModalCursosEliminar');
const modal3      = document.querySelector('.modalCursosEliminar');
const closeModal3 = document.querySelector('.modalCurosEliminar__close');

openModal3.forEach(boton => {
    boton.addEventListener('click', (e) => {
        e.preventDefault();
        modal3.classList.add('modal--show');

        const id    = e.currentTarget.dataset.id;
        const idKit = e.currentTarget.dataset.idkit;

        document.getElementById('eliminarID').value    = id;
        document.getElementById('eliminarIDKit').value = idKit;
    });
});

closeModal3.addEventListener('click', (e) => {
    e.preventDefault();
    modal3.classList.remove('modal--show');
});

// ✅ FIX #15: buscador con comprobación de existencia de elementos
document.addEventListener('DOMContentLoaded', function () {
    const campoBusqueda = document.getElementById('busqueda');
    if (!campoBusqueda) return;

    campoBusqueda.addEventListener('input', function () {
        const filtro = this.value.toLowerCase();
        const cursos = document.querySelectorAll('.cursos');

        cursos.forEach(function (curso) {
            const tituloCurso = curso.querySelector('.tituloCurso');
            if (!tituloCurso) return;
            const nombre = tituloCurso.textContent.toLowerCase();
            curso.style.display = nombre.includes(filtro) ? '' : 'none';
        });
    });
});