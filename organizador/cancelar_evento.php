<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../usuario/login.php");
    exit;
}

if ($_SESSION["rol"] !== "organizador") {
    header("Location: ../index.php");
    exit;
}

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    die("Evento no válido.");
}

$id_evento = (int) $_GET["id"];
$id_organizador = $_SESSION["id_usuario"];

try {

    $conexion->beginTransaction();

    $sql = "SELECT * FROM eventos
            WHERE id_evento = ?
            AND id_organizador = ?
            FOR UPDATE";

    $stmt = $conexion->prepare($sql);
    $stmt->execute([$id_evento, $id_organizador]);

    $evento = $stmt->fetch();

    if (!$evento) {
        throw new Exception("No se encontró el evento.");
    }

    if ($evento["estado"] === "cancelado") {
        throw new Exception("Este evento ya está cancelado.");
    }

    // Buscamos las inscripciones confirmadas
    $sql = "SELECT id_inscripcion, id_usuario
            FROM inscripciones
            WHERE id_evento = ?
            AND estado = 'confirmada'
            FOR UPDATE";

    $stmt = $conexion->prepare($sql);
    $stmt->execute([$id_evento]);

    $asistentes = $stmt->fetchAll();

    // Cancelamos el evento
    $sql = "UPDATE eventos
            SET estado = 'cancelado'
            WHERE id_evento = ?";

    $stmt = $conexion->prepare($sql);
    $stmt->execute([$id_evento]);

    // Cancelamos las inscripciones y eliminamos sus tickets
    $sql_cancelar = "UPDATE inscripciones
                     SET estado = 'cancelada'
                     WHERE id_evento = ?
                     AND estado = 'confirmada'";

    $stmt = $conexion->prepare($sql_cancelar);
    $stmt->execute([$id_evento]);

    $sql_ticket = "DELETE FROM tickets
                   WHERE id_inscripcion = ?";

    $stmt_ticket = $conexion->prepare($sql_ticket);

    // Notificamos a cada asistente y eliminamos su comprobante
    $sql_notificacion = "INSERT INTO notificaciones
                         (id_usuario, mensaje)
                         VALUES (?, ?)";

    $stmt_notificacion = $conexion->prepare($sql_notificacion);

    foreach ($asistentes as $asistente) {

        $stmt_ticket->execute([
            $asistente["id_inscripcion"]
        ]);

        $stmt_notificacion->execute([
            $asistente["id_usuario"],
            "El evento " . $evento["titulo"] .
            " fue cancelado por el organizador."
        ]);
    }

    $conexion->commit();

    header("Location: mis_eventos.php");
    exit;

} catch (Exception $e) {

    if ($conexion->inTransaction()) {
        $conexion->rollBack();
    }

    die("Error: " . $e->getMessage());
}
?>