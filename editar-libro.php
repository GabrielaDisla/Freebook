<?php
session_start();
require_once "conexion.php";

if (!isset($_SESSION["usuario_ID"])) {
    header("Location: login.php");
    exit();
}

$usuario_ID = $_SESSION["usuario_ID"];
$id = (int) ($_GET["id"] ?? $_POST["id"] ?? 0);

$consulta = "SELECT * FROM libros WHERE ID = ? AND usuario_ID = ?";
$stmt = $conexion->prepare($consulta);
$stmt->bind_param("ii", $id, $usuario_ID);
$stmt->execute();
$libro = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$libro) {
    header("Location: index.php");
    exit();
}

$mensaje = "";
$categorias = [
    "novela" => "Novela",
    "fantasia" => "Fantasía",
    "ciencia" => "Ciencia",
    "historia" => "Historia"
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $titulo = trim($_POST["titulo"] ?? "");
    $autor = trim($_POST["autor"] ?? "");
    $categoria = trim($_POST["categoria"] ?? "");
    $correo = trim($_POST["correo"] ?? "");
    $descripcion = trim($_POST["descripcion"] ?? "");
    $archivo = $libro["Archivo"];

    if ($titulo == "" || $autor == "" || $correo == "" || $descripcion == "" || !isset($categorias[$categoria])) {
        $mensaje = "Completa todos los campos.";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $mensaje = "El correo no es válido.";
    } elseif (isset($_FILES["archivo"]) && $_FILES["archivo"]["error"] == 0) {

        $extension = strtolower(pathinfo($_FILES["archivo"]["name"], PATHINFO_EXTENSION));

        if ($extension != "pdf") {
            $mensaje = "Solo se permiten archivos PDF.";
        } else {
            $carpeta = "uploads/";

            if (!is_dir($carpeta)) {
                mkdir($carpeta, 0775, true);
            }

            $destino = $carpeta . uniqid("libro_", true) . ".pdf";

            if (move_uploaded_file($_FILES["archivo"]["tmp_name"], $destino)) {
                if (!empty($libro["Archivo"]) && is_file($libro["Archivo"])) {
                    unlink($libro["Archivo"]);
                }
                $archivo = $destino;
            } else {
                $mensaje = "No se pudo guardar el archivo.";
            }
        }
    }

    if ($mensaje == "") {
        $consulta = "UPDATE libros SET Titulo = ?, Autor = ?, Categoria = ?, Correo = ?, Descripcion = ?, Archivo = ?
                     WHERE ID = ? AND usuario_ID = ?";
        $stmt = $conexion->prepare($consulta);
        $stmt->bind_param("ssssssii", $titulo, $autor, $categoria, $correo, $descripcion, $archivo, $id, $usuario_ID);

        if ($stmt->execute()) {
            $stmt->close();
            header("Location: index.php#libros");
            exit();
        }

        $mensaje = "Error al actualizar el libro.";
        $stmt->close();
    }

    $libro["Titulo"] = $titulo;
    $libro["Autor"] = $autor;
    $libro["Categoria"] = $categoria;
    $libro["Correo"] = $correo;
    $libro["Descripcion"] = $descripcion;
}

function valor($texto)
{
    return htmlspecialchars($texto ?? "", ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar libro - FreeBook</title>
    <link rel="stylesheet" href="css/styles.css">
</head>

<body class="contenedor">

    <header class="header">
        <h1>FreeBook</h1>
        <p>Comparte. Descubre. Lee.</p>
    </header>

    <nav class="menu" aria-label="Menú principal">
        <a href="index.php">Inicio</a>
        <a href="index.php#libros">Libros</a>
        <a href="subir-libro.html">Compartir libro</a>
        <a href="logout.php">Cerrar sesión</a>
    </nav>

    <main class="contenido-principal">

        <section id="formulario-libro">
            <h2>Editar libro</h2>

            <?php if (!empty($mensaje)): ?>
                <p class="mensaje-error"><?php echo valor($mensaje); ?></p>
            <?php endif; ?>

            <form id="formulario-editar" action="editar-libro.php?id=<?php echo $id; ?>" method="post" enctype="multipart/form-data">

                <input type="hidden" name="id" value="<?php echo $id; ?>">

                <div class="fila-formulario">
                    <div class="campo-formulario">
                        <label for="titulo">Título del libro</label>
                        <input class="control-formulario" type="text" id="titulo" name="titulo"
                            value="<?php echo valor($libro["Titulo"]); ?>" required>
                    </div>

                    <div class="campo-formulario">
                        <label for="autor">Autor</label>
                        <input class="control-formulario" type="text" id="autor" name="autor"
                            value="<?php echo valor($libro["Autor"]); ?>" required>
                    </div>
                </div>

                <div class="campo-formulario">
                    <label for="categoria">Categoría</label>
                    <select class="control-formulario" id="categoria" name="categoria" required>
                        <?php foreach ($categorias as $clave => $nombre): ?>
                            <option value="<?php echo $clave; ?>" <?php echo strtolower($libro["Categoria"]) == $clave ? "selected" : ""; ?>>
                                <?php echo $nombre; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="campo-formulario">
                    <label for="correo">Correo electrónico</label>
                    <input class="control-formulario" type="email" id="correo" name="correo"
                        value="<?php echo valor($libro["Correo"]); ?>" required>
                </div>

                <div class="campo-formulario">
                    <label for="descripcion">Descripción</label>
                    <textarea class="control-formulario" id="descripcion" name="descripcion" required><?php echo valor($libro["Descripcion"]); ?></textarea>
                </div>

                <div class="campo-formulario">
                    <label for="archivo">Reemplazar archivo PDF (opcional)</label>
                    <input class="control-formulario" type="file" id="archivo" name="archivo"
                        accept=".pdf,application/pdf">
                </div>

                <div class="acciones-formulario">
                    <button class="boton" type="submit">Guardar cambios</button>
                    <a href="index.php#libros">Cancelar</a>
                </div>

            </form>
        </section>

    </main>

    <footer class="pie-pagina">
        <p>FreeBook · Proyecto educativo</p>
    </footer>

</body>

</html>
