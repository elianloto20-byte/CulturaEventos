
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

$mensaje = "";

// Buscar el evento
$sql = "SELECT * FROM eventos
        WHERE id_evento = ? AND id_organizador = ?";

$stmt = $conexion->prepare($sql);
$stmt->execute([$id_evento, $id_organizador]);
$evento = $stmt->fetch();

if (!$evento) {
    die("Evento no encontrado.");
}

// Guardar modificaciones
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $titulo = trim($_POST["titulo"]);
    $descripcion = trim($_POST["descripcion"]);
    $fecha = $_POST["fecha"];
    $hora = $_POST["hora"];
    $ubicacion = trim($_POST["ubicacion"]);
    $capacidad = (int) $_POST["capacidad"];

    if (
        $titulo === "" ||
        $descripcion === "" ||
        $fecha === "" ||
        $hora === "" ||
        $ubicacion === "" ||
        $capacidad <= 0
    ) {
        $mensaje = "Completá todos los campos correctamente.";

    } else {

        try {
            $conexion->beginTransaction();

            // Bloquear el evento
            $sql = "SELECT capacidad_maxima, estado
FROM eventos
WHERE id_evento = ? AND id_organizador = ?
FOR UPDATE";

            $stmt = $conexion->prepare($sql);
            $stmt->execute([$id_evento, $id_organizador]);
            $evento_bloqueado = $stmt->fetch();

            if (!$evento_bloqueado) {
                throw new Exception("Evento no encontrado.");

            }
if ($evento_bloqueado["estado"] === "cancelado") {
    throw new Exception("No se puede editar un evento cancelado.");
}
if ($evento["estado"] === "cancelado") {
    die("No se puede editar un evento cancelado.");
}

            // Contar inscripciones confirmadas
            $sql = "SELECT COUNT(*)
                    FROM inscripciones
                    WHERE id_evento = ? AND estado = 'confirmada'";

            $stmt = $conexion->prepare($sql);
            $stmt->execute([$id_evento]);
            $inscriptos = (int) $stmt->fetchColumn();

            if ($capacidad < $inscriptos) {
                throw new Exception(
                    "La capacidad no puede ser menor que los $inscriptos inscriptos."
                );
            }

            // Actualizar evento y cupos disponibles
            $cupos_disponibles = $capacidad - $inscriptos;

            $sql = "UPDATE eventos SET
                    titulo = ?,
                    descripcion = ?,
                    fecha = ?,
                    hora = ?,
                    ubicacion = ?,
                    capacidad_maxima = ?,
                    cupos_disponibles = ?
                    WHERE id_evento = ? AND id_organizador = ?";

            $stmt = $conexion->prepare($sql);
            $stmt->execute([
                $titulo,
                $descripcion,
                $fecha,
                $hora,
                $ubicacion,
                $capacidad,
                $cupos_disponibles,
                $id_evento,
                $id_organizador
            ]);

            $conexion->commit();

            header("Location: mis_eventos.php");
            exit;

        } catch (Exception $e) {

            if ($conexion->inTransaction()) {
                $conexion->rollBack();
            }

            $mensaje = $e->getMessage();
        }
    }

    // Mantener los datos ingresados
    $evento["titulo"] = $titulo;
    $evento["descripcion"] = $descripcion;
    $evento["fecha"] = $fecha;
    $evento["hora"] = $hora;
    $evento["ubicacion"] = $ubicacion;
    $evento["capacidad_maxima"] = $capacidad;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar evento - CulturaEventos</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>

<header>
    <h1>Cultura<span>Eventos</span></h1>
    <nav>
        <a href="../index.php">Inicio</a>
        <a href="mis_eventos.php">Mis eventos</a>
        <a href="../usuario/logout.php">Cerrar sesión</a>
    </nav>
</header>

<section class="principal">

    <h2>Editar evento</h2>

    <?php if ($mensaje !== ""): ?>
        <p><?php echo htmlspecialchars($mensaje); ?></p>
    <?php endif; ?>

    <form method="POST">

        <label>Título:</label>
        <input type="text" name="titulo"
               value="<?php echo htmlspecialchars($evento["titulo"]); ?>"
               required>

        <label>Descripción:</label>
        <textarea name="descripcion" required><?php
            echo htmlspecialchars($evento["descripcion"]);
        ?></textarea>

        <label>Fecha:</label>
        <input type="date" name="fecha"
               value="<?php echo htmlspecialchars($evento["fecha"]); ?>"
               required>

        <label>Hora:</label>
        <input type="time" name="hora"
               value="<?php echo htmlspecialchars($evento["hora"]); ?>"
               required>

        <label>Ubicación:</label>
        <input type="text" name="ubicacion"
               value="<?php echo htmlspecialchars($evento["ubicacion"]); ?>"
               required>

        <label>Capacidad máxima:</label>
        <input type="number" name="capacidad" min="1"
               value="<?php echo $evento["capacidad_maxima"]; ?>"
               required>

        <button type="submit" class="boton">
            Guardar cambios
        </button>

    </form>

</section>

<footer>
    CulturaEventos © 2026 - Todos los derechos reservados
</footer>

</body>
</html>
