<?php
require_once '../api.php';

// 1. Validar que tengamos un ID
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];
$error = '';
$mensaje = '';

// 2. OBTENER DATOS ACTUALES (Para llenar el formulario)
$datos_actuales = [];
$respuesta_get = llamarAPI('GET', '/insumos/' . $id);

if ($respuesta_get['codigo'] == 200) {
    $datos_actuales = $respuesta_get['datos'];
} else {
    // Si no encuentra el insumo, redirigir o mostrar error
    die("Error al cargar el insumo. Código: " . $respuesta_get['codigo']);
}

// 3. PROCESAR EL FORMULARIO DE EDICIÓN (PUT)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $datos_put = [
        'nombre' => $_POST['nombre'],
        'descripcion' => $_POST['descripcion'],
        'stock_actual' => (float) $_POST['stock_actual'],
        'stock_minimo' => (float) $_POST['stock_minimo'],
        'unidad_medida' => $_POST['unidad_medida'],
        'fecha_vencimiento' => $_POST['fecha_vencimiento'],
        // Aquí permitimos editar el estado si quisieras, o lo mantenemos
        'estado' => (int) $_POST['estado'], 
        'idSucursal' => (int) $_POST['idSucursal']
    ];

    // Enviamos los datos a la API usando PUT
    $respuesta = llamarAPI('PUT', '/insumos/' . $id, $datos_put);

    if ($respuesta['codigo'] == 200) {
        $mensaje = "¡Insumo actualizado correctamente!";
        // Actualizamos la variable para que el formulario muestre los cambios
        $datos_actuales = $respuesta['datos']; // O usar $datos_put
    } else {
        $error = "No se pudo actualizar (Código " . $respuesta['codigo'] . ")";
        if (isset($respuesta['datos']['error_raw'])) {
            $error .= "<br><small>" . htmlspecialchars($respuesta['datos']['error_raw']) . "</small>";
        } elseif (isset($respuesta['error_curl'])) {
            $error .= "<br><small>" . $respuesta['error_curl'] . "</small>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Editar Insumo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* --- PALETA DE COLORES --- */
        :root {
            --color-brown-dark: #3E2723;       /* Encabezados */
            --color-brown-light: #4A3228;      /* Texto normal */
            --color-terracotta: #C66C28;       /* Botones principales */
            --color-terracotta-dark: #A0501A;  /* Hover botones */
            --color-cream-light: #FFF8E7;      /* Fondo página */
            --color-cream-dark: #F5E6D3;       /* Fondos alternativos */
            --color-gray-border: #D1D5DB;      /* Bordes */
        }

        body {
            background-color: var(--color-cream-light);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--color-brown-light);
        }

        /* --- TIPOGRAFÍA --- */
        h1, h2, h3, h4, h5, .navbar-brand, .card-header-title {
            font-family: Georgia, 'Times New Roman', Times, serif;
            font-weight: bold;
        }

        /* --- NAVBAR --- */
        .navbar {
            background-color: var(--color-brown-dark) !important;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }
        .navbar-brand {
            font-size: 1.5rem;
            color: #fff !important;
        }
        .navbar-text {
            color: var(--color-cream-light) !important;
            font-family: sans-serif;
        }

        /* --- TARJETAS --- */
        .card {
            background-color: white;
            border: none;
            border-left: 6px solid var(--color-terracotta); /* Borde grueso naranja */
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .card:hover {
            box-shadow: 0 8px 16px rgba(0,0,0,0.12);
        }
        .card-header {
            background-color: white;
            border-bottom: 2px solid var(--color-gray-border);
            padding: 1.5rem;
        }
        .card-header-title {
            color: var(--color-brown-dark);
            font-size: 1.8rem;
            margin: 0;
        }

        /* --- FORMULARIOS --- */
        .form-label {
            color: var(--color-brown-dark);
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 0.3rem;
        }
        .form-control, .form-select {
            border: 1px solid var(--color-gray-border);
            border-radius: 6px;
            padding: 10px;
            color: var(--color-brown-dark);
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--color-terracotta);
            box-shadow: 0 0 0 0.25rem rgba(198, 108, 40, 0.25); /* Brillo naranja */
        }

        /* --- BOTONES --- */
        .btn-primary {
            background-color: var(--color-terracotta);
            border-color: var(--color-terracotta);
            color: white;
            font-weight: 600;
            padding: 10px 25px;
            border-radius: 6px;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background-color: var(--color-terracotta-dark);
            border-color: var(--color-terracotta-dark);
            transform: translateY(-1px);
        }

        .btn-secondary {
            background-color: var(--color-gray-border);
            border-color: var(--color-gray-border);
            color: var(--color-brown-dark);
            font-weight: 600;
            padding: 10px 25px;
            border-radius: 6px;
        }
        .btn-secondary:hover {
            background-color: #b0b4b9;
            border-color: #b0b4b9;
            color: var(--color-brown-dark);
        }

        /* --- ALERTAS --- */
        .alert {
            border-radius: 8px;
            border: none;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border-left: 5px solid #28a745;
        }
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border-left: 5px solid #dc3545;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="index.php">← Volver a la lista</a>
        <span class="navbar-text">
            ✏️ Editando: <strong><?= htmlspecialchars($datos_actuales['nombre'] ?? 'Insumo') ?></strong>
        </span>
    </div>
</nav>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-header-title">Datos del Insumo</h2>
                    <p class="text-muted mb-0">Modifique la información y guarde los cambios.</p>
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
                        
                        <div class="mb-4">
                            <label class="form-label">Nombre del Insumo</label>
                            <input type="text" name="nombre" class="form-control form-control-lg" required 
                                   value="<?= htmlspecialchars($datos_actuales['nombre'] ?? '') ?>"
                                   placeholder="Ej. Harina de Maíz">
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Descripción</label>
                            <textarea name="descripcion" class="form-control" rows="3" 
                                      placeholder="Detalles adicionales..."><?= htmlspecialchars($datos_actuales['descripcion'] ?? '') ?></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Stock Actual</label>
                                <div class="input-group">
                                    <input type="number" step="0.01" name="stock_actual" class="form-control" required
                                           value="<?= htmlspecialchars($datos_actuales['stock_actual'] ?? '') ?>">
                                    <span class="input-group-text bg-light text-muted">Unidades</span>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Stock Mínimo (Alerta)</label>
                                <input type="number" step="0.01" name="stock_minimo" class="form-control" required
                                       value="<?= htmlspecialchars($datos_actuales['stock_minimo'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Unidad de Medida</label>
                                <select name="unidad_medida" class="form-select" required>
                                    <?php $um = $datos_actuales['unidad_medida'] ?? ''; ?>
                                    <option value="">Seleccione una opción...</option>
                                    <option value="KG" <?= $um == 'KG' ? 'selected' : '' ?>>⚖️ Kilogramos (KG)</option>
                                    <option value="LITRO" <?= $um == 'LITRO' ? 'selected' : '' ?>>💧 Litros</option>
                                    <option value="UNIDAD" <?= $um == 'UNIDAD' ? 'selected' : '' ?>>📦 Unidad</option>
                                    <option value="CAJA" <?= $um == 'CAJA' ? 'selected' : '' ?>>📦 Caja</option>
                                    <option value="LATA" <?= $um == 'LATA' ? 'selected' : '' ?>>🥫 Lata</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Fecha de Vencimiento</label>
                                <input type="date" name="fecha_vencimiento" class="form-control" required
                                       value="<?= htmlspecialchars($datos_actuales['fecha_vencimiento'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label">ID Sucursal</label>
                                <input type="number" name="idSucursal" class="form-control" required
                                       value="<?= htmlspecialchars($datos_actuales['idSucursal'] ?? '1') ?>">
                            </div>
                            
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Estado del Insumo</label>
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

</body>
</html>