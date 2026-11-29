
<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit;
}

$id_usuario = $_SESSION["id_usuario"];

$sql = "SELECT 
            i.id_inscripcion,
            i.estado,
            e.titulo,
            e.fecha,
            e.hora,
            e.ubicacion,
            e.estado AS estado_evento
        FROM inscripciones i
        INNER JOIN eventos e ON i.id_evento = e.id_evento
        WHERE i.id_usuario = ?
        ORDER BY i.fecha_inscripcion DESC";

$stmt = $conexion->prepare($sql);
$stmt->execute([$id_usuario]);
$inscripciones = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis inscripciones - CulturaEventos</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>

<header>
    <h1>Cultura<span>Eventos</span></h1>
    <nav>
        <a href="../index.php">Inicio</a>
        <a href="../eventos.php">Eventos</a>
        <a href="logout.php">Cerrar sesión</a>
    </nav>
</header>

<section class="principal">

    <h2>Mis inscripciones</h2>

    <?php if (count($inscripciones) > 0): ?>

        <?php foreach ($inscripciones as $inscripcion): ?>

            <div>
                <h3><?php echo htmlspecialchars($inscripcion["titulo"]); ?></h3>

                <p>Fecha: <?php echo htmlspecialchars($inscripcion["fecha"]); ?></p>
                <p>Hora: <?php echo htmlspecialchars($inscripcion["hora"]); ?></p>
                <p>Ubicación: <?php echo htmlspecialchars($inscripcion["ubicacion"]); ?></p>
<p>
    Estado de inscripción:
    <?php echo htmlspecialchars($inscripcion["estado"]); ?>
</p>
               <p>
    Estado del evento:
    <?php echo htmlspecialchars($inscripcion["estado_evento"]); ?>
</p>

                <?php if ($inscripcion["estado"] === "confirmada"): ?>

                    <a 
                        href="cancelar_inscripcion.php?id=<?php echo $inscripcion["id_inscripcion"]; ?>"
                        class="boton"
                        onclick="return confirm('¿Seguro que querés cancelar esta inscripción?');">
                        Cancelar inscripción
                    </a>

                <?php endif; ?>

            </div>

            <hr>

        <?php endforeach; ?>

    <?php else: ?>

        <p>Todavía no tenés inscripciones.</p>

    <?php endif; ?>

</section>

<footer>
    CulturaEventos © 2026 - Todos los derechos reservados
</footer>

</body>
</html>
