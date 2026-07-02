<?php
session_start();
require_once "conexion.php";

$errores = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $correo     = trim($_POST["correo"]     ?? "");
    $contrasena = $_POST["contrasena"]      ?? "";

    // Validar campos vacíos
    if (empty($correo)) {
        $errores[] = "El correo electrónico es obligatorio.";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "El correo electrónico no tiene un formato válido.";
    }

    if (empty($contrasena)) {
        $errores[] = "La contraseña es obligatoria.";
    }

    if (empty($errores)) {
        // Buscar usuario por correo y traer todos sus datos para guardarlos en sesión
        $consulta = mysqli_prepare($conexion,
            "SELECT id, nombre_completo, nombre_usuario, correo, contrasena, genero, telefono, fecha_nacimiento, pais, ciudad FROM usuarios WHERE correo = ?"
        );
        mysqli_stmt_bind_param($consulta, "s", $correo);
        mysqli_stmt_execute($consulta);
        $resultado = mysqli_stmt_get_result($consulta);
        $usuario   = mysqli_fetch_assoc($resultado);
        mysqli_stmt_close($consulta);

        if ($usuario && password_verify($contrasena, $usuario["contrasena"])) {
            // Guardar todos los datos del usuario en sesión
            $_SESSION["usuario_id"]        = $usuario["id"];
            $_SESSION["nombre_completo"]   = $usuario["nombre_completo"];
            $_SESSION["nombre_usuario"]    = $usuario["nombre_usuario"];
            $_SESSION["correo_sesion"]     = $usuario["correo"];
            $_SESSION["genero_sesion"]     = $usuario["genero"];
            $_SESSION["telefono_sesion"]   = $usuario["telefono"];
            $_SESSION["nacimiento_sesion"] = $usuario["fecha_nacimiento"];
            $_SESSION["pais_sesion"]       = $usuario["pais"];
            $_SESSION["ciudad_sesion"]     = $usuario["ciudad"];

            mysqli_close($conexion);
            header("Location: dashboard.php");
            exit();
        } else {
            $errores[] = "Correo o contraseña incorrectos.";
        }
    }

    if (!empty($errores)) {
        $_SESSION["errores_login"] = $errores;
        $_SESSION["correo_login"]  = $correo;
        mysqli_close($conexion);
        header("Location: index.php?modal=login");
        exit();
    }
}

mysqli_close($conexion);
?>
