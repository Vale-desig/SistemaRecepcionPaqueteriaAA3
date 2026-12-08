<?php
require_once "proteger.php";
require_once "conexion.php";

$busqueda = trim($_GET["buscar"] ?? "");
$estado = trim($_GET["estado"] ?? "");
$fechaInicio = trim($_GET["fecha_inicio"] ?? "");
$fechaFin = trim($_GET["fecha_fin"] ?? "");

$sql = "SELECT
            p.IdPaquete,
            p.PaquFechaLlegada,
            p.PaquDescripcion,
            p.PaquRemitente,
            p.PaquEstado,
            p.PaquPeso,
            p.PaquHoraLlegada,
            p.PaquPorteroRecepcion,
            u.UsuaNombre,
            u.UsuaApartamento
        FROM paquetes p
        INNER JOIN usuarios u
        ON p.IdUsuario = u.IdUsuario";

$filtros = [];
$parametros = [];

if ($busqueda !== "") {
    $filtros[] = "(CAST(p.IdPaquete AS CHAR) LIKE ?
                  OR p.PaquDescripcion LIKE ?
                  OR p.PaquRemitente LIKE ?
                  OR p.PaquEstado LIKE ?
                  OR u.UsuaNombre LIKE ?)";
    
    $termino = "%" . $busqueda . "%";

    $parametros = array_merge($parametros, [
        $termino,
        $termino,
        $termino,
        $termino,
        $termino
    ]);
}

if ($estado !== "") {
    $filtros[] = "p.PaquEstado = ?";
    $parametros[] = $estado;
}

if ($fechaInicio !== "") {
    $filtros[] = "p.PaquFechaLlegada >= ?";
    $parametros[] = $fechaInicio;
}

if ($fechaFin !== "") {
    $filtros[] = "p.PaquFechaLlegada <= ?";
    $parametros[] = $fechaFin;
}

if (count($filtros) > 0) {
    $sql .= " WHERE " . implode(" AND ", $filtros);
}

$sql .= " ORDER BY p.PaquFechaLlegada DESC";

$consulta = $conexion->prepare($sql);
$consulta->execute($parametros);

$paquetes = $consulta->fetchAll(PDO::FETCH_ASSOC);

$totalPaquetes = count($paquetes);

$totalRecibidos = count(array_filter($paquetes, function($paquete) {
    return strtolower($paquete["PaquEstado"]) === "recibido";
}));

$totalEntregados = count(array_filter($paquetes, function($paquete) {
    return strtolower($paquete["PaquEstado"]) === "entregado";
}));

function escapar($valor) {
    return htmlspecialchars((string)($valor ?? ""), ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta de paquetes</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #f5f6f8;
            color: #222;
        }

        header {
            background: #bf4d0f;
            color: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        h1 {
            margin: 0 0 10px;
        }

        .contenedor {
            background: white;
            padding: 25px;
            border-radius: 10px;
            overflow-x: auto;
        }

        form {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        input {
            flex: 1;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        select {
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            background: white;
            color: #222;
            min-width: 170px;
        }

        button {
            background: #bf4d0f;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 6px;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #f4a174;
            color: #222;
        }

        tr:hover {
            background: #fff5ef;
        }

        .boton-regresar {
            display: inline-block;
            margin: 15px 0;
            padding: 10px 18px;
            background-color: #121212;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
        }

        .boton-regresar:hover {
            background-color: #bf4d0f;
        }

        .total {
            margin-bottom: 15px;
            font-weight: bold;
        }

        .resumen {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 25px;
        }

        .tarjeta {
            padding: 20px;
            border-radius: 10px;
            background: #f5f6f8;
            border-left: 5px solid #bf4d0f;
        }

        .tarjeta h3 {
            margin: 0 0 10px;
            font-size: 16px;
        }

        .tarjeta p {
            margin: 0;
            font-size: 28px;
            font-weight: bold;
            color: #bf4d0f;
        }

        @media (max-width: 700px) {
            .resumen {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            body {
                padding: 12px;
            }

            form {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<header>
    <a type="button" class="boton-regresar" onclick="window.close();">
        ← Volver a la aplicación
    </a>
    <h1>Sistema de Recepción de Paquetería</h1>
    <p>Módulo de consulta de paquetes - PHP</p>
</header>

<div class="contenedor">

    <h2>Paquetes registrados</h2>

    <form method="GET">
        <input 
            type="text"
            name="buscar"
            placeholder="Buscar por código, residente o descripción..."
            value="<?= escapar($busqueda) ?>"
        >

        <select name="estado">
            <option value="">Todos los estados</option>
            <option value="recibido" <?= $estado === "recibido" ? "selected" : "" ?>>
                Recibido
            </option>
            <option value="entregado" <?= $estado === "entregado" ? "selected" : "" ?>>
                Entregado
            </option>
        </select>

        <label>
            Desde:
            <input 
                type="date"
                name="fecha_inicio"
                value="<?= escapar($fechaInicio) ?>"
            >
        </label>

        <label>
            Hasta:
            <input
                type="date"
                name="fecha_fin"
                value="<?= escapar($fechaFin) ?>"
            >
        </label>

        <button type="submit">Filtrar</button>
    </form>

    <div class="resumen">

        <div class="tarjeta">
            <h3>Total de paquetes</h3>
            <p><?= $totalPaquetes ?></p>
        </div>

        <div class="tarjeta">
            <h3>Paquetes recibidos</h3>
            <p><?= $totalRecibidos ?></p>
        </div>

        <div class="tarjeta">
            <h3>Paquetes entregados</h3>
            <p><?= $totalEntregados ?></p>
        </div>

    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Residente</th>
                <th>Apartamento</th>
                <th>Descripción</th>
                <th>Remitente</th>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Peso</th>
                <th>Estado</th>
                <th>Portero</th>
            </tr>
        </thead>

        <tbody>
        <?php if (count($paquetes) > 0): ?>

            <?php foreach ($paquetes as $paquete): ?>
                <tr>
                    <td><?= escapar($paquete["IdPaquete"]) ?></td>
                    <td><?= escapar($paquete["UsuaNombre"]) ?></td>
                    <td><?= escapar($paquete["UsuaApartamento"]) ?></td>
                    <td><?= escapar($paquete["PaquDescripcion"]) ?></td>
                    <td><?= escapar($paquete["PaquRemitente"]) ?></td>
                    <td><?= escapar($paquete["PaquFechaLlegada"]) ?></td>
                    <td><?= escapar($paquete["PaquHoraLlegada"]) ?></td>
                    <td><?= escapar($paquete["PaquPeso"]) ?></td>
                    <td><?= escapar($paquete["PaquEstado"]) ?></td>
                    <td><?= escapar($paquete["PaquPorteroRecepcion"]) ?></td>
                </tr>
            <?php endforeach; ?>

        <?php else: ?>
            <tr>
                <td colspan="10">No se encontraron paquetes registrados.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>

</div>

</body>
</html>