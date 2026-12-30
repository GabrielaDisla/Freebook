```php
<?php
session_start();
require_once "conexion.php";

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $usuario = trim($_POST["usuario"]);
    $password = $_POST["password"];

    $consulta = "SELECT * FROM usuarios WHERE Usuario = ?";
    $stmt = $conexion->prepare($consulta);
    $stmt->bind_param("s", $usuario);
    $stmt->execute();

    $resultado = $stmt->get_result();

    if ($resultado->num_rows == 1) {

        $datos = $resultado->fetch_assoc();

        if (password_verify($password, $datos["Password"])) {

            $_SESSION["usuario_ID"] = $datos["ID"];
            $_SESSION["nombre"] = $datos["nombre"];
            $_SESSION["usuario"] = $datos["Usuario"];

            header("Location: index.php");
            exit();

        } else {
            $mensaje = "Contraseña incorrecta.";
        }

    } else {
        $mensaje = "El usuario no existe.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión - FreeBook</title>
    <link rel="stylesheet" href="css/styles.css">
</head>

<body class="contenedor">

    <header class="header">
        <h1>FreeBook</h1>
        <p>Comparte. Descubre. Lee.</p>
    </header>

    <main class="contenido-principal">

        <section id="formulario-login">
            <h2>Iniciar sesión</h2>

            <?php if (!empty($mensaje)): ?>
                <p><?php echo htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8'); ?></p>
            <?php endif; ?>

            <form action="login.php" method="post">

                <div class="campo-formulario">
                    <label for="usuario">Nombre de usuario</label>
                    <input class="control-formulario" type="text" id="usuario" name="usuario" required>
                </div>

                <div class="campo-formulario">
                    <label for="password">Contraseña</label>
                    <input class="control-formulario" type="password" id="password" name="password" required>
                </div>

                <div class="acciones-formulario">
                    <button class="boton" type="submit">Entrar</button>
                    <a href="registro.php">Crear una cuenta</a>
                </div>

            </form>
        </section>

    </main>

    <footer class="pie-pagina">
        <p>FreeBook · Proyecto educativo</p>
    </footer>

</body>

</html>
```
