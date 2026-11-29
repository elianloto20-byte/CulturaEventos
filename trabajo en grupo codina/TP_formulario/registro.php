<!DOCTYPE html>
<html>

<head>
    <title>Registro de Usuario</title>
</head>

<body>
    <h2>Registrar Usuario</h2>
    <?php
    $mensaje = "";
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nombre = $_POST['nombre'];
        $email = $_POST['email'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        $conexion = new mysqli("localhost", "root", "", "mi_db");
        if ($conexion->connect_error) {
            die("Conexión fallida: " . $conexion->connect_error);
        }

        $sql = "INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("sss", $nombre, $email, $password);

        if ($stmt->execute()) {
            $mensaje = "<p style='color:green;'>¡Usuario registrado con éxito!</p>";
        } else {
            $mensaje = "<p style='color:red;'>Error: " . htmlspecialchars($stmt->error) . "</p>";
        }

        $stmt->close();
        $conexion->close();
    }
    ?>
    <?= $mensaje ?>
    <form method="POST" action="">
        <label>Nombre: <input type="text" name="nombre" required></label><br><br>
        <label>Email: <input type="email" name="email" required></label><br><br>
        <label>Contraseña: <input type="password" name="password" required></label><br><br>
        <button type="submit">Registrar</button>
    </form>
</body>

</html>

