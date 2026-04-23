//Modal agregar usuario
const openModal = document.querySelector('.abrirModalUsuariosAgregar');
const modal = document.querySelector('.modalUsuariosAgregar');
const closeModal = document.querySelector('.modalUsuariosAgregar__close');

openModal.addEventListener('click', (e)=>{
    e.preventDefault();
    modal.classList.add('modal--show');
});

closeModal.addEventListener('click', (e)=>{
    e.preventDefault();
    modal.classList.remove('modal--show');
});

document.getElementById("formAgregar").addEventListener("submit", function(e){
    let usuario = document.getElementById('nombre').value;
    let contra = document.getElementById('password').value;
    let correo = document.getElementById('email').value;


    if (usuario === '' || contra === '' || correo === '') {
        e.preventDefault(); 
        document.getElementById("mensajeError").textContent = "Llene todos los campos";
    } else {
        document.getElementById("mensajeError").textContent = "";
    }
})

// Modal actualizar usuario
const openModal2 = document.querySelectorAll('.abrirModalUsuariosActualizar');
const modal2 = document.querySelector('.modalUsuariosActualizar');
const closeModal2 = document.querySelector('.modalUsuariosActualizar__close');

openModal2.forEach(boton => {
    boton.addEventListener('click', (e) => {
        e.preventDefault();
        modal2.classList.add('modal--show');

        const id = e.currentTarget.dataset.id;
        const rol = e.currentTarget.dataset.rol;
        const nombre = e.currentTarget.dataset.nombre;
        const correo = e.currentTarget.dataset.correo;

        document.getElementById("actualizarID").value = id; 
        document.getElementById("nombreActualizar").value = nombre;
        document.getElementById("emailActualizar").value = correo;

        let selects;

        if(rol == "docente" ){
            selects = '<option value="3">Docente</option><option value="2">Bodeguero</option>';
        }
        else{
            selects = '<option value="2">Logística</option><option value="3">Docente</option>';
        }

        document.getElementById("rolActualizar").innerHTML = selects;
    });
});

closeModal2.addEventListener('click', (e) => {
    e.preventDefault();
    modal2.classList.remove('modal--show');
});

document.getElementById("formActualizar").addEventListener("submit", function(e) {
    let usuario = document.getElementById('nombreActualizar').value;
    let correo = document.getElementById('emailActualizar').value;


    if (usuario === '' || correo === '') {
        e.preventDefault(); 
        document.getElementById("mensajeErrorActu").textContent = "Llene todos los campos";
    } else {
        document.getElementById("mensajeErrorActu").textContent = "";
    }
})


// Modal borrar usuario
const openModal3 = document.querySelectorAll('.abrirModalUsuariosEliminar');
const modal3 = document.querySelector('.modalUsuariosEliminar'); // Solo uno si es general
const closeModal3 = document.querySelector('.modalUsuariosEliminar__close');

openModal3.forEach(boton => {
    boton.addEventListener('click', (e) => {
        e.preventDefault();
        modal3.classList.add('modal--show');

        const id = e.currentTarget.dataset.id;

        document.getElementById("eliminarID").value = id;
    });
});


closeModal3.addEventListener('click', (e) => {
    e.preventDefault();
    modal3.classList.remove('modal--show');
});