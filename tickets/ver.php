<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../usuario/login.php");
    exit;
}

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    die("Ticket no válido.");
}

$id_ticket = (int) $_GET["id"];

$sql = "SELECT t.codigo, t.fecha_emision,
               e.titulo, e.fecha, e.hora, e.ubicacion,
               u.nombre, u.apellido
        FROM tickets t
        INNER JOIN inscripciones i ON t.id_inscripcion = i.id_inscripcion
        INNER JOIN eventos e ON i.id_evento = e.id_evento
        INNER JOIN usuarios u ON i.id_usuario = u.id_usuario
        WHERE t.id_ticket = ? AND i.id_usuario = ?";

$stmt = $conexion->prepare($sql);
$stmt->execute([$id_ticket, $_SESSION["id_usuario"]]);

$ticket = $stmt->fetch();

if (!$ticket) {
    die("No se encontró el ticket.");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi ticket - CulturaEventos</title>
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

    <h2>Comprobante de inscripción</h2>

    <div>
        <h3><?php echo htmlspecialchars($ticket["titulo"]); ?></h3>

        <p>Asistente:
            <?php echo htmlspecialchars($ticket["nombre"] . " " . $ticket["apellido"]); ?>
        </p>

        <p>Fecha: <?php echo htmlspecialchars($ticket["fecha"]); ?></p>
        <p>Hora: <?php echo htmlspecialchars($ticket["hora"]); ?></p>
        <p>Ubicación: <?php echo htmlspecialchars($ticket["ubicacion"]); ?></p>

        <h3>Código de ticket</h3>
        <p><?php echo htmlspecialchars($ticket["codigo"]); ?></p>
    </div>

    <button class="boton" onclick="window.print()">Imprimir comprobante</button>

</section>

<footer>
    CulturaEventos © 2026 - Todos los derechos reservados
</footer>

</body>
</html>