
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

    mostrarSinResultados(contarLibrosVisibles(libros), termino.trim());
}

// Cuenta cuántas tarjetas siguen visibles después de buscar y filtrar.
function contarLibrosVisibles(libros) {
    let visibles = 0;

    libros.forEach(function(libro) {
        if (getComputedStyle(libro).display !== "none") {
            visibles++;
        }
    });

    return visibles;
}

// Muestra un aviso cuando no queda ningún libro en pantalla.
function mostrarSinResultados(cantidad, termino) {
    const aviso = document.getElementById("sin-resultados");

    if (!aviso) {
        return;
    }

    if (cantidad === 0) {
        if (termino !== "") {
            aviso.textContent = "No se encontraron libros para \"" + termino + "\".";
        } else {
            aviso.textContent = "No hay libros en las categorías marcadas.";
        }
        aviso.hidden = false;
    } else {
        aviso.textContent = "";
        aviso.hidden = true;
    }
}

// Detecta cuando el usuario escribe en el buscador.
const buscador = document.getElementById("buscar-libro");

if (buscador) {
    buscador.addEventListener("input", function() {
        filtrarLibros(buscador.value);
    });
}

// Los filtros de categoría también cambian cuántos libros se ven.
const filtrosCatalogo = document.getElementById("filtros-catalogo");

if (filtrosCatalogo && buscador) {
    filtrosCatalogo.addEventListener("change", function() {
        filtrarLibros(buscador.value);
    });

    // "Limpiar filtros" desmarca las casillas después del evento reset.
    filtrosCatalogo.addEventListener("reset", function() {
        setTimeout(function() {
            filtrarLibros(buscador.value);
        }, 0);
    });
}



// Para la validación del formulario de compartir libro

// Escribe el mensaje de error debajo del campo y lo marca como inválido.
function mostrarError(campo, mensaje) {
    const contenedor = document.getElementById("error-" + campo.id);
    contenedor.textContent = mensaje;
    campo.classList.add("campo-invalido");
}

// Borra el mensaje de error del campo.
function limpiarError(campo) {
    const contenedor = document.getElementById("error-" + campo.id);
    contenedor.textContent = "";
    campo.classList.remove("campo-invalido");
}

// Revisa que el correo tenga la forma usuario@dominio.ext
function esCorreoValido(correo) {
    const patron = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return patron.test(correo);
}

// Revisa un campo obligatorio: si está vacío muestra el mensaje y devuelve false.
function validarObligatorio(campo, mensaje) {
    if (normalizarTexto(campo.value) === "") {
        mostrarError(campo, mensaje);
        return false;
    }
    limpiarError(campo);
    return true;
}

// Revisa todos los campos del formulario y devuelve true si todo está bien.
function validarFormulario(formulario) {
    const titulo = formulario.querySelector("#titulo");
    const autor = formulario.querySelector("#autor");
    const categoria = formulario.querySelector("#categoria");
    const correo = formulario.querySelector("#correo");
    const descripcion = formulario.querySelector("#descripcion");
    const archivo = formulario.querySelector("#archivo");

    let esValido = true;

    if (!validarObligatorio(titulo, "Escribe el título del libro.")) {
        esValido = false;
    }
    if (!validarObligatorio(autor, "Escribe el nombre del autor.")) {
        esValido = false;
    }
    if (!validarObligatorio(categoria, "Selecciona una categoría.")) {
        esValido = false;
    }

    if (!validarObligatorio(correo, "Escribe tu correo electrónico.")) {
        esValido = false;
    } else if (!esCorreoValido(correo.value.trim())) {
        mostrarError(correo, "El correo no es válido. Ejemplo: nombre@correo.com");
        esValido = false;
    }

    if (!validarObligatorio(descripcion, "Escribe una breve descripción del libro.")) {
        esValido = false;
    }

    if (archivo.files.length === 0) {
        mostrarError(archivo, "Selecciona el archivo PDF del libro.");
        esValido = false;
    } else {
        limpiarError(archivo);
    }

    return esValido;
}

// Detecta cuando el usuario envía o limpia el formulario.
const formulario = document.getElementById("formulario-compartir");

if (formulario) {
    formulario.addEventListener("submit", function(evento) {
        if (!validarFormulario(formulario)) {
            evento.preventDefault();
            formulario.querySelector(".campo-invalido").focus();
        }
    });

    formulario.addEventListener("reset", function() {
        formulario.querySelectorAll(".control-formulario").forEach(function(campo) {
            if (document.getElementById("error-" + campo.id)) {
                limpiarError(campo);
            }
        });
    });
}
