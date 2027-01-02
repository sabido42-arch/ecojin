// cookies.js: oculta el aviso de cookies cuando la clienta lo acepta
const aviso = document.getElementById('aviso-cookies');
const boton = document.getElementById('aceptar-cookies');

// Si ya lo aceptó otro día, el navegador lo recuerda: ocultamos el aviso
if (localStorage.getItem('cookies_aceptadas') === 'si') {
    aviso.style.display = 'none';
}

// Al pulsar "Entendido": lo guardamos en el navegador y ocultamos el aviso
boton.addEventListener('click', function () {
    localStorage.setItem('cookies_aceptadas', 'si');
    aviso.style.display = 'none';
});