<?php
// proveedores/create.php - CON SIDEBAR FIJO Y ESTILO BISTRÓ
require_once '../api.php';

$error = '';
$datos_post = [];

// Procesar el formulario cuando se envía
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Recolectamos los datos del formulario
    $datos_post = [
        'nombre' => $_POST['nombre'],
        'ruc' => $_POST['ruc'],
        'contacto_nombre' => $_POST['contacto_nombre'],
        'contacto_telefono' => $_POST['contacto_telefono'],
        'estado' => 1, // Por defecto activo al crear
        'idRestaurante' => (int) $_POST['idRestaurante'] // IMPORTANTE: idRestaurante (CamelCase) como en tu DTO Java
    ];

    // Enviamos los datos a la API (POST)
    $respuesta = llamarAPI('POST', '/proveedores', $datos_post);

    // Verificamos si se creó correctamente (201 Created o 200 OK)
    if ($respuesta['codigo'] == 201 || $respuesta['codigo'] == 200) {
        // Redirigir al index con mensaje de éxito
        header("Location: index.php?msg=creado");
        exit;
    } else {
        // Si falló, preparamos el mensaje de error
        $error = "No se pudo guardar el proveedor (Código " . $respuesta['codigo'] . ")";
        
        // Si Spring envió un mensaje de error detallado (JSON), lo mostramos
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
    <title>Nuevo Proveedor - Sistema Inventario</title>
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

        h1, h2, h3, h4, h5 {
            font-family: Georgia, serif;
            font-weight: bold;
        }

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

        /* --- TARJETA DE FORMULARIO --- */
        .card {
            background-color: white; border: none; border-left: 6px solid var(--color-terracotta);
            border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        .card-header {
            background-color: white; border-bottom: 2px solid var(--color-gray-border);
            padding: 1.5rem; font-size: 1.5rem; color: var(--color-brown-dark); font-family: Georgia, serif; font-weight: bold;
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
        .btn-success {
            background-color: var(--color-terracotta); border-color: var(--color-terracotta);
            color: white; font-weight: 600; padding: 10px 25px; border-radius: 6px;
        }
        .btn-success:hover {
            background-color: var(--color-terracotta-dark); border-color: var(--color-terracotta-dark);
        }
        .btn-secondary {
            background-color: var(--color-gray-border); border-color: var(--color-gray-border);
            color: var(--color-brown-dark); font-weight: 600; padding: 10px 25px; border-radius: 6px;
        }
        .btn-secondary:hover { background-color: #b0b4b9; border-color: #b0b4b9; color: var(--color-brown-dark); }
    </style>
</head>
<body>

<div class="d-flex" id="wrapper">

    <!-- SIDEBAR (Menú Lateral Fijo) -->
    <div id="sidebar-wrapper">
        <div class="sidebar-heading">
            🏭 SISTEMA INV
        </div>
        <div class="list-group list-group-flush mt-3">
            <a href="../index.php" class="list-group-item list-group-item-action">
                <i class="bi bi-speedometer2 sidebar-icon"></i> Dashboard
            </a>
            <a href="../insumos/index.php" class="list-group-item list-group-item-action">
                <i class="bi bi-box-seam sidebar-icon"></i> Insumos
            </a>
            <!-- Activo en Proveedores -->
            <a href="index.php" class="list-group-item list-group-item-action active-link">
                <i class="bi bi-truck sidebar-icon"></i> Proveedores
            </a>
            <a href="../movimientos/index.php" class="list-group-item list-group-item-action">
                <i class="bi bi-arrow-left-right sidebar-icon"></i> Movimientos
            </a>
        </div>
        
        <div class="sidebar-footer">
            <a href="#" class="btn-logout">
                <i class="bi bi-box-arrow-left sidebar-icon"></i> Cerrar Sesión
            </a>
        </div>
    </div>

    <!-- CONTENIDO DE LA PÁGINA -->
    <div id="page-content-wrapper">
        <div class="container-fluid">
            
            <div class="row justify-content-center">
                <div class="col-md-9">
                    
                    <div class="card mt-4">
                        <div class="card-header">
                            Registrar Nuevo Proveedor
                        </div>
                        <div class="card-body p-4">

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
                                               value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>"
                                               placeholder="Ej: Distribuidora Los Andes S.A.C.">
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <label class="form-label">RUC</label>
                                        <input type="text" name="ruc" class="form-control" required
                                               value="<?= htmlspecialchars($_POST['ruc'] ?? '') ?>"
                                               placeholder="11 o 20 dígitos">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <label class="form-label">Nombre de Contacto</label>
                                        <input type="text" name="contacto_nombre" class="form-control"
                                               value="<?= htmlspecialchars($_POST['contacto_nombre'] ?? '') ?>"
                                               placeholder="Ej: Juan Pérez">
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <label class="form-label">Teléfono de Contacto</label>
                                        <input type="text" name="contacto_telefono" class="form-control"
                                               value="<?= htmlspecialchars($_POST['contacto_telefono'] ?? '') ?>"
                                               placeholder="Ej: 999-888-777">
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">ID Restaurante</label>
                                    <input type="number" name="idRestaurante" class="form-control" required placeholder="Ej: 1"
                                           value="<?= htmlspecialchars($_POST['idRestaurante'] ?? '1') ?>">
                                    <div class="form-text mt-1">Ingresa el ID del restaurante asociado.</div>
                                </div>

                                <hr class="my-4" style="color: var(--color-gray-border);">

                                <div class="d-flex justify-content-end gap-3">
                                    <a href="index.php" class="btn btn-secondary">Cancelar</a>
                                    <button type="submit" class="btn btn-success">Guardar Proveedor</button>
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