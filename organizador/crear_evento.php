<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION["id_usuario"]) || $_SESSION["rol"] !== "organizador") {
    header("Location: ../usuario/login.php");
    exit;
}

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $titulo = trim($_POST["titulo"]);
    $descripcion = trim($_POST["descripcion"]);
    $fecha = $_POST["fecha"];
    $hora = $_POST["hora"];
    $ubicacion = trim($_POST["ubicacion"]);
    $capacidad = (int) $_POST["capacidad"];

    if ($titulo === "" || $fecha === "" || $hora === "" || $ubicacion === "" || $capacidad <= 0) {

        $mensaje = "Completá todos los campos correctamente.";

    } else {

        $sql = "INSERT INTO eventos
                (id_organizador, titulo, descripcion, fecha, hora, ubicacion, capacidad_maxima, cupos_disponibles)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conexion->prepare($sql);

        $stmt->execute([
            $_SESSION["id_usuario"],
            $titulo,
            $descripcion,
            $fecha,
            $hora,
            $ubicacion,
            $capacidad,
            $capacidad
        ]);

        $mensaje = "¡Evento publicado correctamente!";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Publicar evento - CulturaEventos</title>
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

    <h2>Publicar un evento</h2>

    <?php if ($mensaje !== ""): ?>
        <p><?php echo htmlspecialchars($mensaje); ?></p>
    <?php endif; ?>

    <form method="POST">

        <input type="text" name="titulo" placeholder="Título del evento" required>

        <textarea name="descripcion" placeholder="Descripción del evento"></textarea>

        <label>Fecha:</label>
        <input type="date" name="fecha" required>

        <label>Hora:</label>
        <input type="time" name="hora" required>

        <input type="text" name="ubicacion" placeholder="Ubicación" required>

        <input type="number" name="capacidad" placeholder="Cantidad máxima de asistentes" min="1" required>

        <button type="submit" class="boton">
            Publicar evento
        </button>

    </form>

</section>

<footer>
    CulturaEventos © 2026 - Todos los derechos reservados
</footer>

</body>
</html>