```php
<?php
require_once "conexion.php";

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = trim($_POST["nombre"]);
    $usuario = trim($_POST["usuario"]);
    $correo = trim($_POST["correo"]);
    $password = $_POST["password"];

    if (empty($nombre) || empty($usuario) || empty($correo) || empty($password)) {
        $mensaje = "Completa todos los campos.";
    } else {

        $consulta = "SELECT ID FROM usuarios WHERE Usuario = ? OR Correo = ?";
        $stmt = $conexion->prepare($consulta);
        $stmt->bind_param("ss", $usuario, $correo);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows > 0) {
            $mensaje = "El usuario o correo ya está registrado.";
        } else {

            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $consulta = "INSERT INTO usuarios (nombre, Usuario, Correo, Password) VALUES (?, ?, ?, ?)";
            $stmt = $conexion->prepare($consulta);
            $stmt->bind_param("ssss", $nombre, $usuario, $correo, $password_hash);

            if ($stmt->execute()) {
                $mensaje = "¡Registro exitoso! Ya puedes iniciar sesión.";
            } else {
                $mensaje = "Error al registrar el usuario.";
            }
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - FreeBook</title>
    <link rel="stylesheet" href="css/styles.css">
</head>

<body class="contenedor">

    <header class="header">
        <h1>FreeBook</h1>
        <p>Comparte. Descubre. Lee.</p>
    </header>

    <main class="contenido-principal">

        <section id="formulario-registro">
            <h2>Crear una cuenta</h2>

            <?php if (!empty($mensaje)): ?>
                <p><?php echo htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8'); ?></p>
            <?php endif; ?>

            <form action="registro.php" method="post">

                <div class="campo-formulario">
                    <label for="nombre">Nombre completo</label>
                    <input class="control-formulario" type="text" id="nombre" name="nombre" required>
                </div>

                <div class="campo-formulario">
                    <label for="usuario">Nombre de usuario</label>
                    <input class="control-formulario" type="text" id="usuario" name="usuario" required>
                </div>

                <div class="campo-formulario">
                    <label for="correo">Correo electrónico</label>
                    <input class="control-formulario" type="email" id="correo" name="correo" required>
                </div>

                <div class="campo-formulario">
                    <label for="password">Contraseña</label>
                    <input class="control-formulario" type="password" id="password" name="password" required>
                </div>

                <div class="acciones-formulario">
                    <button class="boton" type="submit">Registrarme</button>
                    <a href="login.php">Ya tengo una cuenta</a>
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
