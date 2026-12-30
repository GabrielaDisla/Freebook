<?php
require_once "conexion.php";

$consulta = "SELECT * FROM libros ORDER BY fecha_publicacion DESC";
$resultado = $conexion->query($consulta);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FreeBook</title>
    <link rel="stylesheet" href="css/styles.css">
</head>

<body class="contenedor">

    <!-- Nombre y presentación del proyecto. -->
    <header class="header">
        <h1>FreeBook</h1>
        <p>Comparte. Descubre. Lee.</p>
    </header>

    <!-- El mismo menú conecta las dos páginas. -->
    <nav class="menu" aria-label="Menú principal">
        <a href="index.html" aria-current="page">Inicio</a>
        <a href="index.html#libros">Libros</a>
        <a href="subir-libro.html">Compartir libro</a>
    </nav>

    <main class="contenido-principal">
        <section class="bienvenida">
            <h2>Bienvenido a FreeBook</h2>
            <p>Una pequeña biblioteca para descubrir y compartir lecturas.</p>
            <ul>
                <li>Comparte tus libros en PDF.</li>
                <li>Explora lecturas por categoría.</li>
                <li>Descarga libros de forma gratuita.</li>
            </ul>
        </section>

        <!-- Las categorías quedan a la izquierda del catálogo. -->
        <div id="catalogo">
            <aside id="categorias" aria-label="Filtro de categorías">
                <form id="filtros-catalogo">
                    <fieldset class="grupo-categorias" aria-describedby="ayuda-filtros">
                        <legend>Categorías</legend>
                        <p class="texto-ayuda" id="ayuda-filtros">Marca una o varias. Sin marcar, se muestran todos los
                            libros.</p>
                        <div class="opciones-categoria">
                            <label class="opcion-categoria" for="categoria-novela">
                                <input class="filtro-categoria" type="checkbox" id="categoria-novela" name="categoria"
                                    value="novela" aria-controls="lista-libros">
                                <span>Novela</span>
                            </label>
                            <label class="opcion-categoria" for="categoria-fantasia">
                                <input class="filtro-categoria" type="checkbox" id="categoria-fantasia" name="categoria"
                                    value="fantasia" aria-controls="lista-libros">
                                <span>Fantasía</span>
                            </label>
                            <label class="opcion-categoria" for="categoria-ciencia">
                                <input class="filtro-categoria" type="checkbox" id="categoria-ciencia" name="categoria"
                                    value="ciencia" aria-controls="lista-libros">
                                <span>Ciencia</span>
                            </label>
                            <label class="opcion-categoria" for="categoria-historia">
                                <input class="filtro-categoria" type="checkbox" id="categoria-historia" name="categoria"
                                    value="historia" aria-controls="lista-libros">
                                <span>Historia</span>
                            </label>
                        </div>
                    </fieldset>
                    <button class="boton boton-secundario" type="reset">Limpiar filtros</button>
                </form>
            </aside>

            <!-- Las tarjetas comparten el mismo estilo. -->
            <section id="libros" aria-labelledby="titulo-libros">
                <div class="cabecera-seccion">
                    <div>
                        <h2 id="titulo-libros">Libros</h2>
                        <p>Lecturas de ejemplo para nuestra biblioteca.</p>
                    </div>
                    <a class="boton" href="subir-libro.html">Compartir un libro</a>
                </div>
                    <div class="buscador-libros">
                        <label for="buscar-libro">Buscar libros:</label>
                        <input type="search" id="buscar-libro"
                            placeholder="Escribe el título o autor...">
                </div>

                <div class="lista-libros" id="lista-libros">

                    <article class="tarjeta-libro" data-categoria="novela">
                        <img class="portada-libro" src="img/libros/novela.png" alt="Portada de ejemplo para novela">
                        <span class="etiqueta-categoria">Novela</span>
                        <h3>Cien años de soledad</h3>
                        <p>Autor: Gabriel García Márquez</p>
                        <p>La historia de siete generaciones de la familia Buendía en el pueblo ficticio de Macondo.</p>
                        <details class="detalle-libro">
                        <summary>Ver descripción</summary>
                            <p>
                                Considerada una obra maestra de la literatura hispanoamericana y universal, esta novela narra el origen, 
                                la evolución y la ruina de Macondo a través de la estirpe de los Buendía. Entre sucesos extraordinarios 
                                y tragedias familiares, explora temas como la soledad, el destino y la memoria.
                            </p>
                        </details>
                    </article>

                    <article class="tarjeta-libro" data-categoria="fantasia">
                        <img class="portada-libro" src="img/libros/fantasia.png" alt="Portada de ejemplo para fantasía">
                        <span class="etiqueta-categoria">Fantasía</span>
                        <h3>El nombre del viento</h3>
                        <p>Autor: Patrick Rothfuss</p>
                        <p>La leyenda de Kvothe, un músico, mendigo y mago extraordinario que relata su propia historia.</p>
                        <details class="detalle-libro">
                            <summary>Ver descripción</summary>
                            <p>
                                En una posada en tierra de nadie, un hombre se dispone a relatar por primera vez la auténtica 
                                historia de su vida. Desde su infancia en una troupe de artistas itinerantes hasta sus años en la Universidad 
                                aprendiendo los secretos de la magia y buscando a los misteriosos Chandrian.
                            </p>
                        </details>
                    </article>

                    <article class="tarjeta-libro" data-categoria="ciencia">
                        <img class="portada-libro" src="img/libros/ciencia.png" alt="Portada de ejemplo para ciencia">
                        <span class="etiqueta-categoria">Ciencia</span>
                        <h3>Breve historia del tiempo</h3>
                        <p>Autor: Stephen Hawking</p>
                        <p>Una exploración accesible sobre el origen del universo, los agujeros negros y la naturaleza del tiempo.</p>
                        <details class="detalle-libro">
                            <summary>Ver descripción</summary>
                            <p>
                                El célebre físico teórico explica de manera clara y sin fórmulas complejas los grandes misterios del cosmos: 
                                desde el Big Bang y la expansión del universo hasta la mecánica cuántica, la teoría de la relatividad y la búsqueda 
                                de una teoría unificada que explique todo lo que nos rodea.
                            </p>
                        </details>
                    </article>

                    <article class="tarjeta-libro" data-categoria="historia">
                        <img class="portada-libro" src="img/libros/historia.png" alt="Portada de ejemplo para historia">
                        <span class="etiqueta-categoria">Historia</span>
                        <h3>Sapiens: De animales a dioses</h3>
                        <p>Autor: Yuval Noah Harari</p>
                        <p>Un recorrido fascinante por la evolución de la humanidad, desde la Edad de Piedra hasta el siglo XXI.</p>
                        <details class="detalle-libro">
                            <summary>Ver descripción</summary>
                            <p>
                                Este libro analiza cómo el Homo sapiens logró dominar el planeta gracias a su capacidad de 
                                cooperar en grandes grupos y crear ficciones compartidas como el dinero, las religiones, 
                                los imperios y los derechos humanos, transformando por completo el curso de la historia.
                            </p>
                        </details>
                    </article>
                </div>

                <p class="sin-resultados" id="sin-resultados" role="status" hidden></p>
            </section>
        </div>
    </main>

    <footer class="pie-pagina">
        <p>FreeBook · Proyecto educativo</p>
    </footer>
    <script src="js/script.js"></script>
</body>

</html>
