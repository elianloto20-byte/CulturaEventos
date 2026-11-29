<?php
$conexion = new mysqli("localhost", "root", "", "mi_db");
// Procesar eliminación
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['eliminar_id'])) {
    $id = $_POST['eliminar_id'];
    $sql = "DELETE FROM usuarios WHERE id = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Refresh:0"); // Recargar página
}
// Obtener usuarios
$resultado = $conexion->query("SELECT id, nombre, email FROM usuarios");
?>
<!DOCTYPE html>
<html>

<head>
    <title>Usuarios</title>
</head>

<body>
    <h2>Lista de Usuarios</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Acción</th>
        </tr>
        <?php while ($fila = $resultado->fetch_assoc()): ?>
            <tr>
                <td><?= $fila['id'] ?></td>
                <td><?= htmlspecialchars($fila['nombre']) ?></td>
                <td><?= htmlspecialchars($fila['email']) ?></td>
                <td>
                    <form method="POST" style="display:inline;"
                        onsubmit="return confirm('¿Eliminar este usuario?')">
                        <input type="hidden" name="eliminar_id" value="<?= $fila['id'] ?>">
                        <button type="submit">Eliminar</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>

</html>