<?php
session_start();
include_once 'php/dbconnect.php';

if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
    header("Location:index.php");
    exit;
}

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = mysqli_real_escape_string($con, $_POST['password']);
    $result = mysqli_query($con, "SELECT * FROM users WHERE email = '" . $email . "' and password = '" . md5($password) . "'");

    if ($row = mysqli_fetch_array($result)) {
        if ($row['estado'] == 1) {
            $_SESSION['loggedin'] = TRUE;
            $_SESSION['idusuario'] = $row['id'];
            $_SESSION['idruta'] = $row['idruta'];
            $_SESSION['descusuario'] = $row['name'];
            $_SESSION['nivel'] = $row['nivel'];
            $nivel = $_SESSION['nivel'];
            $cadena = $row['email'];
            $buscar = left($cadena, 5);
            $admin = trim(str_replace($buscar, "", $cadena));
            $nivel === "1" ? $_SESSION['nomusuario'] = $row['email'] : $_SESSION['nomusuario'] = $admin;
            header("Location:index.php");
        } else {
            $errormsg = "Esta cuenta está desactivada";
        }
    } else {
        $errormsg = "Usuario incorrecto";
    }
}

function left($str, $length)
{
    return substr($str, 0, $length);
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Monitoreo - Inicio de Sesión</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }
        
        .input-focus {
            transition: all 0.3s ease;
        }
        
        .input-focus:focus {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        
        .btn-hover {
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .btn-hover::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }
        
        .btn-hover:hover::before {
            left: 100%;
        }
        
        .floating {
            animation: floating 3s ease-in-out infinite;
        }
        
        @keyframes floating {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        
        .slide-in {
            animation: slideIn 0.5s ease-out;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .error-shake {
            animation: shake 0.5s;
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }
    </style>
</head>

<body class="gradient-bg min-h-screen flex items-center justify-center p-4">
    <!-- Background decoration -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-purple-300 rounded-full mix-blend-multiply filter blur-xl opacity-70 floating"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-indigo-300 rounded-full mix-blend-multiply filter blur-xl opacity-70 floating" style="animation-delay: 2s;"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-80 h-80 bg-pink-300 rounded-full mix-blend-multiply filter blur-xl opacity-70 floating" style="animation-delay: 4s;"></div>
    </div>

    <div class="relative z-10 w-full max-w-6xl">
        <div class="glass-effect rounded-2xl shadow-2xl overflow-hidden">
            <div class="flex flex-col lg:flex-row">
                <!-- Left side - Illustration -->
                <div class="lg:w-1/2 bg-gradient-to-br from-indigo-600 to-purple-700 p-8 lg:p-12 flex flex-col justify-center items-center text-white">
                    <div class="mb-8">
                        <div class="w-24 h-24 bg-white/20 rounded-full flex items-center justify-center mb-6 floating">
                            <i class="fas fa-map-marked-alt text-4xl"></i>
                        </div>
                        <h1 class="text-3xl lg:text-4xl font-bold mb-4 slide-in">Sistema de Monitoreo</h1>
                        <p class="text-lg opacity-90 slide-in" style="animation-delay: 0.1s;">Gestión inteligente de rutas y seguimiento en tiempo real</p>
                    </div>
                    
                    <div class="space-y-4 w-full max-w-sm">
                        <div class="flex items-center space-x-3 slide-in" style="animation-delay: 0.2s;">
                            <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center">
                                <i class="fas fa-shield-alt text-sm"></i>
                            </div>
                            <span class="text-sm">Seguridad y protección de datos</span>
                        </div>
                        <div class="flex items-center space-x-3 slide-in" style="animation-delay: 0.3s;">
                            <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center">
                                <i class="fas fa-tachometer-alt text-sm"></i>
                            </div>
                            <span class="text-sm">Monitoreo en tiempo real</span>
                        </div>
                        <div class="flex items-center space-x-3 slide-in" style="animation-delay: 0.4s;">
                            <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center">
                                <i class="fas fa-chart-line text-sm"></i>
                            </div>
                            <span class="text-sm">Análisis y reportes detallados</span>
                        </div>
                    </div>
                </div>

                <!-- Right side - Login Form -->
                <div class="lg:w-1/2 p-8 lg:p-12">
                    <div class="max-w-md mx-auto">
                        <div class="text-center mb-8">
                            <h2 class="text-3xl font-bold text-gray-800 mb-2">Bienvenido</h2>
                            <p class="text-gray-600">Ingresa tus credenciales para acceder</p>
                        </div>

                        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" class="space-y-6">
                            <div class="space-y-4">
                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                        <i class="fas fa-user mr-2 text-indigo-600"></i>Usuario
                                    </label>
                                    <input
                                        type="text"
                                        name="email"
                                        id="email"
                                        class="input-focus w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none"
                                        placeholder="Ingrese su usuario"
                                        required
                                    >
                                </div>

                                <div>
                                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                                        <i class="fas fa-lock mr-2 text-indigo-600"></i>Contraseña
                                    </label>
                                    <div class="relative">
                                        <input
                                            type="password"
                                            name="password"
                                            id="password"
                                            class="input-focus w-full px-4 py-3 pr-12 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none"
                                            placeholder="Ingrese su contraseña"
                                            required
                                        >
                                        <button
                                            type="button"
                                            id="togglePassword"
                                            class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700 focus:outline-none"
                                        >
                                            <i class="fas fa-eye" id="eyeIcon"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <input
                                        id="remember-me"
                                        type="checkbox"
                                        name="remember-me"
                                        class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded"
                                    >
                                    <label for="remember-me" class="ml-2 block text-sm text-gray-700">
                                        Recordar sesión
                                    </label>
                                </div>
                                <a href="#" class="text-sm text-indigo-600 hover:text-indigo-500 font-medium">
                                    ¿Olvidaste tu contraseña?
                                </a>
                            </div>

                            <div>
                                <button
                                    type="submit"
                                    name="login"
                                    class="btn-hover w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-3 px-4 rounded-lg font-medium hover:from-indigo-700 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transform transition hover:scale-[1.02]"
                                >
                                    <i class="fas fa-sign-in-alt mr-2"></i>
                                    Iniciar Sesión
                                </button>
                                
                                <?php if (isset($errormsg)): ?>
                                    <div class="mt-4 p-3 bg-red-50 border border-red-200 rounded-lg error-shake">
                                        <p class="text-sm text-red-600 flex items-center">
                                            <i class="fas fa-exclamation-circle mr-2"></i>
                                            <?php echo $errormsg; ?>
                                        </p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </form>

                        <div class="mt-8 text-center">
                            <p class="text-sm text-gray-600">
                                ¿No tienes una cuenta?
                                <a href="#" class="text-indigo-600 hover:text-indigo-500 font-medium">
                                    Regístrate aquí
                                </a>
                            </p>
                        </div>

                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <div class="flex justify-center space-x-4">
                                <a href="#" class="text-gray-400 hover:text-gray-600 transition-colors">
                                    <i class="fab fa-google text-xl"></i>
                                </a>
                                <a href="#" class="text-gray-400 hover:text-gray-600 transition-colors">
                                    <i class="fab fa-microsoft text-xl"></i>
                                </a>
                                <a href="#" class="text-gray-400 hover:text-gray-600 transition-colors">
                                    <i class="fab fa-linkedin text-xl"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Toggle password visibility
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        });

        // Add input animations
        document.querySelectorAll('input[type="text"], input[type="password"]').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('scale-[1.02]');
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.classList.remove('scale-[1.02]');
            });
        });

        // Form submission animation - Fixed to not interfere with PHP submission
        document.querySelector('form').addEventListener('submit', function(e) {
            // Only add visual feedback, don't prevent default or disable the button
            const submitBtn = document.querySelector('button[type="submit"]');
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Iniciando...';
            // Don't disable the button to allow form submission
        });
    </script>
</body>

</html>