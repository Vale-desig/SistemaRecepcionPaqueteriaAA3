<?php
session_start();

function verificarAdministrador() {

    if (empty($_SESSION["admin_token"])) {
        return false;
    }

    $token = $_SESSION["admin_token"];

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
        return false;
    }

    $datos = json_decode($respuesta, true);

    return isset($datos["autorizado"])
        && $datos["autorizado"] === true;
}

if (!verificarAdministrador()) {
    unset($_SESSION["admin_token"]);

    http_response_code(403);
    exit("Acceso denegado. Debes iniciar sesión como administrador para consultar los reportes.");
}
?>