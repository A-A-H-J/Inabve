const formulario = document.getElementById('formLogin');
const usuarioInput = document.getElementById('usuario');
const contraInput = document.getElementById('contra');
const mensajeError = document.getElementById('mensajeError');


formulario.addEventListener('submit', function(e) {
    let usuario = document.getElementById('usuario').value;
    let contra = document.getElementById('contra').value;

    if (usuario === '' || contra === '') {
        e.preventDefault(); 
        if(usuario === ''){
            usuarioInput.style.border = '2px solid #e57373';
        }

        if(contra === ''){
            contraInput.style.border = '2px solid #e57373';
        }

        mensajeError.innerText = 'Algún input contiene datos vacíos';
    } else {
        //Se envia el formulario
    }
});

