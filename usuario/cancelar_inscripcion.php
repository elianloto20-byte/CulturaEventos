
<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    die("Inscripción no válida.");
}

$id_inscripcion = (int) $_GET["id"];
$id_usuario = $_SESSION["id_usuario"];

try {
    $conexion->beginTransaction();

    // Buscamos la inscripción
    $sql = "SELECT id_evento, estado
            FROM inscripciones
            WHERE id_inscripcion = ? AND id_usuario = ?
            FOR UPDATE";

    $stmt = $conexion->prepare($sql);
    $stmt->execute([$id_inscripcion, $id_usuario]);
    $inscripcion = $stmt->fetch();

    if (!$inscripcion) {
        throw new Exception("Inscripción no encontrada.");
    }

    if ($inscripcion["estado"] !== "confirmada") {
        throw new Exception("Esta inscripción ya fue cancelada.");
    }

    // Buscamos y bloqueamos el evento
$sql = "SELECT capacidad_maxima, titulo, id_organizador
        FROM eventos
        WHERE id_evento = ?
        FOR UPDATE";

    $stmt = $conexion->prepare($sql);
    $stmt->execute([$inscripcion["id_evento"]]);
    $evento = $stmt->fetch();

    if (!$evento) {
        throw new Exception("El evento no existe.");
    }

    // Cancelamos la inscripción
    $sql = "UPDATE inscripciones
            SET estado = 'cancelada'
            WHERE id_inscripcion = ?";

    $stmt = $conexion->prepare($sql);
    $stmt->execute([$id_inscripcion]);

    // Recuperamos el cupo
    $sql = "UPDATE eventos
            SET cupos_disponibles = LEAST(cupos_disponibles + 1, capacidad_maxima)
            WHERE id_evento = ?";

    $stmt = $conexion->prepare($sql);
    $stmt->execute([$inscripcion["id_evento"]]);

    // Eliminamos el ticket anterior
    $sql = "DELETE FROM tickets
            WHERE id_inscripcion = ?";

    $stmt = $conexion->prepare($sql);
    $stmt->execute([$id_inscripcion]);

    // Creamos la notificación
    $sql = "INSERT INTO notificaciones (id_usuario, mensaje)
            VALUES (?, ?)";

    $stmt = $conexion->prepare($sql);
    $stmt->execute([
        $id_usuario,
        "Cancelaste tu inscripción al evento " . $evento["titulo"] . "."
    ]);
// Notificar al organizador sobre la cancelación
$sql = "INSERT INTO notificaciones (id_usuario, mensaje)
        VALUES (?, ?)";

$stmt = $conexion->prepare($sql);

$stmt->execute([
    $evento["id_organizador"],
    "Una persona canceló su inscripción al evento: " . $evento["titulo"]
]);
    $conexion->commit();

    $mensaje = "Tu inscripción fue cancelada correctamente.";

} catch (Exception $e) {

    if ($conexion->inTransaction()) {
        $conexion->rollBack();
    }

    $mensaje = $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cancelar inscripción</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>

<section class="principal">
    <h2><?php echo htmlspecialchars($mensaje); ?></h2>
    <a href="../eventos.php" class="boton">Volver a eventos</a>
</section>

</body>
</html>
