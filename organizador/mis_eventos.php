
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

$id_organizador = $_SESSION["id_usuario"];

$sql = "SELECT * FROM eventos
        WHERE id_organizador = ?
        ORDER BY fecha ASC";

$stmt = $conexion->prepare($sql);
$stmt->execute([$id_organizador]);

$eventos = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis eventos - CulturaEventos</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>

<header>
    <h1>Cultura<span>Eventos</span></h1>

    <nav>
        <a href="../index.php">Inicio</a>
        <a href="index.php">Panel organizador</a>
        <a href="../usuario/logout.php">Cerrar sesión</a>
    </nav>
</header>

<section class="principal">

    <h2>Mis eventos</h2>

    <?php if (count($eventos) > 0): ?>

        <?php foreach ($eventos as $evento): ?>

            <div>
                <h3><?php echo htmlspecialchars($evento["titulo"]); ?></h3>

                <p>Fecha: <?php echo htmlspecialchars($evento["fecha"]); ?></p>

                <p>Hora: <?php echo htmlspecialchars($evento["hora"]); ?></p>

                <p>Ubicación: <?php echo htmlspecialchars($evento["ubicacion"]); ?></p>

                <p>Capacidad máxima: <?php echo $evento["capacidad_maxima"]; ?></p>

                <p>Cupos disponibles: <?php echo $evento["cupos_disponibles"]; ?></p>
<p>
    Estado:
    <?php echo htmlspecialchars($evento["estado"]); ?>
</p>
<a href="editar_evento.php?id=<?php echo $evento["id_evento"]; ?>" class="boton">
    Editar evento
</a>
<?php if ($evento["estado"] === "publicado"): ?>

    <a href="cancelar_evento.php?id=<?php echo $evento["id_evento"]; ?>"
       class="boton"
       onclick="return confirm('¿Estás seguro de cancelar este evento?');">
        Cancelar evento
    </a>

<?php endif; ?>
            </div>

            <hr>

        <?php endforeach; ?>

    <?php else: ?>

        <p>Todavía no publicaste ningún evento.</p>

    <?php endif; ?>

</section>

<footer>
    CulturaEventos © 2026 - Todos los derechos reservados
</footer>

</body>
</html>
