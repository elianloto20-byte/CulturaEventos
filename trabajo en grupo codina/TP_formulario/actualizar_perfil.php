<?php
session_start();


if (!isset($_SESSION['usuario_id'])) {
    $_SESSION['usuario_id'] = 1;
}

$servername = "localhost";
$username = "root";
$password = "";
$database = "mi_db";


$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$mensaje = "";
$id_usuario = $_SESSION['usuario_id'];


$sql = "SELECT nombre, email FROM usuarios WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();
$stmt->close();


if (!$usuario) {
    die("<p style='font-family:Arial;text-align:center;margin-top:50px'>
        ⚠️ No se encontró el usuario con ID <b>$id_usuario</b>.<br>
        Verificá que exista en la tabla <b>usuarios</b> de la base <b>mi_db</b>.
    </p>");
}


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nuevo_nombre = $_POST["nombre"];
    $nuevo_email = $_POST["email"];

    $sql_update = "UPDATE usuarios SET nombre = ?, email = ? WHERE id = ?";
    $stmt = $conn->prepare($sql_update);
    $stmt->bind_param("ssi", $nuevo_nombre, $nuevo_email, $id_usuario);

    if ($stmt->execute()) {
        $mensaje = "✅ Datos actualizados correctamente.";
        
        $usuario["nombre"] = $nuevo_nombre;
        $usuario["email"] = $nuevo_email;
    } else {
        $mensaje = "❌ Error al actualizar los datos: " . $conn->error;
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Actualizar Perfil</title>
</head>
<body>

<form method="POST" action="">
    <h2>Actualizar Perfil</h2>

    <label>Nombre:</label>
    <input type="text" name="nombre" value="<?= htmlspecialchars($usuario['nombre']) ?>" required>

    <label>Email:</label>
    <input type="email" name="email" value="<?= htmlspecialchars($usuario['email']) ?>" required>

    <button type="submit">Guardar Cambios</button>

    <?php if ($mensaje): ?>
        <div class="mensaje"><?= $mensaje ?></div>
    <?php endif; ?>
</form>

</body>
</html>
