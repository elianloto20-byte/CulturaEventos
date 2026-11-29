<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CulturaEventos</title>

    <link rel="stylesheet" href="/cultura_eventos/css/estilos.css?v=2">
</head>
<body>

<header>
    <h1>Cultura<span>Eventos</span></h1>

<nav>
    <a href="index.php">Inicio</a>
   <a href="eventos.php">Explorar eventos</a>
    <?php if (isset($_SESSION["id_usuario"])): ?>

       <span>Hola, <?php echo htmlspecialchars($_SESSION["nombre"]); ?></span>

<?php if ($_SESSION["rol"] === "asistente"): ?>
    <a href="usuario/mis_inscripciones.php">Mis inscripciones</a>
<?php endif; ?>

<a href="usuario/logout.php">Cerrar sesión</a>

    <?php else: ?>

        <a href="usuario/login.php">Iniciar sesión</a>
        <a href="usuario/registro.php" class="registro">Registrarse</a>

    <?php endif; ?>
</nav>
</header>

<section class="principal">
    <h2>Descubrí la cultura de tu ciudad</h2>

    <p>
        Encontrá eventos culturales, participá y reservá tu lugar.
    </p>

  <a href="eventos.php" class="boton">Explorar eventos</a>
</section>

<footer>
    CulturaEventos © 2026 - Todos los derechos reservados
</footer>

</body>
</html>
