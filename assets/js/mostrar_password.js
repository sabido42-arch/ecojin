// mostrar_password.js: casilla "Mostrar contraseña" del login y del registro
const casilla = document.getElementById('verPassword');

// Si la página no tiene esa casilla, no hacemos nada
if (casilla) {
    // Cada vez que se marca o desmarca la casilla
    casilla.addEventListener('change', function () {
        // Buscamos todos los campos de contraseña del formulario
        const campos = document.querySelectorAll('#password, #password2');

        // Si la casilla está marcada → text (se ve); si no → password (puntitos)
        campos.forEach(function (campo) {
            campo.type = casilla.checked ? 'text' : 'password';
        });
    });
}
