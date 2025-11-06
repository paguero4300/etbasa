<?php
session_start();
include 'config.php';

// Verificar autenticación
if (!isset($_SESSION['autenticado']) || !$_SESSION['autenticado']) {
    header('Location: login.php');
    exit();
}

// Función para obtener vehículos con paginación y búsqueda
function obtenerVehiculos($conn, $pagina, $registros_por_pagina, $busqueda = '') {
    $offset = ($pagina - 1) * $registros_por_pagina;
    
    if (!empty($busqueda)) {
        $sql = "SELECT idvehiculo, placa, padron, idgps FROM tblvehiculo WHERE idruta IN ('24','25') AND idgps<>'' AND placa LIKE ? ORDER BY idvehiculo LIMIT ? OFFSET ?";
        $stmt = $conn->prepare($sql);
        $busqueda_param = "%$busqueda%";
        $stmt->bind_param("sii", $busqueda_param, $registros_por_pagina, $offset);
    } else {
        $sql = "SELECT idvehiculo, placa, padron, idgps FROM tblvehiculo WHERE idruta IN ('24','25') AND idgps<>'' ORDER BY idvehiculo LIMIT ? OFFSET ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $registros_por_pagina, $offset);
    }
    
    $stmt->execute();
    return $stmt->get_result();
}

// Función para obtener el total de vehículos
function obtenerTotalVehiculos($conn, $busqueda = '') {
    if (!empty($busqueda)) {
        $sql = "SELECT COUNT(*) as total FROM tblvehiculo WHERE idruta IN ('24','25') AND idgps<>'' AND placa LIKE ?";
        $stmt = $conn->prepare($sql);
        $busqueda_param = "%$busqueda%";
        $stmt->bind_param("s", $busqueda_param);
        $stmt->execute();
        $result = $stmt->get_result();
    } else {
        $sql = "SELECT COUNT(*) as total FROM tblvehiculo WHERE idruta IN ('24','25') AND idgps<>''";
        $result = $conn->query($sql);
    }
    
    $fila = $result->fetch_assoc();
    return $fila['total'];
}

// Función para obtener un vehículo por ID
function obtenerVehiculoPorId($conn, $id) {
    $sql = "SELECT idvehiculo, placa, padron, idgps FROM tblvehiculo WHERE idvehiculo = ? AND idruta IN ('24','25') AND idgps<>''";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// Función para actualizar un vehículo (solo campos específicos)
function actualizarVehiculo($conn, $id, $data) {
    $sql = "UPDATE tblvehiculo SET placa = ?, padron = ?, idgps = ? WHERE idvehiculo = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $data['placa'], $data['padron'], $data['idgps'], $id);
    return $stmt->execute();
}

// Variables de paginación y búsqueda
$registros_por_pagina = 20;
$pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
if ($pagina < 1) $pagina = 1;
$busqueda = isset($_GET['busqueda']) ? $_GET['busqueda'] : '';

// Procesar acciones del formulario
$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['accion']) && $_POST['accion'] == 'actualizar') {
        $data = [
            'placa' => $_POST['placa'],
            'padron' => $_POST['padron'],
            'idgps' => $_POST['idgps']
        ];
        if (actualizarVehiculo($conn, $_POST['idvehiculo'], $data)) {
            $mensaje = "Vehículo actualizado correctamente.";
        } else {
            $mensaje = "Error al actualizar vehículo: " . $conn->error;
        }
    }
}

// Obtener datos para mostrar
$vehiculos = obtenerVehiculos($conn, $pagina, $registros_por_pagina, $busqueda);
$total_vehiculos = obtenerTotalVehiculos($conn, $busqueda);
$total_paginas = ceil($total_vehiculos / $registros_por_pagina);

// Si se solicita editar un vehículo, obtener sus datos
$vehiculoEditar = null;
if (isset($_GET['editar'])) {
    $vehiculoEditar = obtenerVehiculoPorId($conn, $_GET['editar']);
}
?>

