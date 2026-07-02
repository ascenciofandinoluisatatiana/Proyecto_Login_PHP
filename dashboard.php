<?php
session_start();

// Si no hay sesión activa, redirige al login
if (!isset($_SESSION["usuario_id"])) {
    header("Location: index.php?modal=login");
    exit();
}

// Calcular edad a partir de la fecha de nacimiento guardada en sesión
$fecha_nac  = new DateTime($_SESSION["nacimiento_sesion"]);
$hoy        = new DateTime();
$edad       = $hoy->diff($fecha_nac)->y;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Élan Rosé - Bienvenida</title>
    <link rel="icon" type="image/x-icon" href="img/logo.ico">
    <link rel="stylesheet" href="styleIndex.css?v=<?php echo time(); ?>"> <!-- Se agrega ?v= con time() para evitar que el navegador use el CSS cacheado y siempre cargue la versión más reciente -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Boldonse&family=DM+Serif+Display:ital@0;1&family=Poller+One&display=swap" rel="stylesheet">
</head>
<body>
    <header id="inicio">
        <nav>
            <div class="texlog">
                <div class="logo"></div>
                <div class="textlogo">Élan Rosé</div>
            </div>

            <div class="botones">
                <a href="logout.php" class="btn-primary">Cerrar Sesión</a>
            </div>
        </nav>
    </header>

    <div class="dashboard-contenedor">
        
        <div class="dashboard-titulo">
            Bienvenida, <?php echo htmlspecialchars($_SESSION["nombre_usuario"]); ?><br>
        </div>

        <div class="tarjeta-perfil">
            <h4>Datos Personales</h4>

            <div class="perfil-fila">
                <span class="perfil-etiqueta">Nombre completo</span>
                <span class="perfil-valor"><?php echo htmlspecialchars($_SESSION["nombre_completo"]); ?></span>
            </div>
            <div class="perfil-fila">
                <span class="perfil-etiqueta">Usuario</span>
                <span class="perfil-valor"><?php echo htmlspecialchars($_SESSION["nombre_usuario"]); ?></span>
            </div>
            <div class="perfil-fila">
                <span class="perfil-etiqueta">Correo electrónico</span>
                <span class="perfil-valor"><?php echo htmlspecialchars($_SESSION["correo_sesion"]); ?></span>
            </div>
            <div class="perfil-fila">
                <span class="perfil-etiqueta">Género</span>
                <span class="perfil-valor"><?php echo htmlspecialchars($_SESSION["genero_sesion"]); ?></span>
            </div>
            <div class="perfil-fila">
                <span class="perfil-etiqueta">Teléfono</span>
                <span class="perfil-valor"><?php echo htmlspecialchars($_SESSION["telefono_sesion"]); ?></span>
            </div>
            <div class="perfil-fila">
                <span class="perfil-etiqueta">Fecha de nacimiento</span>
                <span class="perfil-valor">
                    <?php
                    // Formatear la fecha de nacimiento a formato legible
                    $fecha_formateada = date("d/m/Y", strtotime($_SESSION["nacimiento_sesion"]));
                    echo htmlspecialchars($fecha_formateada);
                    ?>
                </span>
            </div>
            <div class="perfil-fila">
                <span class="perfil-etiqueta">Edad</span>
                <span class="perfil-valor"><?php echo $edad; ?> años</span>
            </div>
            <div class="perfil-fila">
                <span class="perfil-etiqueta">País</span>
                <span class="perfil-valor"><?php echo htmlspecialchars($_SESSION["pais_sesion"]); ?></span>
            </div>
            <div class="perfil-fila">
                <span class="perfil-etiqueta">Ciudad</span>
                <span class="perfil-valor"><?php echo htmlspecialchars($_SESSION["ciudad_sesion"]); ?></span>
            </div>
        </div>

        <div class="botones-dashboard">
            <a href="index.php" class="btn-volver">Volver al inicio</a>
            <a href="logout.php" class="btn-cerrar-sesion">Cerrar Sesión</a>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
