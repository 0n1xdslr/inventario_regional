<?php
// insumos/index.php - LÓGICA ORIGINAL + DISEÑO BISTRÓ & SIDEBAR
require_once '../api.php';

// Obtener insumos de la API
$resultado = llamarAPI('GET', '/insumos');

$insumos = [];
$error_msg = "";

// VERIFICACIÓN: Si el código es 200 y los datos son una lista
if ($resultado['codigo'] == 200 && isset($resultado['datos']) && is_array($resultado['datos'])) {
    $insumos = $resultado['datos'];
} else {
    // Preparamos el mensaje de error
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
    <title>Insumos - Sistema Inventario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Iconos de Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    
    <style>
        /* --- PALETA DE COLORES GLOBAL (BISTRÓ) --- */
        :root {
            --color-brown-dark: #3E2723;       /* Sidebar y Encabezados */
            --color-brown-light: #4A3228;      /* Texto normal */
            --color-terracotta: #C66C28;       /* Acciones / Hover Activo */
            --color-terracotta-dark: #A0501A;  /* Hover botones */
            --color-cream-light: #FFF8E7;      /* Fondo página */
            --color-cream-dark: #F5E6D3;       /* Detalles */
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
        #wrapper {
            display: flex;
            width: 100%;
            min-height: 100vh;
        }

        /* Estilos del Sidebar */
        #sidebar-wrapper {
            min-width: 260px;
            max-width: 260px;
            background-color: var(--color-brown-dark);
            color: #fff;
            display: flex;
            flex-direction: column;
            transition: all 0.3s;
        }

        .sidebar-heading {
            padding: 1.5rem 1.2rem;
            font-size: 1.4rem;
            font-family: Georgia, serif;
            font-weight: bold;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            background-color: rgba(0,0,0,0.1);
        }

        .list-group-item {
            background-color: transparent;
            border: none;
            color: rgba(255,255,255,0.8);
            padding: 15px 25px;
            font-weight: 500;
            letter-spacing: 0.5px;
            border-left: 4px solid transparent;
            transition: all 0.2s;
        }

        .list-group-item:hover {
            background-color: rgba(255,255,255,0.05);
            color: #fff;
            padding-left: 30px;
        }

        /* Link Activo */
        .list-group-item.active-link {
            background-color: rgba(198, 108, 40, 0.15);
            color: var(--color-terracotta);
            border-left-color: var(--color-terracotta);
            font-weight: bold;
        }

        .sidebar-icon {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        .sidebar-footer {
            margin-top: auto;
            padding: 1rem;
            border-top: 1px solid rgba(255,255,255,0.1);
        }
        
        .btn-logout {
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            display: block;
            padding: 10px;
            transition: color 0.2s;
        }
        .btn-logout:hover { color: #fff; }

        /* --- CONTENIDO --- */
        #page-content-wrapper {
            width: 100%;
            padding: 30px;
            background-color: var(--color-cream-light);
        }

        /* --- BOTONES Y TABLA --- */
        .btn-success {
            background-color: var(--color-terracotta);
            border-color: var(--color-terracotta);
            font-weight: 600;
        }
        .btn-success:hover {
            background-color: var(--color-terracotta-dark);
            border-color: var(--color-terracotta-dark);
        }
        .btn-primary {
            background-color: var(--color-brown-light);
            border-color: var(--color-brown-light);
        }
        .btn-primary:hover { background-color: var(--color-brown-dark); }

        .card-table {
            border: none;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            overflow: hidden;
            background-color: white;
        }
        
        .table { margin-bottom: 0; }
        
        .table thead th {
            background-color: var(--color-brown-dark);
            color: white;
            font-family: Georgia, serif;
            font-weight: normal;
            border: none;
            padding: 15px;
        }
        
        /* Filas alternadas estilo Zebra */
        .table-striped > tbody > tr:nth-of-type(odd) > * {
            background-color: white; 
            color: var(--color-brown-light);
        }
        .table-striped > tbody > tr:nth-of-type(even) > * {
            background-color: var(--color-cream-light); 
            color: var(--color-brown-light);
        }
        
        .table td {
            padding: 12px 15px;
            vertical-align: middle;
            border-color: var(--color-gray-border);
        }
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
            <!-- Nota: ../index.php para volver a la raíz -->
            <a href="../index.php" class="list-group-item list-group-item-action">
                <i class="bi bi-speedometer2 sidebar-icon"></i> Dashboard
            </a>
            <!-- Este link está ACTIVO -->
            <a href="index.php" class="list-group-item list-group-item-action active-link">
                <i class="bi bi-box-seam sidebar-icon"></i> Insumos
            </a>
            <a href="../proveedores/index.php" class="list-group-item list-group-item-action">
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
            
            <!-- Encabezado de la Sección -->
            <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2" style="border-color: var(--color-cream-dark) !important;">
                <div>
                    <h2 class="m-0" style="color: var(--color-brown-dark);">Gestión de Insumos</h2>
                    <p class="text-muted m-0">Inventario actual y control de existencias</p>
                </div>
                <a href="create.php" class="btn btn-success">
                    <i class="bi bi-plus-lg"></i> + Nuevo
                </a>
            </div>

            <!-- MOSTRAR ERROR SI EXISTE (Tu lógica original) -->
            <?php if (!empty($error_msg)): ?>
                <div class="alert alert-danger shadow-sm">
                    <h4>Algo salió mal</h4>
                    <p><strong>Detalle:</strong></p>
                    <pre style="max-height: 200px; overflow-y: auto; background: #fff; padding: 10px; font-size: 0.8rem;"><?php 
                        print_r($resultado['datos']); 
                    ?></pre>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['msg'])): ?>
                <div class="alert alert-success shadow-sm">Operación exitosa!</div>
            <?php endif; ?>
            
            <!-- Tabla de Datos -->
            <div class="card card-table">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Stock</th>
                            <th>Unidad</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($insumos) && !isset($insumos['error_raw'])): ?>
                            <?php foreach ($insumos as $insumo): ?>
                            <tr>
                                <!-- Usamos ?? '' para evitar errores si falta algún campo -->
                                <td class="fw-bold text-muted"><?= $insumo['id_insumo'] ?? 'N/A' ?></td>
                                <td class="fw-bold"><?= htmlspecialchars($insumo['nombre'] ?? 'Sin nombre') ?></td>
                                <td>
                                    <!-- Badge de stock: Rojo si es bajo, Gris normal -->
                                    <?php 
                                        $stock = $insumo['stock_actual'] ?? 0;
                                        $min = $insumo['stock_minimo'] ?? 0;
                                        // Si el stock es menor o igual al mínimo, lo ponemos rojo
                                        $bgClass = ($stock <= $min) ? 'bg-danger text-white' : 'bg-light text-dark border';
                                    ?>
                                    <span class="badge <?= $bgClass ?>">
                                        <?= $stock ?>
                                    </span>
                                </td>
                                <td><?= $insumo['unidad_medida'] ?? '' ?></td>
                                <td class="text-center">
                                    <?php if(isset($insumo['id_insumo'])): ?>
                                    <a href="editar.php?id=<?= $insumo['id_insumo'] ?>" class="btn btn-sm btn-primary">
                                        <i class="bi bi-pencil"></i> Editar
                                    </a>
                                    <a href="eliminar.php?id=<?= $insumo['id_insumo'] ?>" 
                                       class="btn btn-sm btn-danger"
                                        <i class="bi bi-trash"></i> Eliminar
                                    </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <h5 class="text-muted">No hay datos para mostrar</h5>
                                    <?php if(empty($error_msg)): ?>
                                        <a href="create.php" class="btn btn-success mt-2">Crear el primero</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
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