
// Para el buscdor de libros

// Esto pasa las letras de mayusculas a minusculas, asi se facilita la búsqueda.
function normalizarTexto(texto) {
    return texto.toLowerCase().trim();
}

// Se buscan las cohincidencias con lo escrito en el buscador
function filtrarLibros(termino) {
    const libros = document.querySelectorAll(".tarjeta-libro");
    const busqueda = normalizarTexto(termino);

    libros.forEach(function(libro) {
        const contenido = normalizarTexto(libro.textContent);

        if (contenido.includes(busqueda)) {
            libro.style.display = "";
        } else {
            libro.style.display = "none";
        }
    });
}

// Detecta cuando el usuario escribe en el buscador.
const buscador = document.getElementById("buscar-libro");

if (buscador) {
    buscador.addEventListener("input", function() {
        filtrarLibros(buscador.value);
    });
}

