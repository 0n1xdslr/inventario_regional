<?php
require_once '../api.php';

// Obtener proveedores
$resultado = llamarAPI('GET', '/proveedores');
$proveedores = [];
$error_msg = "";

if ($resultado['codigo'] == 200 && isset($resultado['datos']) && is_array($resultado['datos'])) {
    $proveedores = $resultado['datos'];
} else {
    $error_msg = "Error " . $resultado['codigo'];
    if (isset($resultado['datos']['error_raw'])) {
        $error_msg .= ": " . htmlspecialchars($resultado['datos']['error_raw']);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Proveedores - Sistema Inventario</title>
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
        .btn-primary { background-color: var(--color-brown-light); border-color: var(--color-brown-light); }
        .btn-primary:hover { background-color: var(--color-brown-dark); }
        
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
            <a href="index.php" class="list-group-item list-group-item-action active-link"><i class="bi bi-truck me-2"></i> Proveedores</a>
            <a href="../movimientos/index.php" class="list-group-item list-group-item-action"><i class="bi bi-arrow-left-right me-2"></i> Movimientos</a>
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
                    <h2 class="m-0" style="color: var(--color-brown-dark);">Gestión de Proveedores</h2>
                    <p class="text-muted m-0">Administración de empresas y contactos</p>
                </div>
                <a href="create.php" class="btn btn-success"><i class="bi bi-plus-lg"></i> + Nuevo</a>
            </div>

            <?php if (!empty($error_msg)): ?>
                <div class="alert alert-danger shadow-sm">
                    <h4>Error al cargar datos</h4>
                    <small><?= $error_msg ?></small>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['msg'])): ?>
                <div class="alert alert-success shadow-sm">Operación exitosa!</div>
            <?php endif; ?>

            <div class="card card-table">
                <table class="table table-striped table-hover mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Empresa</th>
                            <th>RUC</th>
                            <th>Contacto</th>
                            <th>Teléfono</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($proveedores)): ?>
                            <?php foreach ($proveedores as $prov): ?>
                            <tr>
                                <td class="fw-bold text-muted">#<?= $prov['id_proveedor'] ?? '?' ?></td>
                                <td class="fw-bold"><?= htmlspecialchars($prov['nombre'] ?? 'Sin nombre') ?></td>
                                <td><span class="badge bg-light text-dark border"><?= $prov['ruc'] ?? 'N/A' ?></span></td>
                                <td><?= htmlspecialchars($prov['contacto_nombre'] ?? '') ?></td>
                                <td><?= htmlspecialchars($prov['contacto_telefono'] ?? '') ?></td>
                                <td class="text-center">
                                    <a href="editar.php?id=<?= $prov['id_proveedor'] ?>" class="btn btn-sm btn-primary"><i class="bi bi-pencil"></i></a>
                                    <a href="eliminar.php?id=<?= $prov['id_proveedor'] ?>" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="6" class="text-center py-5 text-muted">No hay proveedores registrados</td></tr>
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