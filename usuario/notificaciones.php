
<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit;
}

$id_usuario = $_SESSION["id_usuario"];

// Marcar notificación como leída
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["id_notificacion"])) {

    $id_notificacion = (int) $_POST["id_notificacion"];

    $sql = "UPDATE notificaciones
            SET leida = 1
            WHERE id_notificacion = ?
            AND id_usuario = ?";

    $stmt = $conexion->prepare($sql);
    $stmt->execute([$id_notificacion, $id_usuario]);

    header("Location: notificaciones.php");
    exit;
}

// Obtener las notificaciones del usuario
$sql = "SELECT *
        FROM notificaciones
        WHERE id_usuario = ?
        ORDER BY fecha DESC";

$stmt = $conexion->prepare($sql);
$stmt->execute([$id_usuario]);

$notificaciones = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis notificaciones - CulturaEventos</title>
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

    <h2>Mis notificaciones</h2>

    <?php if (count($notificaciones) > 0): ?>

        <?php foreach ($notificaciones as $notificacion): ?>

            <div>
                <p>
                    <?php echo htmlspecialchars($notificacion["mensaje"]); ?>
                </p>

                <p>
                    Fecha:
                    <?php echo htmlspecialchars($notificacion["fecha"]); ?>
                </p>

                <p>
                    Estado:
                    <?php echo $notificacion["leida"] ? "Leída" : "Sin leer"; ?>
                </p>

                <?php if (!$notificacion["leida"]): ?>

                    <form method="POST">
                        <input
                            type="hidden"
                            name="id_notificacion"
                            value="<?php echo $notificacion["id_notificacion"]; ?>"
                        >

                        <button type="submit" class="boton">
                            Marcar como leída
                        </button>
                    </form>

                <?php endif; ?>

            </div>

            <hr>

        <?php endforeach; ?>

    <?php else: ?>

        <p>No tenés notificaciones todavía.</p>

    <?php endif; ?>

</section>

<footer>
    CulturaEventos © 2026 - Todos los derechos reservados
</footer>

</body>
</html>
