<?php
$servername = "localhost";
$username = "root";      
$password = "";          
$database = "mi_db";
$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
$mensaje_confirmacion = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = $_POST["nombre"];
    $email = $_POST["email"];
    $mensaje = $_POST["mensaje"];

    
    $sql = "INSERT INTO contactos (nombre, email, mensaje) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $nombre, $email, $mensaje);

    if ($stmt->execute()) {
        $mensaje_confirmacion = "✅ ¡Tu mensaje se ha enviado correctamente!";
    } else {
        $mensaje_confirmacion = "❌ Error al guardar los datos: " . $conn->error;
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario de Contacto</title>
</head>
<body>

<form method="POST" action="">
    <h2>Contacto</h2>

    <label>Nombre:</label>
    <input type="text" name="nombre" required>

    <label>Email:</label>
    <input type="email" name="email" required>

    <label>Mensaje:</label>
    <textarea name="mensaje" rows="5" required></textarea>

    <button type="submit">Enviar</button>

    <?php if ($mensaje_confirmacion): ?>
        <div class="mensaje"><?= $mensaje_confirmacion ?></div>
    <?php endif; ?>
</form>

</body>
</html>
