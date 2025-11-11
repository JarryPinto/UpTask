const mobileMenuBtn = document.querySelector('#mobile-menu');
const cerraMenuBtn = document.querySelector('#cerrar-menu');
const sidebar = document.querySelector('.sidebar');

if(mobileMenuBtn) {
    mobileMenuBtn.addEventListener('click', function() {
        sidebar.classList.add('mostrar'); //toggle lo que hace es agregar y quitar la clase cada vez que demos click
    });
}

if (cerraMenuBtn) {
    cerraMenuBtn.addEventListener('click', function() {
        sidebar.classList.add('ocultar');

        setTimeout(() => {
            sidebar.classList.remove('mostrar');
            sidebar.classList.remove('ocultar');
        }, 1000);
    });
}

//Elimina la clase de  mostrar apartir del tamaño de tablet

window.addEventListener('resize', function() {
    const anchoPantalla = document.body.clientWidth; //Para saber el ancho de la pantalla, para responsiti
    if (anchoPantalla >= 768) {
        sidebar.classList.remove('mostrar');
    }
});