<?php
session_start();
require_once "config/db.php";

$sql = "SELECT 
            e.*,
            COUNT(i.id_inscripcion) AS total_inscriptos
        FROM eventos e
        LEFT JOIN inscripciones i
            ON e.id_evento = i.id_evento
            AND i.estado = 'confirmada'
        WHERE e.estado = 'publicado'
        GROUP BY e.id_evento
        ORDER BY e.fecha ASC";
$stmt = $conexion->query($sql);

$eventos = $stmt->fetchAll();

// Contar notificaciones sin leer
$notificaciones_pendientes = 0;

if (isset($_SESSION["id_usuario"])) {

    $sql_notificaciones = "SELECT COUNT(*) FROM notificaciones
                           WHERE id_usuario = ? AND leida = 0";

    $stmt_notificaciones = $conexion->prepare($sql_notificaciones);
    $stmt_notificaciones->execute([$_SESSION["id_usuario"]]);

    $notificaciones_pendientes = $stmt_notificaciones->fetchColumn();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eventos - CulturaEventos</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<header>
    <h1>Cultura<span>Eventos</span></h1>

<nav>
    <a href="index.php">Inicio</a>
    <a href="eventos.php">Eventos</a>

<?php if (isset($_SESSION["id_usuario"])): ?>

    <span>Hola, <?php echo htmlspecialchars($_SESSION["nombre"]); ?></span>
<a href="usuario/notificaciones.php">
    Mis notificaciones
    <?php if ($notificaciones_pendientes > 0): ?>
        (<?php echo $notificaciones_pendientes; ?>)
    <?php endif; ?>
</a>

    <?php if ($_SESSION["rol"] === "organizador"): ?>
        <a href="organizador/index.php">Panel organizador</a>
    <?php endif; ?>

    <a href="usuario/logout.php">Cerrar sesión</a>
    <?php else: ?>
        <a href="usuario/login.php">Iniciar sesión</a>
        <a href="usuario/registro.php">Registrarse</a>
    <?php endif; ?>
</nav>
</header>

<section class="principal">

    <h2>Eventos disponibles</h2>

    <?php if (count($eventos) > 0): ?>

        <?php foreach ($eventos as $evento): ?>

            <div>
                <h3><?php echo htmlspecialchars($evento["titulo"]); ?></h3>

                <p><?php echo htmlspecialchars($evento["descripcion"]); ?></p>

                <p>Fecha: <?php echo htmlspecialchars($evento["fecha"]); ?></p>

                <p>Hora: <?php echo htmlspecialchars($evento["hora"]); ?></p>

                <p>Ubicación: <?php echo htmlspecialchars($evento["ubicacion"]); ?></p>

                <p>Cupos disponibles: <?php echo $evento["cupos_disponibles"]; ?></p>
<p>Personas inscriptas: <?php echo $evento["total_inscriptos"]; ?></p>
<p>
    Ocupación:
    <?php
    echo $evento["capacidad_maxima"] > 0
        ? round(($evento["total_inscriptos"] / $evento["capacidad_maxima"]) * 100) . "%"
        : "0%";
    ?>
</p>
<?php if ($evento["cupos_disponibles"] > 0): ?>

    <a href="inscribirse.php?id=<?php echo $evento["id_evento"]; ?>" class="boton">
        Inscribirme
    </a>

<?php else: ?>

    <p>Evento completo</p>

<?php endif; ?>
            </div>

            <hr>

        <?php endforeach; ?>

    <?php else: ?>

        <p>Por el momento no hay eventos publicados.</p>

    <?php endif; ?>

</section>

<footer>
    CulturaEventos © 2026 - Todos los derechos reservados
</footer>

</body>
</html>