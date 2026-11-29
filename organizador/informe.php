
<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION["id_usuario"]) || $_SESSION["rol"] !== "organizador") {
    header("Location: ../usuario/login.php");
    exit;
}

$id_organizador = $_SESSION["id_usuario"];

$sql = "SELECT
            e.id_evento,
            e.titulo,
            e.fecha,
            e.capacidad_maxima,
            COUNT(i.id_inscripcion) AS inscriptos,
            SUM(CASE WHEN a.asistio = 1 THEN 1 ELSE 0 END) AS asistieron
        FROM eventos e
        LEFT JOIN inscripciones i
            ON e.id_evento = i.id_evento
            AND i.estado = 'confirmada'
        LEFT JOIN asistencias a
            ON i.id_inscripcion = a.id_inscripcion
        WHERE e.id_organizador = ?
        GROUP BY e.id_evento
        ORDER BY e.fecha ASC";

$stmt = $conexion->prepare($sql);
$stmt->execute([$id_organizador]);
$eventos = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informes - CulturaEventos</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>

<header>
    <h1>Cultura<span>Eventos</span></h1>

    <nav>
        <a href="index.php">Panel organizador</a>
        <a href="../usuario/logout.php">Cerrar sesión</a>
    </nav>
</header>

<section class="principal">

    <h2>Informes de eventos</h2>

    <?php if (count($eventos) > 0): ?>

        <?php foreach ($eventos as $evento): ?>

            <?php
            $inscriptos = (int) $evento["inscriptos"];
            $asistieron = (int) $evento["asistieron"];
            $faltaron = $inscriptos - $asistieron;
            ?>

            <div>
                <h3><?php echo htmlspecialchars($evento["titulo"]); ?></h3>

                <p>Fecha:
                    <?php echo htmlspecialchars($evento["fecha"]); ?>
                </p>

                <p>Capacidad máxima:
                    <?php echo $evento["capacidad_maxima"]; ?>
                </p>

                <p>Inscriptos:
                    <?php echo $inscriptos; ?>
                </p>

                <p>Asistieron:
                    <?php echo $asistieron; ?>
                </p>

                <p>Sin asistencia registrada:
                    <?php echo $faltaron; ?>
                </p>
            </div>

            <hr>

        <?php endforeach; ?>

    <?php else: ?>

        <p>Todavía no tenés eventos publicados.</p>

    <?php endif; ?>

</section>

<footer>
    CulturaEventos © 2026 - Todos los derechos reservados
</footer>

</body>
</html>
