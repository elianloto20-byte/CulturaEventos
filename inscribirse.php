
<?php
session_start();
require_once "config/db.php";

if (!isset($_SESSION["id_usuario"])) {
    header("Location: usuario/login.php");
    exit;
}

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    die("Evento no válido.");
}

$id_evento = (int) $_GET["id"];
$id_usuario = $_SESSION["id_usuario"];

try {

    $conexion->beginTransaction();

    // Bloqueamos el evento para controlar los cupos
    $sql = "SELECT * FROM eventos WHERE id_evento = ? FOR UPDATE";
    $stmt = $conexion->prepare($sql);
    $stmt->execute([$id_evento]);

    $evento = $stmt->fetch();

    if (!$evento) {
        throw new Exception("El evento no existe.");
    }
if ($evento["estado"] !== "publicado") {
    throw new Exception("Este evento está cancelado y no admite inscripciones.");
}

    // Buscamos una inscripción anterior
    $sql = "SELECT id_inscripcion, estado
            FROM inscripciones
            WHERE id_usuario = ? AND id_evento = ?
            FOR UPDATE";

    $stmt = $conexion->prepare($sql);
    $stmt->execute([$id_usuario, $id_evento]);

    $inscripcion = $stmt->fetch();

    if ($inscripcion && $inscripcion["estado"] === "confirmada") {
        throw new Exception("Ya estás inscripto en este evento.");
    }

    if ($evento["cupos_disponibles"] <= 0) {
        throw new Exception("No quedan cupos disponibles.");
    }

    if ($inscripcion) {

        // Reactivamos la inscripción cancelada
        $id_inscripcion = $inscripcion["id_inscripcion"];

        $sql = "UPDATE inscripciones
                SET estado = 'confirmada',
                    fecha_inscripcion = NOW()
                WHERE id_inscripcion = ?";

        $stmt = $conexion->prepare($sql);
        $stmt->execute([$id_inscripcion]);

        // Reiniciamos la asistencia anterior, si existía
        $sql = "DELETE FROM asistencias WHERE id_inscripcion = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([$id_inscripcion]);

    } else {

        // Creamos una inscripción nueva
        $sql = "INSERT INTO inscripciones
                (id_usuario, id_evento, estado)
                VALUES (?, ?, 'confirmada')";

        $stmt = $conexion->prepare($sql);
        $stmt->execute([$id_usuario, $id_evento]);

        $id_inscripcion = $conexion->lastInsertId();
    }

    // Descontamos exactamente un cupo
    $sql = "UPDATE eventos
            SET cupos_disponibles = cupos_disponibles - 1
            WHERE id_evento = ? AND cupos_disponibles > 0";

    $stmt = $conexion->prepare($sql);
    $stmt->execute([$id_evento]);

    if ($stmt->rowCount() !== 1) {
        throw new Exception("No se pudo reservar el cupo.");
    }

    // Creamos un comprobante nuevo
    $codigo = "CE-" . strtoupper(bin2hex(random_bytes(5)));

    $sql = "INSERT INTO tickets
            (id_inscripcion, codigo)
            VALUES (?, ?)";

    $stmt = $conexion->prepare($sql);
    $stmt->execute([$id_inscripcion, $codigo]);

    $id_ticket = $conexion->lastInsertId();
// Notificar al organizador del evento
$sql = "INSERT INTO notificaciones (id_usuario, mensaje)
        VALUES (?, ?)";

$stmt = $conexion->prepare($sql);

$stmt->execute([
    $evento["id_organizador"],
    "Una persona se inscribió a tu evento: " . $evento["titulo"]
]);
// Crear notificación para el usuario
$sql = "INSERT INTO notificaciones (id_usuario, mensaje)
        VALUES (?, ?)";

$stmt = $conexion->prepare($sql);

$stmt->execute([
    $id_usuario,
    "¡Tu inscripción al evento " . $evento["titulo"] . " fue confirmada correctamente!"
]);

    $conexion->commit();

    $mensaje = "¡Inscripción realizada correctamente!";
    $exito = true;

} catch (Exception $e) {

    if ($conexion->inTransaction()) {
        $conexion->rollBack();
    }

    $mensaje = $e->getMessage();
    $exito = false;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Inscripción - CulturaEventos</title>

    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>

<header>

    <h1>Cultura<span>Eventos</span></h1>

    <nav>
        <a href="index.php">Inicio</a>
        <a href="eventos.php">Eventos</a>
        <a href="usuario/logout.php">Cerrar sesión</a>
    </nav>

</header>

<section class="principal">

    <h2><?php echo htmlspecialchars($mensaje); ?></h2>

    <?php if ($exito): ?>

        <p>Tu lugar fue reservado correctamente.</p>

        <p>
            Código de ticket:
            <strong><?php echo htmlspecialchars($codigo); ?></strong>
        </p>

        <a href="tickets/ver.php?id=<?php echo $id_ticket; ?>" class="boton">
            Ver mi comprobante
        </a>

        <a href="eventos.php" class="boton">
            Volver a eventos
        </a>

    <?php else: ?>

        <a href="eventos.php" class="boton">
            Volver a eventos
        </a>

    <?php endif; ?>

</section>

<footer>
    CulturaEventos © 2026 - Todos los derechos reservados
</footer>

</body>
</html>
