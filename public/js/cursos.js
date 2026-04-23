const botonPDF    = document.getElementById('flechaPDF');
const pdfsOcultos = document.querySelectorAll('.pdfs-oculto');

botonPDF.addEventListener('click', function () {
    if (!botonPDF.classList.contains('rotada')) {
        pdfsOcultos.forEach((el) => el.classList.remove('pdfs-oculto'));
    } else {
        pdfsOcultos.forEach((el) => el.classList.add('pdfs-oculto'));
    }
    botonPDF.classList.toggle('rotada');
});

// Validación y envío del formulario de PDF
document.getElementById('formAgregarPDF').addEventListener('submit', function (e) {
    e.preventDefault();

    const archivoInput = document.getElementById('archivoPDF');
    const archivo      = archivoInput.files[0];

    if (!archivo) {
        alert('Selecciona un archivo PDF.');
        return;
    }

    if (archivo.type !== 'application/pdf') {
        alert('Solo se permiten archivos PDF.');
        archivoInput.value = '';
        return;
    }

    this.submit();
});

// Modal subir PDF
const openModal  = document.getElementById('agregarPDF');
const modal      = document.querySelector('.modalSubidaPDF');
const closeModal = document.querySelector('.modalSubidaPDF__close');

if (openModal) {
    openModal.addEventListener('click', (e) => {
        e.preventDefault();
        modal.classList.add('modal--show');
    });
}

closeModal.addEventListener('click', (e) => {
    e.preventDefault();
    modal.classList.remove('modal--show');
});

// Modal agregar recurso
const openModal2  = document.getElementById('agregarRecurso');
const modal2      = document.querySelector('.modalRecursosAgregar');
const closeModal2 = document.querySelector('.modalSubirRecurso__close');

if (openModal2) {
    openModal2.addEventListener('click', (e) => {
        e.preventDefault();
        modal2.classList.add('modal--show');
    });
}

closeModal2.addEventListener('click', (e) => {
    e.preventDefault();
    modal2.classList.remove('modal--show');
});

// Fetch para agregar recurso
const formAgregarRecurso = document.getElementById('formAgregar');

formAgregarRecurso.addEventListener('submit', async function (e) {
    e.preventDefault();

    const nombre    = document.getElementById('nombreAgregar').value.trim();
    const actiFijo  = document.getElementById('actAgregar').value.trim();
    const cantidad  = document.getElementById('cantidadAgregar').value.trim();
    const tipo      = document.getElementById('tipoAgregar').value.trim();
    const idKit     = document.getElementById('IDCurso').value.trim();
    const idCurso   = formAgregarRecurso.dataset.idcurso;
    const mensajeError = document.getElementById('mensajeErrorAgregar');

    if (nombre === '' || actiFijo === '' || cantidad === '' || tipo === '' || idKit === '') {
        mensajeError.textContent = 'Por favor, completa todos los campos.';
        mensajeError.style.display = 'block';
        return;
    }

    mensajeError.textContent  = '';
    mensajeError.style.display = 'none';

    const formData = new FormData();
    formData.append('nameAgregar',     nombre);
    formData.append('actAgregar',      actiFijo);
    formData.append('cantidadAgregar', cantidad);
    formData.append('tipoAgregar',     tipo);
    formData.append('idKit',           idKit);

    try {
        await fetch(`index.php?action=agregarRecurso&id=${idCurso}`, {
            method: 'POST',
            body: formData
        });

        const tabla      = await fetch(`index.php?action=obtenerTablaRecursos&id=${idCurso}`);
        const htmlTabla  = await tabla.text();
        document.getElementById('info-section').innerHTML = htmlTabla;

        formAgregarRecurso.reset();
        document.querySelector('.modalRecursosAgregar').classList.remove('modal--show');

    } catch (error) {
        console.error('Error al agregar recurso:', error);
    }
});

// Modal actualizar recurso
const modal3      = document.querySelector('.modalRecursosActualizar');
const closeModal3 = document.querySelector('.modalActualizarRecurso__close');

// Delegación de eventos — botones editar dentro de la tabla (cargada por AJAX)
document.getElementById('info-section').addEventListener('click', function (e) {
    const btnEditar = e.target.closest('button[title="Editar"]');
    if (!btnEditar) return;

    const tipo         = btnEditar.dataset.tipo;
    const nombre       = btnEditar.dataset.nombre;
    const cantidad     = btnEditar.dataset.cantidad;
    const activoFijo   = btnEditar.dataset.actfijo;
    const idactivofijo = btnEditar.dataset.idactivofijo;
    const id           = btnEditar.dataset.id;

    modal3.classList.add('modal--show');

    document.getElementById('IDRecurso').value    = id;
    document.getElementById('nombreActualizar').value  = nombre;
    document.getElementById('actActualizar').value     = activoFijo;
    document.getElementById('cantidadActualizar').value = cantidad;
    // ✅ FIX #5: campo corregido a IDActivoFijo
    document.getElementById('IDActivoFijo').value = idactivofijo;

    const selectTipo = document.getElementById('tipoActualizar');
    if (tipo === 'Consumible') {
        selectTipo.innerHTML = `
            <option value="1">Material</option>
            <option value="2" selected>Consumible</option>
        `;
        document.getElementById('tipoDefecto').value = '2';
    } else {
        selectTipo.innerHTML = `
            <option value="1" selected>Material</option>
            <option value="2">Consumible</option>
        `;
        document.getElementById('tipoDefecto').value = '1';
    }
});

