<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Método no permitido.");
}

$token = trim($_POST["token"] ?? "");

if ($token === "" || !preg_match('/^[A-Za-z0-9._-]+$/', $token)) {
    http_response_code(401);
    exit("No se recibió un token válido.");
}

// Consultar a Java para valifar el administrador.
$opciones = [
    "http" => [
        "method" => "POST",
        "header" => "Authorization: Bearer " . $token . "\r\n",
        "ignore_errors" => true,
        "timeout" => 5
    ]
];

$contexto = stream_context_create($opciones);

$respuesta = @file_get_contents(
    "http://localhost:8080/api/auth/validar-admin",
    false,
    $contexto
);

if ($respuesta === false) {
    http_response_code(503);
    exit("No fue posible comunicarse con el servidor Java.");
}

$datos = json_decode($respuesta, true);

if (
    !isset($datos["autorizado"]) ||
    $datos["autorizado"] !== true
) {
    http_response_code(403);
    exit("Acceso denegado. Solo los administradores pueden consultar los reportes.");
}

// Guardar el token en la sesión PHP.
session_regenerate_id(true);
$_SESSION["admin_token"] = $token;

header("Location: paquetes.php");
exit;
?>