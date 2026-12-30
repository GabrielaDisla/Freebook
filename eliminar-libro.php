<?php
session_start();
require_once "conexion.php";

if (!isset($_SESSION["usuario_ID"])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit();
}

$id = (int) ($_POST["id"] ?? 0);
$usuario_ID = $_SESSION["usuario_ID"];

$consulta = "SELECT Archivo FROM libros WHERE ID = ? AND usuario_ID = ?";
$stmt = $conexion->prepare($consulta);
$stmt->bind_param("ii", $id, $usuario_ID);
$stmt->execute();
$libro = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($libro) {
    $consulta = "DELETE FROM libros WHERE ID = ? AND usuario_ID = ?";
    $stmt = $conexion->prepare($consulta);
    $stmt->bind_param("ii", $id, $usuario_ID);

    if ($stmt->execute() && !empty($libro["Archivo"]) && is_file($libro["Archivo"])) {
        unlink($libro["Archivo"]);
    }

    $stmt->close();
}

$conexion->close();

header("Location: index.php#libros");
exit();
?>
