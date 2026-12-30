```php
<?php
session_start();
require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: subir-libro.html");
    exit();
}

if (!isset($_SESSION["usuario_ID"])) {
    header("Location: login.php");
    exit();
}

$titulo = trim($_POST["titulo"]);
$autor = trim($_POST["autor"]);
$categoria = trim($_POST["categoria"]);
$correo = trim($_POST["correo"]);
$descripcion = trim($_POST["descripcion"]);

$usuario_ID = $_SESSION["usuario_ID"];

$archivo = "";

if (isset($_FILES["archivo"]) && $_FILES["archivo"]["error"] == 0) {

    $extension = strtolower(pathinfo($_FILES["archivo"]["name"], PATHINFO_EXTENSION));

    if ($extension != "pdf") {
        die("Solo se permiten archivos PDF.");
    }

    $carpeta = "uploads/";

    if (!is_dir($carpeta)) {
        mkdir($carpeta, 0775, true);
    }

    $nombreArchivo = uniqid("libro_", true) . ".pdf";
    $destino = $carpeta . $nombreArchivo;

    if (move_uploaded_file($_FILES["archivo"]["tmp_name"], $destino)) {
        $archivo = $destino;
    } else {
        die("No se pudo guardar el archivo.");
    }

} else {
    die("Debes seleccionar un archivo PDF.");
}

$consulta = "INSERT INTO libros (Titulo, Autor, Categoria, Correo, Descripcion, Archivo, usuario_ID)
             VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = $conexion->prepare($consulta);
$stmt->bind_param("ssssssi", $titulo, $autor, $categoria, $correo, $descripcion, $archivo, $usuario_ID);

if ($stmt->execute()) {
    header("Location: index.php");
    exit();
} else {
    echo "Error al guardar el libro: " . $stmt->error;
}

$stmt->close();
$conexion->close();
?>
```
