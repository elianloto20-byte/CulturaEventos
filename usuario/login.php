<?php
session_start();
require_once "../config/db.php";

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if ($email === "" || $password === "") {

        $mensaje = "Completá todos los campos.";

    } else {

        $sql = "SELECT * FROM usuarios WHERE email = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([$email]);

        $usuario = $stmt->fetch();

        if ($usuario && password_verify($password, $usuario["password"])) {

            $_SESSION["id_usuario"] = $usuario["id_usuario"];
            $_SESSION["nombre"] = $usuario["nombre"];
            $_SESSION["rol"] = $usuario["rol"];

            if ($usuario["rol"] === "organizador") {
                header("Location: ../organizador/index.php");
            } else {
                header("Location: ../index.php");
            }

            exit;

        } else {

            $mensaje = "Correo o contraseña incorrectos.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Iniciar sesión - CulturaEventos</title>

    <link rel="stylesheet" href="../css/estilos.css">
</head>

<body>

<header>

    <h1>Cultura<span>Eventos</span></h1>

    <nav>
        <a href="../index.php">Inicio</a>
        <a href="#">Explorar eventos</a>
        <a href="registro.php" class="registro">Registrarse</a>
    </nav>

</header>

<section class="principal">

    <h2>Iniciar sesión</h2>

    <p>Ingresá a tu cuenta de CulturaEventos.</p>

    <?php if ($mensaje !== ""): ?>
        <p><?php echo htmlspecialchars($mensaje); ?></p>
    <?php endif; ?>

    <form method="POST">

        <input
            type="email"
            name="email"
            placeholder="Correo electrónico"
            required
        >

        <input
            type="password"
            name="password"
            placeholder="Contraseña"
            required
        >

        <button type="submit" class="boton">
            Iniciar sesión
        </button>

    </form>

</section>

<footer>
    CulturaEventos © 2026 - Todos los derechos reservados
</footer>

</body>

</html>