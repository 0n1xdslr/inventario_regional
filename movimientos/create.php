<?php
// movimientos/create.php - REGISTRAR MOVIMIENTO CON COMBOS DINÁMICOS
require_once '../api.php';
$error = '';

// 1. CARGAR LISTAS PARA LOS COMBOBOXES
$lista_insumos = [];
$lista_proveedores = [];

// Obtener Insumos
$resp_insumos = llamarAPI('GET', '/insumos');
if ($resp_insumos['codigo'] == 200 && isset($resp_insumos['datos'])) {
    $lista_insumos = $resp_insumos['datos'];
}

// Obtener Proveedores
$resp_proveedores = llamarAPI('GET', '/proveedores');
if ($resp_proveedores['codigo'] == 200 && isset($resp_proveedores['datos'])) {
    $lista_proveedores = $resp_proveedores['datos'];
}

// 2. PROCESAR FORMULARIO
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $datos_post = [
        'tipo_movimiento' => $_POST['tipo_movimiento'], // Entrada, Salida, Ajuste
        'cantidad' => (float) $_POST['cantidad'],
        'motivo' => $_POST['motivo'],
        'idInsumo' => (int) $_POST['idInsumo'],
        'idUsuario' => (int) $_POST['idUsuario'], 
        // El proveedor solo se envía si no está vacío
        'idProveedor' => !empty($_POST['idProveedor']) ? (int) $_POST['idProveedor'] : null
    ];

    // Enviamos los datos a la API
    $respuesta = llamarAPI('POST', '/movimientos-inventario', $datos_post);

    if ($respuesta['codigo'] == 201 || $respuesta['codigo'] == 200) {
        header("Location: index.php?msg=creado");
        exit;
    } else {
        $error = "Error al guardar (Código " . $respuesta['codigo'] . ")";
        
        // Si el backend responde con mensaje, lo mostramos
        if (isset($respuesta['datos']['message'])) { 
             $error .= ": " . $respuesta['datos']['message'];
        } elseif (isset($respuesta['datos']['error_raw'])) {
            $error .= ": " . htmlspecialchars($respuesta['datos']['error_raw']);
        } elseif ($respuesta['codigo'] == 400) {
            $error .= "<br><strong>Posibles causas:</strong><ul>
                <li>Si es 'Entrada', el Proveedor es obligatorio.</li>
                <li>Stock insuficiente.</li>
            </ul>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Nuevo Movimiento - Sistema Inventario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    
    <style>
        /* --- ESTILO BISTRÓ --- */
        :root {
            --color-brown-dark: #3E2723;
            --color-brown-light: #4A3228;
            --color-terracotta: #C66C28;
            --color-terracotta-dark: #A0501A;
            --color-cream-light: #FFF8E7;
            --color-cream-dark: #F5E6D3;
            --color-gray-border: #D1D5DB;
        }
        body { background-color: var(--color-cream-light); font-family: 'Segoe UI', sans-serif; color: var(--color-brown-light); overflow-x: hidden; }
        
        /* Sidebar */
        #wrapper { display: flex; width: 100%; min-height: 100vh; }
        #sidebar-wrapper { min-width: 260px; max-width: 260px; background-color: var(--color-brown-dark); color: #fff; display: flex; flex-direction: column; }
        .sidebar-heading { padding: 1.5rem; text-align: center; font-family: Georgia, serif; font-weight: bold; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .list-group-item { background: transparent; border: none; color: rgba(255,255,255,0.8); padding: 15px 25px; transition: 0.2s; border-left: 4px solid transparent; }
        .list-group-item:hover { color: #fff; background: rgba(255,255,255,0.05); padding-left: 30px; }
        
        /* Link Activo (Movimientos) */
        .active-link { background: rgba(198, 108, 40, 0.15); color: var(--color-terracotta); border-left-color: var(--color-terracotta); font-weight: bold; }
        
        .sidebar-footer { margin-top: auto; padding: 1rem; border-top: 1px solid rgba(255,255,255,0.1); }
        .btn-logout { color: rgba(255,255,255,0.6); text-decoration: none; display: block; padding: 10px; }
        
        /* Contenido */
        #page-content-wrapper { width: 100%; padding: 30px; }
        
        /* Tarjeta Formulario */
        .card { border: none; border-left: 6px solid var(--color-terracotta); box-shadow: 0 4px 12px rgba(0,0,0,0.08); background: white; }
        .card-header { background: white; border-bottom: 1px solid var(--color-gray-border); padding: 1.5rem; font-family: Georgia, serif; font-weight: bold; color: var(--color-brown-dark); font-size: 1.5rem; }
        
        .form-label { font-weight: 600; color: var(--color-brown-dark); }
        .form-control, .form-select { border-color: var(--color-gray-border); color: var(--color-brown-dark); }
        .form-control:focus, .form-select:focus { border-color: var(--color-terracotta); box-shadow: 0 0 0 0.25rem rgba(198, 108, 40, 0.25); }

        .btn-success { background-color: var(--color-terracotta); border: none; padding: 10px 25px; font-weight: 600; }
        .btn-success:hover { background-color: var(--color-terracotta-dark); }
        .btn-secondary { background-color: var(--color-gray-border); border: none; color: var(--color-brown-dark); padding: 10px 25px; font-weight: 600; }
        .btn-secondary:hover { background-color: #b0b4b9; color: var(--color-brown-dark); }
    </style>
</head>
<body>

<div class="d-flex" id="wrapper">
    <!-- Sidebar -->
    <div id="sidebar-wrapper">
        <div class="sidebar-heading">🏭 SISTEMA INV</div>
        <div class="list-group list-group-flush mt-3">
            <a href="../index.php" class="list-group-item list-group-item-action"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
            <a href="../insumos/index.php" class="list-group-item list-group-item-action"><i class="bi bi-box-seam me-2"></i> Insumos</a>
            <a href="../proveedores/index.php" class="list-group-item list-group-item-action"><i class="bi bi-truck me-2"></i> Proveedores</a>
            <a href="index.php" class="list-group-item list-group-item-action active-link"><i class="bi bi-arrow-left-right me-2"></i> Movimientos</a>
        </div>
        <div class="sidebar-footer"><a href="#" class="btn-logout"><i class="bi bi-box-arrow-left me-2"></i> Cerrar Sesión</a></div>
    </div>

    <!-- Contenido -->
    <div id="page-content-wrapper">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-md-9">
                    <div class="card mt-4">
                        <div class="card-header">Registrar Movimiento</div>
                        <div class="card-body p-4">
                            
                            <?php if ($error): ?>
                                <div class="alert alert-danger mb-4">
                                    <strong>Error:</strong> <?= $error ?>
                                </div>
                            <?php endif; ?>

                            <form method="POST">
                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <label class="form-label">Tipo de Movimiento</label>
                                        <!-- Agregamos ID para controlarlo con JS -->
                                        <select name="tipo_movimiento" id="tipo_movimiento" class="form-select" required onchange="toggleProveedor()">
                                            <option value="">Seleccione...</option>
                                            <option value="Entrada">Entrada (Compra/Recepción)</option>
                                            <option value="Salida">Salida (Consumo/Venta)</option>
                                            <option value="Ajuste">Ajuste (Corrección)</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <label class="form-label">Insumo</label>
                                        <!-- CAMBIO: Combobox dinámico de Insumos -->
                                        <select name="idInsumo" class="form-select" required>
                                            <option value="">Seleccione un Insumo...</option>
                                            <?php foreach($lista_insumos as $insumo): ?>
                                                <option value="<?= $insumo['id_insumo'] ?>">
                                                    <?= htmlspecialchars($insumo['nombre']) ?> 
                                                    (Stock: <?= $insumo['stock_actual'] ?> <?= $insumo['unidad_medida'] ?>)
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <label class="form-label">Cantidad</label>
                                        <input type="number" step="0.01" name="cantidad" class="form-control" required placeholder="0.00">
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <label class="form-label">Motivo / Descripción</label>
                                        <input type="text" name="motivo" class="form-control" placeholder="Ej: Compra semanal, merma, etc.">
                                    </div>
                                </div>

                                <div class="row bg-white p-3 rounded mb-4 border" style="border-color: var(--color-gray-border) !important;">
                                    <div class="col-md-6 mb-2">
                                        <label class="form-label text-muted small" id="lblProveedor">Proveedor (Opcional)</label>
                                        <!-- CAMBIO: Combobox dinámico de Proveedores -->
                                        <select name="idProveedor" id="idProveedor" class="form-select">
                                            <option value="">Sin proveedor / No aplica</option>
                                            <?php foreach($lista_proveedores as $prov): ?>
                                                <option value="<?= $prov['id_proveedor'] ?>">
                                                    <?= htmlspecialchars($prov['nombre']) ?> 
                                                    (<?= $prov['ruc'] ?>)
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <label class="form-label text-muted small">ID Usuario Responsable</label>
                                        <input type="number" name="idUsuario" class="form-control" required value="1">
                                        <div class="form-text">Debe existir un usuario con ID 1.</div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end gap-2">
                                    <a href="index.php" class="btn btn-secondary">Cancelar</a>
                                    <button type="submit" class="btn btn-success">Registrar Movimiento</button>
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
<script>
    // Script simple para obligar a poner proveedor si es 'Entrada'
    function toggleProveedor() {
        var tipo = document.getElementById("tipo_movimiento").value;
        var inputProv = document.getElementById("idProveedor");
        var labelProv = document.getElementById("lblProveedor");

        if (tipo === "Entrada") {
            inputProv.required = true;
            labelProv.innerHTML = "Proveedor (Obligatorio para Entrada) <span class='text-danger'>*</span>";
        } else {
            inputProv.required = false;
            labelProv.innerHTML = "Proveedor (Opcional)";
        }
    }
</script>
</body>
</html>