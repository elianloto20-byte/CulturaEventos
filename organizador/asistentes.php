
<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION["id_usuario"]) || $_SESSION["rol"] !== "organizador") {
    header("Location: ../usuario/login.php");
    exit;
}

$id_organizador = $_SESSION["id_usuario"];

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["id_inscripcion"])) {

    $id_inscripcion = (int) $_POST["id_inscripcion"];

    $sql = "SELECT i.id_inscripcion
            FROM inscripciones i
            INNER JOIN eventos e ON i.id_evento = e.id_evento
            WHERE i.id_inscripcion = ?
            AND e.id_organizador = ?
            AND i.estado = 'confirmada'";

    $stmt = $conexion->prepare($sql);
    $stmt->execute([$id_inscripcion, $id_organizador]);

    if ($stmt->fetch()) {

        $sql = "INSERT INTO asistencias
                (id_inscripcion, id_organizador, asistio, fecha_registro)
                VALUES (?, ?, 1, NOW())
                ON DUPLICATE KEY UPDATE
                asistio = 1,
                fecha_registro = NOW()";

        $stmt = $conexion->prepare($sql);
        $stmt->execute([$id_inscripcion, $id_organizador]);
    }

    header("Location: asistentes.php");
    exit;
}

$sql = "SELECT
            i.id_inscripcion,
            e.titulo,
            u.nombre,
            u.apellido,
            u.email,
            i.fecha_inscripcion,
            a.asistio
        FROM inscripciones i
        INNER JOIN eventos e ON i.id_evento = e.id_evento
        INNER JOIN usuarios u ON i.id_usuario = u.id_usuario
        LEFT JOIN asistencias a ON i.id_inscripcion = a.id_inscripcion
        WHERE e.id_organizador = ?
        AND i.estado = 'confirmada'
        ORDER BY e.fecha ASC, u.nombre ASC";

$stmt = $conexion->prepare($sql);
$stmt->execute([$id_organizador]);
$asistentes = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asistentes - CulturaEventos</title>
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

    <h2>Asistentes inscriptos</h2>

    <?php if (count($asistentes) > 0): ?>

        <?php foreach ($asistentes as $asistente): ?>

            <div>
                <h3><?php echo htmlspecialchars($asistente["titulo"]); ?></h3>

                <p>Nombre:
                    <?php echo htmlspecialchars($asistente["nombre"] . " " . $asistente["apellido"]); ?>
                </p>

                <p>Email:
                    <?php echo htmlspecialchars($asistente["email"]); ?>
                </p>

                <p>Fecha de inscripción:
                    <?php echo htmlspecialchars($asistente["fecha_inscripcion"]); ?>
                </p>

                <?php if ($asistente["asistio"]): ?>

                    <p>Asistencia: Registrada</p>

                <?php else: ?>

                    <form method="POST">
                        <input
                            type="hidden"
                            name="id_inscripcion"
                            value="<?php echo $asistente["id_inscripcion"]; ?>"
                        >

                        <button type="submit" class="boton">
                            Marcar asistencia
                        </button>
                    </form>

                <?php endif; ?>

            </div>

            <hr>

        <?php endforeach; ?>

    <?php else: ?>

        <p>Todavía no hay asistentes inscriptos.</p>

    <?php endif; ?>

</section>

<footer>
    CulturaEventos © 2026 - Todos los derechos reservados
</footer>

</body>
</html>
