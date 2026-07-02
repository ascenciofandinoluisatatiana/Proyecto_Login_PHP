<?php
session_start();
require_once "conexion.php";

$errores = [];

// Boton limpiar
if (isset($_POST["accion"]) && $_POST["accion"] === "limpiar") {
    header("Location: index.php?modal=registro");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["accion"]) && $_POST["accion"] === "enviar") {

    $nombre_completo        = trim($_POST["nombre_completo"]        ?? "");
    $nombre_usuario         = trim($_POST["nombre_usuario"]         ?? "");
    $correo                 = trim($_POST["correo"]                 ?? "");
    $contrasena             = $_POST["contrasena"]                  ?? "";
    $confirmar_contrasena   = $_POST["confirmar_contrasena"]        ?? "";
    $genero                 = trim($_POST["genero"]                 ?? "");
    $tipo_documento         = trim($_POST["tipo_documento"]         ?? "");
    $numero_documento       = trim($_POST["numero_documento"]       ?? "");
    $telefono               = trim($_POST["telefono"]               ?? "");
    $fecha_nacimiento       = trim($_POST["fecha_nacimiento"]       ?? "");
    $pais                   = trim($_POST["pais"]                   ?? "");
    $ciudad                 = trim($_POST["ciudad"]                 ?? "");

    // Nombre completo
    if (empty($nombre_completo)) {
        $errores[] = "El nombre completo es obligatorio.";
    } elseif (strlen($nombre_completo) < 3) {
        $errores[] = "El nombre completo debe tener al menos 3 caracteres.";
    } elseif (!preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/u", $nombre_completo)) {
        $errores[] = "El nombre completo solo puede contener letras y espacios.";
    }

    // Nombre de usuario
    if (empty($nombre_usuario)) {
        $errores[] = "El nombre de usuario es obligatorio.";
    } elseif (strlen($nombre_usuario) < 3) {
        $errores[] = "El nombre de usuario debe tener al menos 3 caracteres.";
    } else {
        $consulta_usuario = mysqli_prepare($conexion, "SELECT id FROM usuarios WHERE nombre_usuario = ?");
        mysqli_stmt_bind_param($consulta_usuario, "s", $nombre_usuario);
        mysqli_stmt_execute($consulta_usuario);
        mysqli_stmt_store_result($consulta_usuario);
        if (mysqli_stmt_num_rows($consulta_usuario) > 0) {
            $errores[] = "El nombre de usuario ya está en uso. Elige otro.";
        }
        mysqli_stmt_close($consulta_usuario);
    }

    // Correo
    if (empty($correo)) {
        $errores[] = "El correo electrónico es obligatorio.";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "El correo electrónico no tiene un formato válido.";
    }

    // Contraseña
    if (empty($contrasena)) {
        $errores[] = "La contraseña es obligatoria.";
    } elseif (strlen($contrasena) < 8) {
        $errores[] = "La contraseña debe tener mínimo 8 caracteres.";
    } elseif (!preg_match("/[A-Z]/", $contrasena)) {
        $errores[] = "La contraseña debe contener al menos una letra mayúscula.";
    } elseif (!preg_match("/[0-9]/", $contrasena)) {
        $errores[] = "La contraseña debe contener al menos un número.";
    } elseif (!preg_match("/[@_\-#\$%&*!]/", $contrasena)) {
        $errores[] = "La contraseña debe contener al menos un carácter especial (@, _, -, #, \$, %, &, *, !).";
    }

    // Confirmar contraseña
    if (empty($confirmar_contrasena)) {
        $errores[] = "Debes confirmar tu contraseña.";
    } elseif ($contrasena !== $confirmar_contrasena) {
        $errores[] = "Las contraseñas no coinciden.";
    }

    // Género
    $generos_validos = ["Masculino", "Femenino", "Prefiero no decirlo"];
    if (empty($genero) || !in_array($genero, $generos_validos)) {
        $errores[] = "Selecciona un género válido.";
    }

    // Tipo de documento
    $tipos_validos = ["Cédula de Ciudadanía", "Pasaporte", "Cédula Extranjera"];
    if (empty($tipo_documento) || !in_array($tipo_documento, $tipos_validos)) {
        $errores[] = "Selecciona un tipo de documento válido.";
    }

    // Número de documento
    if (empty($numero_documento)) {
        $errores[] = "El número de documento es obligatorio.";
    } elseif (!preg_match("/^[0-9A-Za-z\-]{5,20}$/", $numero_documento)) {
        $errores[] = "El número de documento solo puede contener letras, números y guiones (5-20 caracteres).";
    }

    // Teléfono
    if (empty($telefono)) {
        $errores[] = "El teléfono es obligatorio.";
    } elseif (!preg_match("/^\+?[0-9\s\-]{7,20}$/", $telefono)) {
        $errores[] = "El teléfono no tiene un formato válido.";
    }

    // Fecha de nacimiento — mayoría de edad
    if (empty($fecha_nacimiento)) {
        $errores[] = "La fecha de nacimiento es obligatoria.";
    } else {
        $fecha_hoy     = new DateTime();
        $fecha_nac_obj = new DateTime($fecha_nacimiento);
        $edad          = $fecha_hoy->diff($fecha_nac_obj)->y;

        if ($edad > 120) {
            $errores[] = "La fecha de nacimiento no es válida.";
        } elseif ($edad < 18) {
            $errores[] = "MENOR_DE_EDAD";
        }
    }

    // País
    if (empty($pais)) {
        $errores[] = "El país es obligatorio.";
    }

    // Ciudad
    if (empty($ciudad)) {
        $errores[] = "La ciudad es obligatoria.";
    } elseif (strlen($ciudad) < 2) {
        $errores[] = "La ciudad debe tener al menos 2 caracteres.";
    }

    // Solo consultar la base de datos si no hay errores hasta aquí
    if (empty($errores)) {

        // Verificar correo duplicado
        $consulta_correo = mysqli_prepare($conexion, "SELECT id FROM usuarios WHERE correo = ?");
        mysqli_stmt_bind_param($consulta_correo, "s", $correo);
        mysqli_stmt_execute($consulta_correo);
        mysqli_stmt_store_result($consulta_correo);
        if (mysqli_stmt_num_rows($consulta_correo) > 0) {
            $errores[] = "Este correo electrónico ya está registrado.";
        }
        mysqli_stmt_close($consulta_correo);

        // Verificar documento duplicado
        if (empty($errores)) {
            $consulta_doc = mysqli_prepare($conexion, "SELECT id FROM usuarios WHERE numero_documento = ?");
            mysqli_stmt_bind_param($consulta_doc, "s", $numero_documento);
            mysqli_stmt_execute($consulta_doc);
            mysqli_stmt_store_result($consulta_doc);
            if (mysqli_stmt_num_rows($consulta_doc) > 0) {
                $errores[] = "Este número de documento ya está registrado.";
            }
            mysqli_stmt_close($consulta_doc);
        }

        // Insertar usuario si todo está bien
        if (empty($errores)) {
            $contrasena_hash = password_hash($contrasena, PASSWORD_BCRYPT);

            $insertar = mysqli_prepare($conexion,
                "INSERT INTO usuarios (nombre_completo, nombre_usuario, correo, contrasena, genero, tipo_documento, numero_documento, telefono, fecha_nacimiento, pais, ciudad) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );
            mysqli_stmt_bind_param($insertar, "sssssssssss",
                $nombre_completo, $nombre_usuario, $correo, $contrasena_hash,
                $genero, $tipo_documento, $numero_documento, $telefono,
                $fecha_nacimiento, $pais, $ciudad
            );

            if (mysqli_stmt_execute($insertar)) {
                mysqli_stmt_close($insertar);
                $_SESSION["registro_exitoso"] = "¡Registro exitoso! Ya puedes iniciar sesión.";
                header("Location: index.php?modal=login");
                exit();
            } else {
                $errores[] = "Error al registrar. Intenta de nuevo.";
                mysqli_stmt_close($insertar);
            }
        }
    }

    // Llegar aquí significa que hay errores — guardar en sesión y redirigir
    $_SESSION["errores_registro"] = $errores;
    $_SESSION["datos_registro"] = [
        "nombre_completo"   => $nombre_completo,
        "nombre_usuario"    => $nombre_usuario,
        "correo"            => $correo,
        "genero"            => $genero,
        "tipo_documento"    => $tipo_documento,
        "numero_documento"  => $numero_documento,
        "telefono"          => $telefono,
        "fecha_nacimiento"  => $fecha_nacimiento,
        "pais"              => $pais,
        "ciudad"            => $ciudad
    ];
    header("Location: index.php?modal=registro");
    exit();

} // fin del if POST enviar

// PHP cierra la conexión automáticamente al terminar el script
// No es necesario llamar mysqli_close() aquí
?>