<!DOCTYPE html>
<html class="h-full bg-base-100" data-theme="light">
<head>
    <title>Mantenimiento de Vehículos</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-full">
    <div class="min-h-full">
        <div class="bg-primary text-primary-content py-4">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-bold">Mantenimiento de Vehículos</h1>
                        <p class="opacity-80">Rutas 24 y 25 - Solo vehículos con ID GPS</p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <span class="text-sm">Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']); ?></span>
                        <a href="logout.php" class="btn btn-ghost btn-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            Cerrar sesión
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <main class="py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="px-4 py-6 sm:px-0">
                    <?php if ($mensaje): ?>
                        <div class="alert <?php echo (strpos($mensaje, 'Error') === false) ? 'alert-success' : 'alert-error'; ?> shadow-lg mb-6">
                            <div>
                                <?php if (strpos($mensaje, 'Error') === false): ?>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current flex-shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                <?php else: ?>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current flex-shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                <?php endif; ?>
                                <span><?php echo $mensaje; ?></span>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <div class="card bg-base-100 shadow-xl mb-6">
                        <div class="card-body">
                            <h2 class="card-title">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                                Editar Vehículo
                            </h2>
                            <?php if ($vehiculoEditar): ?>
                                <form method="POST" class="space-y-4">
                                    <input type="hidden" name="accion" value="actualizar">
                                    <input type="hidden" name="idvehiculo" value="<?php echo htmlspecialchars($vehiculoEditar['idvehiculo']); ?>">
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div class="form-control">
                                            <label class="label">
                                                <span class="label-text">ID Vehículo</span>
                                            </label>
                                            <input type="text" id="idvehiculo" name="idvehiculo" 
                                                   value="<?php echo htmlspecialchars($vehiculoEditar['idvehiculo']); ?>" 
                                                   class="input input-bordered bg-base-200" readonly>
                                        </div>
                                        
                                        <div class="form-control">
                                            <label class="label">
                                                <span class="label-text">Placa</span>
                                            </label>
                                            <input type="text" id="placa" name="placa" maxlength="10" 
                                                   value="<?php echo htmlspecialchars($vehiculoEditar['placa']); ?>" 
                                                   class="input input-bordered bg-base-200" readonly>
                                        </div>
                                        
                                        <div class="form-control">
                                            <label class="label">
                                                <span class="label-text">Padrón</span>
                                            </label>
                                            <input type="text" id="padron" name="padron" maxlength="4" 
                                                   value="<?php echo htmlspecialchars($vehiculoEditar['padron']); ?>" 
                                                   class="input input-bordered bg-base-200" readonly>
                                        </div>
                                        
                                        <div class="form-control">
                                            <label class="label">
                                                <span class="label-text">ID GPS *</span>
                                            </label>
                                            <input type="text" id="idgps" name="idgps" maxlength="200" 
                                                   value="<?php echo htmlspecialchars($vehiculoEditar['idgps']); ?>" 
                                                   class="input input-bordered" required>
                                        </div>
                                    </div>
                                    
                                    <div class="card-actions justify-end mt-6">
                                        <button type="submit" class="btn btn-primary">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                            </svg>
                                            Actualizar
                                        </button>
                                        <a href="index.php<?php echo !empty($busqueda) ? '?busqueda=' . urlencode($busqueda) : ''; ?><?php echo $pagina > 1 ? '&pagina=' . $pagina : ''; ?>" class="btn btn-ghost">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                                            </svg>
                                            Cancelar
                                        </a>
                                    </div>
                                </form>
                            <?php else: ?>
                                <div class="alert alert-info shadow-lg">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="stroke-current flex-shrink-0 w-6 h-6">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <span>Seleccione un vehículo de la lista para editar</span>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="card bg-base-100 shadow-xl">
                        <div class="card-body">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-4">
                                <h2 class="card-title">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                    </svg>
                                    Listado de Vehículos
                                </h2>
                                <div class="badge badge-primary badge-lg mt-2 sm:mt-0">Total: <?php echo $total_vehiculos; ?></div>
                            </div>
                            
                            <!-- Buscador -->
                            <div class="mb-4">
                                <form method="GET" class="flex flex-col sm:flex-row gap-2">
                                    <div class="form-control flex-1">
                                        <div class="input-group">
                                            <input type="text" name="busqueda" value="<?php echo htmlspecialchars($busqueda); ?>" 
                                                   placeholder="Buscar por placa..." 
                                                   class="input input-bordered w-full">
                                            <button type="submit" class="btn btn-square">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                    <?php if (!empty($busqueda)): ?>
                                        <a href="index.php" class="btn btn-ghost">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                                            </svg>
                                            Limpiar
                                        </a>
                                    <?php endif; ?>
                                </form>
                            </div>
                            
                            <div class="overflow-x-auto">
                                <table class="table table-zebra w-full">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Placa</th>
                                            <th>Padrón</th>
                                            <th>ID GPS</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while($fila = $vehiculos->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($fila['idvehiculo']); ?></td>
                                            <td><?php echo htmlspecialchars($fila['placa']); ?></td>
                                            <td><?php echo htmlspecialchars($fila['padron']); ?></td>
                                            <td class="font-mono text-sm"><?php echo htmlspecialchars($fila['idgps']); ?></td>
                                            <td>
                                                <a href="?editar=<?php echo urlencode($fila['idvehiculo']); ?><?php echo !empty($busqueda) ? '&busqueda=' . urlencode($busqueda) : ''; ?><?php echo $pagina > 1 ? '&pagina=' . $pagina : ''; ?>" 
                                                   class="btn btn-sm btn-primary">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                    </svg>
                                                    Editar
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                            
                            <!-- Paginación -->
                            <?php if ($total_paginas > 1): ?>
                                <div class="flex flex-col items-center mt-6">
                                    <div class="text-sm text-base-content mb-2">
                                        Página <?php echo $pagina; ?> de <?php echo $total_paginas; ?> 
                                        (<?php echo $total_vehiculos; ?> vehículos total)
                                    </div>
                                    
                                    <div class="join">
                                        <?php if ($pagina > 1): ?>
                                            <a href="?pagina=1<?php echo !empty($busqueda) ? '&busqueda=' . urlencode($busqueda) : ''; ?>" 
                                               class="join-item btn btn-sm">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
                                                </svg>
                                            </a>
                                            <a href="?pagina=<?php echo $pagina - 1; ?><?php echo !empty($busqueda) ? '&busqueda=' . urlencode($busqueda) : ''; ?>" 
                                               class="join-item btn btn-sm">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                                                </svg>
                                            </a>
                                        <?php else: ?>
                                            <button class="join-item btn btn-sm btn-disabled">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
                                                </svg>
                                            </button>
                                            <button class="join-item btn btn-sm btn-disabled">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                                                </svg>
                                            </button>
                                        <?php endif; ?>
                                        
                                        <?php 
                                        // Mostrar páginas cercanas
                                        $rango_inicio = max(1, $pagina - 2);
                                        $rango_fin = min($total_paginas, $pagina + 2);
                                        
                                        // Ajustar el rango si estamos cerca del inicio o final
                                        if ($rango_fin - $rango_inicio < 4) {
                                            if ($rango_inicio == 1) {
                                                $rango_fin = min($total_paginas, $rango_inicio + 4);
                                            } else {
                                                $rango_inicio = max(1, $rango_fin - 4);
                                            }
                                        }
                                        
                                        // Mostrar primera página si no está en el rango
                                        if ($rango_inicio > 1) {
                                            echo '<a href="?pagina=1' . (!empty($busqueda) ? '&busqueda=' . urlencode($busqueda) : '') . '" class="join-item btn btn-sm">1</a>';
                                            if ($rango_inicio > 2) {
                                                echo '<button class="join-item btn btn-sm btn-disabled">...</button>';
                                            }
                                        }
                                        
                                        // Mostrar páginas en el rango
                                        for ($i = $rango_inicio; $i <= $rango_fin; $i++) {
                                            if ($i == $pagina) {
                                                echo '<button class="join-item btn btn-sm btn-primary">' . $i . '</button>';
                                            } else {
                                                echo '<a href="?pagina=' . $i . (!empty($busqueda) ? '&busqueda=' . urlencode($busqueda) : '') . '" class="join-item btn btn-sm">' . $i . '</a>';
                                            }
                                        }
                                        
                                        // Mostrar última página si no está en el rango
                                        if ($rango_fin < $total_paginas) {
                                            if ($rango_fin < $total_paginas - 1) {
                                                echo '<button class="join-item btn btn-sm btn-disabled">...</button>';
                                            }
                                            echo '<a href="?pagina=' . $total_paginas . (!empty($busqueda) ? '&busqueda=' . urlencode($busqueda) : '') . '" class="join-item btn btn-sm">' . $total_paginas . '</a>';
                                        }
                                        ?>
                                        
                                        <?php if ($pagina < $total_paginas): ?>
                                            <a href="?pagina=<?php echo $pagina + 1; ?><?php echo !empty($busqueda) ? '&busqueda=' . urlencode($busqueda) : ''; ?>" 
                                               class="join-item btn btn-sm">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                                </svg>
                                            </a>
                                            <a href="?pagina=<?php echo $total_paginas; ?><?php echo !empty($busqueda) ? '&busqueda=' . urlencode($busqueda) : ''; ?>" 
                                               class="join-item btn btn-sm">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7" />
                                                </svg>
                                            </a>
                                        <?php else: ?>
                                            <button class="join-item btn btn-sm btn-disabled">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                                </svg>
                                            </button>
                                            <button class="join-item btn btn-sm btn-disabled">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7" />
                                                </svg>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <?php
    $conn->close();
    ?>
</body>
</html>

<?php
$conn->close();
?>