document.addEventListener('DOMContentLoaded', function() {
    eventListeners();
});

function eventListeners() {
    const mobileMenu = document.querySelector('.mobile-menu');

    mobileMenu.addEventListener('click', navegacionResponsive);
}

function navegacionResponsive() {
    const navegacion = document.querySelector('.navegacion');

    console.log('click');
    if ( navegacion.classList.contains('mostrar') ) {
        console.log('tiene la clase mostrar');
        navegacion.classList.remove('mostrar');
    } else {
        console.log('No la tiene mostrar');
        navegacion.classList.add('mostrar');
    }
}