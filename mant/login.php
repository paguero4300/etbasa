<?php
session_start();

// Credenciales hardcodeadas
$usuario_valido = 'admin';
$password_valido = 'admin';

// Variable para manejar mensajes de error
$error = '';

// Procesar el formulario si se envía
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = $_POST['usuario'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Verificar credenciales
    if ($usuario === $usuario_valido && $password === $password_valido) {
        // Autenticación exitosa
        $_SESSION['autenticado'] = true;
        $_SESSION['usuario'] = $usuario;
        header('Location: index.php');
        exit();
    } else {
        // Credenciales incorrectas
        $error = 'Usuario o contraseña incorrectos';
    }
}

// Si ya está autenticado, redirigir al index
if (isset($_SESSION['autenticado']) && $_SESSION['autenticado']) {
    header('Location: index.php');
    exit();
}
?>

<!DOCTYPE html>
<html class="h-full" data-theme="light">
<head>
    <title>Login - Mantenimiento de Vehículos</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-full bg-gradient-to-br from-primary to-secondary">
    <div class="flex min-h-full flex-col justify-center py-12 sm:px-6 lg:px-8">
        <div class="sm:mx-auto sm:w-full sm:max-w-md">
            <div class="flex justify-center">
                <div class="bg-white p-3 rounded-full shadow-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                </div>
            </div>
            <h2 class="mt-6 text-center text-3xl font-bold tracking-tight text-white">
                Mantenimiento de Vehículos
            </h2>
            <p class="mt-2 text-center text-sm text-primary-content/80">
                Ingrese sus credenciales para acceder
            </p>
        </div>

        <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
            <div class="bg-base-100 py-8 px-4 shadow-xl sm:rounded-lg sm:px-10">
                <?php if ($error): ?>
                    <div class="alert alert-error shadow-lg mb-6">
                        <div>
                            <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current flex-shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span><?php echo htmlspecialchars($error); ?></span>
                        </div>
                    </div>
                <?php endif; ?>
                
                <form class="space-y-6" method="POST">
                    <div>
                        <label for="usuario" class="label">
                            <span class="label-text">Usuario</span>
                        </label>
                        <div class="mt-1">
                            <input id="usuario" name="usuario" type="text" autocomplete="username" required 
                                   class="input input-bordered w-full" placeholder="Ingrese su usuario">
                        </div>
                    </div>

                    <div>
                        <label for="password" class="label">
                            <span class="label-text">Contraseña</span>
                        </label>
                        <div class="mt-1">
                            <input id="password" name="password" type="password" autocomplete="current-password" required 
                                   class="input input-bordered w-full" placeholder="Ingrese su contraseña">
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input id="remember-me" name="remember-me" type="checkbox" class="checkbox checkbox-primary">
                            <label for="remember-me" class="label-text ml-2">Recordarme</label>
                        </div>

                        <div class="text-sm">
                            <a href="#" class="font-medium text-primary hover:text-primary-focus">¿Olvidó su contraseña?</a>
                        </div>
                    </div>

                    <div>
                        <button type="submit" class="btn btn-primary w-full">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                            </svg>
                            Iniciar sesión
                        </button>
                    </div>
                </form>
                
                <div class="mt-6">
                    <div class="relative">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-base-300"></div>
                        </div>
                        <div class="relative flex justify-center text-sm">
                            <span class="bg-base-100 px-2 text-base-content/70">Credenciales de prueba</span>
                        </div>
                    </div>
                    
                    <div class="mt-6 bg-base-200 rounded-lg p-4">
                        <div class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-info mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span class="text-sm font-medium">Usuario: <span class="font-mono bg-base-300 px-2 py-1 rounded">admin</span> Contraseña: <span class="font-mono bg-base-300 px-2 py-1 rounded">admin</span></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>