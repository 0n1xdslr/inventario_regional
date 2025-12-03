<?php
// proveedores/eliminar.php - PÁGINA DE CONFIRMACIÓN CON ESTILO BISTRÓ
require_once '../api.php';

// Validamos el ID
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Si no hay ID, volvemos al inicio
if ($id <= 0) {
    header("Location: index.php");
    exit;
}

// 1. SI SE CONFIRMA EL ENVÍO (POST), BORRAMOS
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Llamamos a la API para borrar
    llamarAPI('DELETE', '/proveedores/' . $id);
    // Redirigimos
    header("Location: index.php?msg=eliminado");
    exit;
}

// 2. SI ES GET, OBTENEMOS DATOS PARA MOSTRAR QUÉ SE VA A BORRAR
$datos_proveedor = [];
$respuesta = llamarAPI('GET', '/proveedores/' . $id);

if ($respuesta['codigo'] == 200) {
    $datos_proveedor = $respuesta['datos'];
} else {
    // Si no existe, volvemos
    header("Location: index.php?error=no_encontrado");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Eliminar Proveedor - Sistema Inventario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    
    <style>
        /* --- PALETA DE COLORES BISTRÓ --- */
        :root {
            --color-brown-dark: #3E2723;
            --color-brown-light: #4A3228;
            --color-cream-light: #FFF8E7;
            --color-gray-border: #D1D5DB;
        }

        body {
            background-color: var(--color-cream-light);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--color-brown-light);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Tarjeta de Confirmación Estilo Modal */
        .card-confirm {
            background-color: white;
            border: none;
            border-top: 6px solid #dc3545; /* Rojo peligro */
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
            max-width: 500px;
            width: 100%;
        }

        .card-header {
            background-color: white;
            border-bottom: 1px solid var(--color-gray-border);
            padding: 1.5rem;
            text-align: center;
        }

        .card-header h3 {
            font-family: Georgia, serif;
            font-weight: bold;
            color: #dc3545; /* Rojo */
            margin: 0;
        }

        .card-body {
            padding: 2rem;
            text-align: center;
        }

        .info-box {
            background-color: #fff3cd;
            border: 1px solid #ffeeba;
            color: #856404;
            padding: 15px;
            border-radius: 6px;
            margin: 15px 0 25px 0;
            text-align: left;
        }

        .btn-cancel {
            background-color: var(--color-gray-border);
            color: var(--color-brown-dark);
            font-weight: 600;
            border: none;
            padding: 10px 20px;
        }
        .btn-cancel:hover { background-color: #b0b4b9; color: var(--color-brown-dark); }

        .btn-delete {
            background-color: #dc3545;
            color: white;
            font-weight: 600;
            border: none;
            padding: 10px 20px;
        }
        .btn-delete:hover { background-color: #bb2d3b; color: white; }

    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-auto">
            
            <div class="card card-confirm">
                <div class="card-header">
                    <h3><i class="bi bi-exclamation-triangle-fill"></i> Eliminar Proveedor</h3>
                </div>
                <div class="card-body">
                    <p class="lead mb-2">¿Estás seguro de que deseas eliminar a este proveedor?</p>
                    <p class="text-muted small">Esta acción podría afectar los insumos asociados.</p>

                    <!-- Detalles del ítem a borrar -->
                    <div class="info-box">
                        <strong>Empresa:</strong> <?= htmlspecialchars($datos_proveedor['nombre'] ?? 'Desconocido') ?><br>
                        <strong>RUC:</strong> <?= htmlspecialchars($datos_proveedor['ruc'] ?? 'N/A') ?><br>
                        <strong>Contacto:</strong> <?= htmlspecialchars($datos_proveedor['contacto_nombre'] ?? 'Sin contacto') ?><br>
                        <small class="text-muted mt-2 d-block">ID Sistema: #<?= $id ?></small>
                    </div>

                    <form method="POST" action="">
                        <div class="d-flex justify-content-center gap-3">
                            <a href="index.php" class="btn btn-cancel rounded-pill px-4">
                                Cancelar
                            </a>
                            <button type="submit" class="btn btn-delete rounded-pill px-4">
                                Sí, Eliminar
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>