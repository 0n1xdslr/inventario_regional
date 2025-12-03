<?php
// proveedores/editar.php - CON SIDEBAR FIJO Y ESTILO BISTRÓ
require_once '../api.php';

// 1. Validar ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];
$error = '';
$mensaje = '';

// 2. OBTENER DATOS ACTUALES (GET)
$datos_actuales = [];
$respuesta_get = llamarAPI('GET', '/proveedores/' . $id);

if ($respuesta_get['codigo'] == 200) {
    $datos_actuales = $respuesta_get['datos'];
} else {
    // Si no se encuentra, mostrar error o redirigir
    die("Error al cargar el proveedor. Código: " . $respuesta_get['codigo']);
}

// 3. PROCESAR FORMULARIO DE EDICIÓN (PUT)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Preparamos los datos para enviar
    // NOTA: Asegúrate de enviar todos los campos que tu DTO Java espera
    $datos_put = [
        'nombre' => $_POST['nombre'],
        'ruc' => $_POST['ruc'],
        'contacto_nombre' => $_POST['contacto_nombre'],
        'contacto_telefono' => $_POST['contacto_telefono'],
        'estado' => (int) $_POST['estado'],
        'idRestaurante' => (int) $_POST['idRestaurante']
    ];

    // Enviamos la petición PUT a la API
    $respuesta = llamarAPI('PUT', '/proveedores/' . $id, $datos_put);

    if ($respuesta['codigo'] == 200) {
        $mensaje = "¡Proveedor actualizado correctamente!";
        // Actualizamos la variable para ver los cambios reflejados al instante
        $datos_actuales = $respuesta['datos']; 
    } else {
        $error = "No se pudo actualizar (Código " . $respuesta['codigo'] . ")";
        
        if (isset($respuesta['datos']['message'])) {
             $error .= "<br><small>Detalle: " . htmlspecialchars($respuesta['datos']['message']) . "</small>";
        } elseif (isset($respuesta['datos']['error_raw'])) {
            $error .= "<br><small>Detalle: " . htmlspecialchars($respuesta['datos']['error_raw']) . "</small>";
        } elseif (isset($respuesta['error_curl']) && !empty($respuesta['error_curl'])) {
            $error .= "<br><small>cURL: " . $respuesta['error_curl'] . "</small>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Editar Proveedor - Sistema Inventario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Iconos de Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    
    <style>
        /* --- PALETA DE COLORES GLOBAL (BISTRÓ) --- */
        :root {
            --color-brown-dark: #3E2723;
            --color-brown-light: #4A3228;
            --color-terracotta: #C66C28;
            --color-terracotta-dark: #A0501A;
            --color-cream-light: #FFF8E7;
            --color-cream-dark: #F5E6D3;
            --color-gray-border: #D1D5DB;
        }

        body {
            background-color: var(--color-cream-light);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--color-brown-light);
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5 { font-family: Georgia, serif; font-weight: bold; }

        /* --- LAYOUT SIDEBAR --- */
        #wrapper { display: flex; width: 100%; min-height: 100vh; }

        #sidebar-wrapper {
            min-width: 260px; max-width: 260px;
            background-color: var(--color-brown-dark);
            color: #fff; display: flex; flex-direction: column; transition: all 0.3s;
        }

        .sidebar-heading {
            padding: 1.5rem 1.2rem; font-size: 1.4rem; font-family: Georgia, serif; font-weight: bold;
            text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1);
            background-color: rgba(0,0,0,0.1);
        }

        .list-group-item {
            background-color: transparent; border: none; color: rgba(255,255,255,0.8);
            padding: 15px 25px; font-weight: 500; border-left: 4px solid transparent; transition: all 0.2s;
        }
        .list-group-item:hover { background-color: rgba(255,255,255,0.05); color: #fff; padding-left: 30px; }
        
        .list-group-item.active-link {
            background-color: rgba(198, 108, 40, 0.15); color: var(--color-terracotta);
            border-left-color: var(--color-terracotta); font-weight: bold;
        }

        .sidebar-icon { margin-right: 10px; width: 20px; text-align: center; }
        .sidebar-footer { margin-top: auto; padding: 1rem; border-top: 1px solid rgba(255,255,255,0.1); }
        .btn-logout { color: rgba(255,255,255,0.6); text-decoration: none; display: block; padding: 10px; transition: color 0.2s; }
        .btn-logout:hover { color: #fff; }

        /* --- CONTENIDO --- */
        #page-content-wrapper { width: 100%; padding: 30px; background-color: var(--color-cream-light); }

        /* --- TARJETA --- */
        .card {
            background-color: white; border: none; border-left: 6px solid var(--color-terracotta);
            border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        .card-header {
            background-color: white; border-bottom: 2px solid var(--color-gray-border);
            padding: 1.5rem;
        }
        .card-header h2 {
            font-size: 1.5rem; color: var(--color-brown-dark); margin: 0;
        }

        /* --- FORMULARIOS --- */
        .form-label { color: var(--color-brown-dark); font-weight: 600; font-size: 0.9rem; margin-bottom: 0.3rem; }
        .form-control, .form-select {
            border: 1px solid var(--color-gray-border); border-radius: 6px; padding: 10px; color: var(--color-brown-dark);
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--color-terracotta);
            box-shadow: 0 0 0 0.25rem rgba(198, 108, 40, 0.25);
        }

        /* --- BOTONES --- */
        .btn-primary {
            background-color: var(--color-terracotta); border-color: var(--color-terracotta);
            color: white; font-weight: 600; padding: 10px 25px; border-radius: 6px;
        }
        .btn-primary:hover {
            background-color: var(--color-terracotta-dark); border-color: var(--color-terracotta-dark);
        }
        .btn-secondary {
            background-color: var(--color-gray-border); border-color: var(--color-gray-border);
            color: var(--color-brown-dark); font-weight: 600; padding: 10px 25px; border-radius: 6px;
        }
        .btn-secondary:hover { background-color: #b0b4b9; border-color: #b0b4b9; color: var(--color-brown-dark); }
        
        /* Alertas */
        .alert { border-radius: 8px; border: none; }
        .alert-success { background-color: #d4edda; color: #155724; border-left: 5px solid #28a745; }
        .alert-danger { background-color: #f8d7da; color: #721c24; border-left: 5px solid #dc3545; }
    </style>
</head>
<body>

<div class="d-flex" id="wrapper">

    <!-- SIDEBAR -->
    <div id="sidebar-wrapper">
        <div class="sidebar-heading">🏭 SISTEMA INV</div>
        <div class="list-group list-group-flush mt-3">
            <a href="../index.php" class="list-group-item list-group-item-action"><i class="bi bi-speedometer2 sidebar-icon"></i> Dashboard</a>
            <a href="../insumos/index.php" class="list-group-item list-group-item-action"><i class="bi bi-box-seam sidebar-icon"></i> Insumos</a>
            <!-- Activo en Proveedores -->
            <a href="index.php" class="list-group-item list-group-item-action active-link"><i class="bi bi-truck sidebar-icon"></i> Proveedores</a>
            <a href="../movimientos/index.php" class="list-group-item list-group-item-action"><i class="bi bi-arrow-left-right sidebar-icon"></i> Movimientos</a>
        </div>
        <div class="sidebar-footer">
            <a href="#" class="btn-logout"><i class="bi bi-box-arrow-left sidebar-icon"></i> Cerrar Sesión</a>
        </div>
    </div>

    <!-- CONTENIDO -->
    <div id="page-content-wrapper">
        <div class="container-fluid">
            
            <div class="row justify-content-center">
                <div class="col-md-9">
                    
                    <div class="card mt-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h2>Editar Proveedor</h2>
                            <span class="badge bg-light text-dark border">ID: <?= $id ?></span>
                        </div>
                        <div class="card-body p-4">

                            <?php if ($mensaje): ?>
                                <div class="alert alert-success mb-4">
                                    <?= $mensaje ?> <a href="index.php" class="alert-link fw-bold">Volver al listado</a>
                                </div>
                            <?php endif; ?>

                            <?php if ($error): ?>
                                <div class="alert alert-danger mb-4">
                                    <strong>Error:</strong> <?= $error ?>
                                </div>
                            <?php endif; ?>

                            <form method="POST" action="">
                                
                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <label class="form-label">Nombre Empresa / Razón Social</label>
                                        <input type="text" name="nombre" class="form-control" required 
                                               value="<?= htmlspecialchars($datos_actuales['nombre'] ?? '') ?>">
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <label class="form-label">RUC</label>
                                        <input type="text" name="ruc" class="form-control" required
                                               value="<?= htmlspecialchars($datos_actuales['ruc'] ?? '') ?>">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <label class="form-label">Nombre de Contacto</label>
                                        <input type="text" name="contacto_nombre" class="form-control"
                                               value="<?= htmlspecialchars($datos_actuales['contacto_nombre'] ?? '') ?>">
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <label class="form-label">Teléfono de Contacto</label>
                                        <input type="text" name="contacto_telefono" class="form-control"
                                               value="<?= htmlspecialchars($datos_actuales['contacto_telefono'] ?? '') ?>">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <label class="form-label">ID Restaurante</label>
                                        <input type="number" name="idRestaurante" class="form-control" required
                                               value="<?= htmlspecialchars($datos_actuales['idRestaurante'] ?? '1') ?>">
                                    </div>
                                    
                                    <div class="col-md-6 mb-4">
                                        <label class="form-label">Estado</label>
                                        <select name="estado" class="form-select">
                                            <?php $est = $datos_actuales['estado'] ?? 1; ?>
                                            <option value="1" <?= $est == 1 ? 'selected' : '' ?>>✅ Activo</option>
                                            <option value="0" <?= $est == 0 ? 'selected' : '' ?>>❌ Inactivo</option>
                                        </select>
                                    </div>
                                </div>

                                <hr class="my-4" style="color: var(--color-gray-border);">

                                <div class="d-flex justify-content-end gap-3">
                                    <a href="index.php" class="btn btn-secondary">Cancelar</a>
                                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>