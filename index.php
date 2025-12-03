<?php
// index.php - PANEL PRINCIPAL CON SIDEBAR ESTILO BISTRÓ
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sistema de Inventario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Iconos de Bootstrap (opcional, pero recomendados para el sidebar) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    
    <style>
        /* --- PALETA DE COLORES GLOBAL --- */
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
            overflow-x: hidden; /* Evitar scroll horizontal */
        }

        /* --- LAYOUT SIDEBAR --- */
        #wrapper {
            display: flex;
            width: 100%;
            min-height: 100vh; /* Ocupar toda la altura */
        }

        /* Estilos del Sidebar */
        #sidebar-wrapper {
            min-width: 260px;
            max-width: 260px;
            background-color: var(--color-brown-dark);
            color: #fff;
            transition: all 0.3s;
            display: flex;
            flex-direction: column;
        }

        /* Logo / Título en Sidebar */
        .sidebar-heading {
            padding: 1.5rem 1.2rem;
            font-size: 1.4rem;
            font-family: Georgia, serif;
            font-weight: bold;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            background-color: rgba(0,0,0,0.1); /* Un poco más oscuro */
        }

        /* Links del Sidebar */
        .list-group-item {
            background-color: transparent;
            border: none;
            color: rgba(255,255,255,0.8);
            padding: 15px 25px;
            font-weight: 500;
            letter-spacing: 0.5px;
            border-left: 4px solid transparent; /* Para efecto activo */
            transition: all 0.2s;
        }

        .list-group-item:hover {
            background-color: rgba(255,255,255,0.05);
            color: #fff;
            padding-left: 30px; /* Pequeño desplazamiento al hacer hover */
        }

        /* Link Activo (Simulado o real) */
        .list-group-item.active-link {
            background-color: rgba(198, 108, 40, 0.15); /* Terracota transparente */
            color: var(--color-terracotta);
            border-left-color: var(--color-terracotta);
            font-weight: bold;
        }

        .sidebar-icon {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        /* Footer del Sidebar (Cerrar sesión) */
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
        .btn-logout:hover {
            color: #fff;
        }

        /* --- CONTENIDO PRINCIPAL --- */
        #page-content-wrapper {
            width: 100%;
            padding: 30px;
            background-color: var(--color-cream-light);
        }

        /* --- ESTILOS GENERALES (Mismos de antes) --- */
        h1, h2, h5 {
            font-family: Georgia, serif;
            font-weight: bold;
            color: var(--color-brown-dark);
        }

        .hero-section {
            margin-bottom: 2.5rem;
            border-bottom: 2px solid var(--color-cream-dark);
            padding-bottom: 1rem;
        }

        /* --- TARJETAS DE ACCESO RÁPIDO --- */
        .card {
            background-color: white;
            border: none;
            border-left: 6px solid var(--color-terracotta);
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.15);
        }

        .card-body {
            padding: 2rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .icon-large {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: var(--color-brown-light);
        }

        .btn-module {
            background-color: var(--color-terracotta);
            border: none;
            color: white;
            padding: 10px 30px;
            border-radius: 6px;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            width: 100%;
            transition: background 0.3s;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }
        .btn-module:hover {
            background-color: var(--color-terracotta-dark);
            color: white;
        }

        /* Colores específicos para botones */
        .btn-insumos { background-color: var(--color-terracotta); }
        .btn-proveedores { background-color: #795548; }
        .btn-movimientos { background-color: #8D6E63; }
        
        .btn-insumos:hover { background-color: var(--color-terracotta-dark); }
        .btn-proveedores:hover { background-color: #5D4037; }
        .btn-movimientos:hover { background-color: #6D4C41; }

    </style>
</head>
<body>

<div class="d-flex" id="wrapper">

    <!-- SIDEBAR (Barra Lateral) -->
    <div id="sidebar-wrapper">
        <div class="sidebar-heading">
            🏭 SISTEMA INV
        </div>
        <div class="list-group list-group-flush mt-3">
            <a href="index.php" class="list-group-item list-group-item-action active-link">
                <i class="bi bi-speedometer2 sidebar-icon"></i> Dashboard
            </a>
            <a href="insumos/index.php" class="list-group-item list-group-item-action">
                <i class="bi bi-box-seam sidebar-icon"></i> Insumos
            </a>
            <a href="proveedores/index.php" class="list-group-item list-group-item-action">
                <i class="bi bi-truck sidebar-icon"></i> Proveedores
            </a>
            <a href="movimientos/index.php" class="list-group-item list-group-item-action">
                <i class="bi bi-arrow-left-right sidebar-icon"></i> Movimientos
            </a>
        </div>
        
        <div class="sidebar-footer">
            <a href="#" class="btn-logout">
                <i class="bi bi-box-arrow-left sidebar-icon"></i> Cerrar Sesión
            </a>
        </div>
    </div>
    <!-- /#sidebar-wrapper -->

    <!-- CONTENIDO DE LA PÁGINA -->
    <div id="page-content-wrapper">
        
        <div class="container-fluid">
            
            <div class="hero-section d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="m-0">Bienvenido al Sistema</h1>
                    <p class="text-muted m-0">Panel de Control General</p>
                </div>
                <!-- Pequeño perfil o fecha si quisieras -->
                <div class="text-end text-muted">
                    <small><?php echo date('d/m/Y'); ?></small>
                </div>
            </div>

            <!-- TARJETAS DE ACCESO RÁPIDO (GRID) -->
            <div class="row g-4">
                
                <!-- Módulo Insumos -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <i class="bi bi-box-seam icon-large"></i>
                            <h5>Insumos</h5>
                            <p class="text-muted small mb-4 text-center">Gestión de inventario y control de stock mínimo.</p>
                            <a href="insumos/index.php" class="btn btn-module btn-insumos">Gestionar</a>
                        </div>
                    </div>
                </div>

                <!-- Módulo Proveedores -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <i class="bi bi-truck icon-large"></i>
                            <h5>Proveedores</h5>
                            <p class="text-muted small mb-4 text-center">Administración de proveedores y compras.</p>
                            <a href="proveedores/index.php" class="btn btn-module btn-proveedores">Gestionar</a>
                        </div>
                    </div>
                </div>

                <!-- Módulo Movimientos -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <i class="bi bi-arrow-left-right icon-large"></i>
                            <h5>Movimientos</h5>
                            <p class="text-muted small mb-4 text-center">Historial de entradas y salidas de almacén.</p>
                            <a href="movimientos/index.php" class="btn btn-module btn-movimientos">Gestionar</a>
                        </div>
                    </div>
                </div>

                <!-- Puedes agregar más módulos aquí -->

            </div>
        </div>
    </div>
    <!-- /#page-content-wrapper -->

</div>
<!-- /#wrapper -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>