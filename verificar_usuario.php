<?php
// Este archivo responde si un nombre de usuario ya está tomado
// Lo llama JavaScript en tiempo real mientras el usuario escribe
session_start();
require_once "conexion.php";

header("Content-Type: application/json");

$nombre_usuario = trim($_GET["nombre_usuario"] ?? "");

if (strlen($nombre_usuario) < 3) {
    echo json_encode(["disponible" => null, "mensaje" => ""]);
    exit();
}

$consulta = mysqli_prepare($conexion, "SELECT id FROM usuarios WHERE nombre_usuario = ?");
mysqli_stmt_bind_param($consulta, "s", $nombre_usuario);
mysqli_stmt_execute($consulta);
mysqli_stmt_store_result($consulta);

if (mysqli_stmt_num_rows($consulta) > 0) {
    echo json_encode(["disponible" => false, "mensaje" => "❌ Este nombre de usuario ya está en uso."]);
} else {
    echo json_encode(["disponible" => true, "mensaje" => "✅ Nombre de usuario disponible."]);
}

mysqli_stmt_close($consulta);
mysqli_close($conexion);
?>
