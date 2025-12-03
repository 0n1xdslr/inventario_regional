<?php
// includes/navigation.php - Navegación principal
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="../index.php">
            <i class="bi bi-building"></i> <?php echo APP_NAME; ?>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="../index.php">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        <i class="bi bi-box-seam"></i> Insumos
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="../insumos/index.php">Listado</a></li>
                        <li><a class="dropdown-item" href="../insumos/create.php">Nuevo Insumo</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="../insumos/index.php?filter=low_stock">Stock Bajo</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../proveedores/index.php">
                        <i class="bi bi-truck"></i> Proveedores
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        <i class="bi bi-arrow-left-right"></i> Movimientos
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="../movimientos/index.php">Todos</a></li>
                        <li><a class="dropdown-item" href="../movimientos/index.php?tipo=ENTRADA">Entradas</a></li>
                        <li><a class="dropdown-item" href="../movimientos/index.php?tipo=SALIDA">Salidas</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="../movimientos/create.php">Nuevo Movimiento</a></li>
                    </ul>
                </li>
            </ul>
            <span class="navbar-text">
                <i class="bi bi-calendar-date"></i> <?php echo date('d/m/Y'); ?>
            </span>
        </div>
    </div>
</nav>