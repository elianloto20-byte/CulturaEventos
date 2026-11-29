<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../usuario/login.php");
    exit;
}

if ($_SESSION["rol"] !== "organizador") {
    header("Location: ../index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel del organizador</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>

<header>
    <h1>Cultura<span>Eventos</span></h1>

    <nav>
        <a href="../index.php">Inicio</a>
        <a href="../eventos.php">Eventos</a>
        <a href="../usuario/logout.php">Cerrar sesión</a>
    </nav>
</header>

<section class="principal">

    <h2>Panel del organizador</h2>

    <p>Bienvenido, <?php echo htmlspecialchars($_SESSION["nombre"]); ?>.</p>

    <a href="crear_evento.php" class="boton">
        Publicar un evento
    </a>
<br><br>

<a href="asistentes.php" class="boton">
    Ver asistentes
</a>
<br><br>

<a href="informe.php" class="boton">
    Ver informes
</a>
<br><br>

<a href="mis_eventos.php" class="boton">
    Gestionar mis eventos
</a>
</section>

<footer>
    CulturaEventos © 2026 - Todos los derechos reservados
</footer>

</body>
</html>