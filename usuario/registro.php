<?php
require_once "../config/db.php";

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre = trim($_POST["nombre"]);
    $apellido = trim($_POST["apellido"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if ($nombre === "" || $apellido === "" || $email === "" || $password === "") {
        $mensaje = "Completá todos los campos.";
    } else {

        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        try {
            $sql = "INSERT INTO usuarios 
                    (nombre, apellido, email, password, rol)
                    VALUES (?, ?, ?, ?, 'asistente')";

            $stmt = $conexion->prepare($sql);

            $stmt->execute([
                $nombre,
                $apellido,
                $email,
                $password_hash
            ]);

            $mensaje = "Registro exitoso. Ya podés iniciar sesión.";

        } catch (PDOException $e) {

            if ($e->getCode() == 23000) {
                $mensaje = "Ese correo ya está registrado.";
            } else {
                $mensaje = "Ocurrió un error al registrarte.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrarse - CulturaEventos</title>

    <link rel="stylesheet" href="../css/estilos.css">
</head>

<body>

<header>
    <h1>Cultura<span>Eventos</span></h1>

    <nav>
        <a href="../index.php">Inicio</a>
        <a href="#">Explorar eventos</a>
        <a href="#">Iniciar sesión</a>
    </nav>
</header>

<section class="principal">

    <h2>Crear una cuenta</h2>

    <p>Registrate para poder reservar tu lugar en los eventos.</p>

    <?php if ($mensaje !== ""): ?>
        <p><?php echo htmlspecialchars($mensaje); ?></p>
    <?php endif; ?>

    <form method="POST">

        <input type="text" name="nombre" placeholder="Nombre" required>

        <input type="text" name="apellido" placeholder="Apellido" required>

        <input type="email" name="email" placeholder="Correo electrónico" required>

        <input type="password" name="password" placeholder="Contraseña" required>

        <button type="submit" class="boton">
            Registrarme
        </button>

    </form>

</section>

<footer>
    CulturaEventos © 2026 - Todos los derechos reservados
</footer>

</body>
</html>