closeModal3.addEventListener('click', function (e) {
    e.preventDefault();
    modal3.classList.remove('modal--show');
});

// Fetch para actualizar recurso
const formActualizarRecurso = document.getElementById('formActualizar');

formActualizarRecurso.addEventListener('submit', async function (e) {
    e.preventDefault();

    const id           = document.getElementById('IDRecurso').value.trim();
    const idKit        = document.getElementById('IDKit').value.trim();
    const nombre       = document.getElementById('nombreActualizar').value.trim();
    const actiFijo     = document.getElementById('actActualizar').value.trim();
    // ✅ FIX #5: campo correcto
    const idActiFijo   = document.getElementById('IDActivoFijo').value.trim();
    const cantidad     = document.getElementById('cantidadActualizar').value.trim();
    const tipo         = document.getElementById('tipoActualizar').value.trim();
    // ✅ FIX #6: campo correcto
    const tipoDefecto  = document.getElementById('tipoDefecto').value.trim();
    const idCurso      = formAgregarRecurso.dataset.idcurso;
    const mensajeError = document.getElementById('mensajeErrorActualizar');

    if (nombre === '' || actiFijo === '' || cantidad === '' || tipo === '' || idActiFijo === '') {
        mensajeError.textContent = 'Por favor, completa todos los campos.';
        mensajeError.style.display = 'block';
        return;
    }

    mensajeError.textContent  = '';
    mensajeError.style.display = 'none';

    const formData = new FormData();
    formData.append('nameActualizar',     nombre);
    formData.append('actActualizar',      actiFijo);
    formData.append('cantidadActualizar', cantidad);
    formData.append('tipoActualizar',     tipo);
    // ✅ FIX #5: enviar con el nombre correcto que espera el backend
    formData.append('idActivoFijo',       idActiFijo);
    formData.append('idRecurso',          id);
    formData.append('idKIT',              idKit);
    formData.append('tipoDefecto',        tipoDefecto);

    try {
        await fetch(`index.php?action=actualizarRecurso&id=${idCurso}`, {
            method: 'POST',
            body: formData
        });

        const tabla     = await fetch(`index.php?action=obtenerTablaRecursos&id=${idCurso}`);
        const htmlTabla = await tabla.text();
        document.getElementById('info-section').innerHTML = htmlTabla;

        document.querySelector('.modalRecursosActualizar').classList.remove('modal--show');

    } catch (error) {
        console.error('Error al actualizar recurso:', error);
    }
});

// Modal eliminar recurso
const modalEliminar  = document.querySelector('.modalRecursosEliminar');
const closeEliminar  = document.querySelector('.modalEliminarRecurso__close');

document.getElementById('info-section').addEventListener('click', function (e) {
    const btnEliminar = e.target.closest('button[title="Eliminar"]');
    if (!btnEliminar) return;

    const id   = btnEliminar.dataset.id;
    const tipo = btnEliminar.dataset.tipo;

    document.getElementById('IDRecursoEliminar').value  = id;
    document.getElementById('tipoRecursoElimiar').value = tipo;

    modalEliminar.classList.add('modal--show');
});

closeEliminar.addEventListener('click', function (e) {
    e.preventDefault();
    modalEliminar.classList.remove('modal--show');
});

// Fetch para eliminar recurso
const formEliminarRecurso = document.getElementById('formEliminar');

formEliminarRecurso.addEventListener('submit', async function (e) {
    e.preventDefault();

    const id      = document.getElementById('IDRecursoEliminar').value.trim();
    const tipo    = document.getElementById('tipoRecursoElimiar').value.trim();
    const idCurso = formAgregarRecurso.dataset.idcurso;

    const formData = new FormData();
    formData.append('IDRecurso', id);
    formData.append('tipo',      tipo);

    try {
        await fetch('index.php?action=eliminarRecurso', {
            method: 'POST',
            body: formData
        });

        const tabla     = await fetch(`index.php?action=obtenerTablaRecursos&id=${idCurso}`);
        const htmlTabla = await tabla.text();
        document.getElementById('info-section').innerHTML = htmlTabla;

        modalEliminar.classList.remove('modal--show');

    } catch (error) {
        console.error('Error al eliminar recurso:', error);
    }
});