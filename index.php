<?php
session_start();
require_once "conexion.php";

$usuarioActual = $_SESSION['nombre'] ?? $_SESSION['usuario'] ?? null;
$usuarioID = $_SESSION['usuario_ID'] ?? null;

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
        <a href="index.php" aria-current="page">Inicio</a>
        <a href="index.php#libros">Libros</a>
        <a href="subir-libro.html">Compartir libro</a>
        <?php if ($usuarioActual): ?>
            <span class="usuario-sesion">Hola, <?php echo htmlspecialchars($usuarioActual, ENT_QUOTES, 'UTF-8'); ?></span>
            <a href="logout.php">Cerrar sesión</a>
        <?php else: ?>
            <a href="login.php">Iniciar sesión</a>
            <a href="registro.php">Registrarse</a>
        <?php endif; ?>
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
                            <label class="opcion-categoria" for="categoria-ciencia" name="categoria">
                                <input class="filtro-categoria" type="checkbox" id="categoria-ciencia"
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
                        <p>Lecturas disponibles en nuestra biblioteca.</p>
                    </div>
                    <a class="boton" href="subir-libro.html">Compartir un libro</a>
                </div>

                <div class="buscador-libros">
                    <label for="buscar-libro">Buscar libros:</label>
                    <input type="search" id="buscar-libro"
                        placeholder="Escribe el título o autor...">
                </div>

                <div class="lista-libros" id="lista-libros">

                    <?php if ($resultado && $resultado->num_rows > 0): ?>
                        <?php while ($libro = $resultado->fetch_assoc()): ?>

                            <article class="tarjeta-libro" data-categoria="<?php echo htmlspecialchars(strtolower($libro['Categoria']), ENT_QUOTES, 'UTF-8'); ?>">

                                <span class="etiqueta-categoria">
                                    <?php echo htmlspecialchars($libro['Categoria'], ENT_QUOTES, 'UTF-8'); ?>
                                </span>

                                <h3><?php echo htmlspecialchars($libro['Titulo'], ENT_QUOTES, 'UTF-8'); ?></h3>

                                <p>Autor: <?php echo htmlspecialchars($libro['Autor'], ENT_QUOTES, 'UTF-8'); ?></p>

                                <?php if (!empty($libro['Archivo'])): ?>
                                    <a class="boton" href="<?php echo htmlspecialchars($libro['Archivo'], ENT_QUOTES, 'UTF-8'); ?>" download>
                                        Descargar PDF
                                    </a>
                                <?php endif; ?>

                                <?php if ($usuarioID && (int) $libro['usuario_ID'] === (int) $usuarioID): ?>
                                    <div class="acciones-tarjeta">
                                        <a class="boton boton-secundario" href="editar-libro.php?id=<?php echo (int) $libro['ID']; ?>">Editar</a>
                                        <form action="eliminar-libro.php" method="post" onsubmit="return confirm('¿Seguro que quieres eliminar este libro?');">
                                            <input type="hidden" name="id" value="<?php echo (int) $libro['ID']; ?>">
                                            <button class="boton boton-peligro" type="submit">Eliminar</button>
                                        </form>
                                    </div>
                                <?php endif; ?>

                                <details class="detalle-libro">
                                    <summary>Ver descripción</summary>
                                    <p><?php echo htmlspecialchars($libro['Descripcion'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                                </details>

                            </article>

                        <?php endwhile; ?>
                    <?php else: ?>
                        <p>No hay libros publicados todavía.</p>
                    <?php endif; ?>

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