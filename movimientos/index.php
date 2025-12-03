<?php
// movimientos/index.php - HISTORIAL INMUTABLE CON DISEÑO BISTRÓ
require_once '../api.php';

// Obtener movimientos de la API
// Asegúrate de que la ruta en Spring Boot sea /regional/movimientos-inventario
$resultado = llamarAPI('GET', '/movimientos-inventario');

$movimientos = [];
$error_msg = "";

if ($resultado['codigo'] == 200 && isset($resultado['datos']) && is_array($resultado['datos'])) {
    $movimientos = $resultado['datos'];
} else {
    $error_msg = "Error " . $resultado['codigo'];
    if (isset($resultado['datos']['error_raw'])) {
        $error_msg .= ": " . htmlspecialchars($resultado['datos']['error_raw']);
    } elseif (isset($resultado['error_curl']) && !empty($resultado['error_curl'])) {
        $error_msg .= ": " . $resultado['error_curl'];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Movimientos - Sistema Inventario</title>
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
        h1, h2, h3 { font-family: Georgia, serif; font-weight: bold; }

        /* Sidebar */
        #wrapper { display: flex; width: 100%; min-height: 100vh; }
        #sidebar-wrapper { min-width: 260px; max-width: 260px; background-color: var(--color-brown-dark); color: #fff; display: flex; flex-direction: column; }
        .sidebar-heading { padding: 1.5rem; text-align: center; font-family: Georgia, serif; font-weight: bold; background: rgba(0,0,0,0.1); border-bottom: 1px solid rgba(255,255,255,0.1); }
        .list-group-item { background: transparent; border: none; color: rgba(255,255,255,0.8); padding: 15px 25px; transition: 0.2s; border-left: 4px solid transparent; }
        .list-group-item:hover { color: #fff; background: rgba(255,255,255,0.05); padding-left: 30px; }
        .active-link { background: rgba(198, 108, 40, 0.15); color: var(--color-terracotta); border-left-color: var(--color-terracotta); font-weight: bold; }
        .sidebar-footer { margin-top: auto; padding: 1rem; border-top: 1px solid rgba(255,255,255,0.1); }
        .btn-logout { color: rgba(255,255,255,0.6); text-decoration: none; display: block; padding: 10px; }
        .btn-logout:hover { color: #fff; }

        /* Contenido */
        #page-content-wrapper { width: 100%; padding: 30px; }
        .btn-success { background-color: var(--color-terracotta); border-color: var(--color-terracotta); font-weight: 600; }
        .btn-success:hover { background-color: var(--color-terracotta-dark); border-color: var(--color-terracotta-dark); }
        
        /* Tabla */
        .card-table { border: none; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); overflow: hidden; background: white; }
        .table thead th { background-color: var(--color-brown-dark); color: white; font-family: Georgia, serif; font-weight: normal; border: none; padding: 15px; }
        .table-striped > tbody > tr:nth-of-type(odd) > * { background-color: white; color: var(--color-brown-light); }
        .table-striped > tbody > tr:nth-of-type(even) > * { background-color: var(--color-cream-light); color: var(--color-brown-light); }
        .table td { padding: 12px 15px; vertical-align: middle; border-color: var(--color-gray-border); }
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
        <div class="sidebar-footer">
            <a href="#" class="btn-logout"><i class="bi bi-box-arrow-left me-2"></i> Cerrar Sesión</a>
        </div>
    </div>

    <!-- Contenido -->
    <div id="page-content-wrapper">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2" style="border-color: var(--color-cream-dark) !important;">
                <div>
                    <h2 class="m-0" style="color: var(--color-brown-dark);">Kardex / Movimientos</h2>
                    <p class="text-muted m-0">Historial de auditoría (Entradas y Salidas)</p>
                </div>
                <a href="create.php" class="btn btn-success"><i class="bi bi-plus-lg"></i> Registrar Movimiento</a>
            </div>

            <?php if (!empty($error_msg)): ?>
                <div class="alert alert-danger shadow-sm">
                    <h4>Error al cargar datos</h4>
                    <small><?= $error_msg ?></small>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['msg'])): ?>
                <div class="alert alert-success shadow-sm">Operación registrada con éxito!</div>
            <?php endif; ?>

            <div class="card card-table">
                <table class="table table-striped table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#ID</th>
                            <th>Fecha</th>
                            <th>Tipo</th>
                            <th>Insumo (ID)</th>
                            <th>Cantidad</th>
                            <th>Motivo</th>
                            <th>Usuario</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($movimientos)): ?>
                            <?php foreach ($movimientos as $mov): ?>
                            <tr>
                                <td class="fw-bold text-muted"><?= $mov['id_movimiento'] ?? '?' ?></td>
                                
                                <td>
                                    <?php 
                                        // Formatear fecha bonita
                                        $fecha = $mov['fecha_movimiento'] ?? '';
                                        echo $fecha ? date('d/m/Y H:i', strtotime($fecha)) : '---';
                                    ?>
                                </td>
                                
                                <td>
                                    <?php 
                                        $tipo = $mov['tipo_movimiento'] ?? 'Desconocido';
                                        $badgeClass = 'bg-secondary';
                                        if ($tipo == 'Entrada') $badgeClass = 'bg-success';
                                        if ($tipo == 'Salida') $badgeClass = 'bg-danger';
                                        if ($tipo == 'Ajuste') $badgeClass = 'bg-warning text-dark';
                                    ?>
                                    <span class="badge <?= $badgeClass ?>"><?= $tipo ?></span>
                                </td>

                                <td class="fw-bold">
                                    Insumo #<?= $mov['idInsumo'] ?? '?' ?>
                                    <?php if(isset($mov['idProveedor'])): ?>
                                        <br><small class="text-muted">Prov: #<?= $mov['idProveedor'] ?></small>
                                    <?php endif; ?>
                                </td>

                                <td style="font-size: 1.1rem;">
                                    <?php if ($tipo == 'Entrada'): ?>
                                        <span class="text-success fw-bold">+<?= $mov['cantidad'] ?></span>
                                    <?php else: ?>
                                        <span class="text-danger fw-bold">-<?= $mov['cantidad'] ?></span>
                                    <?php endif; ?>
                                </td>

                                <td><?= htmlspecialchars($mov['motivo'] ?? '') ?></td>
                                <td><i class="bi bi-person"></i> ID: <?= $mov['idUsuario'] ?? '?' ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="7" class="text-center py-5 text-muted">No hay movimientos registrados</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>