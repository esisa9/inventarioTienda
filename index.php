<?php
session_start();
// Si el usuario ya ha iniciado sesión, lo redirigimos a la página principal del sistema
if (isset($_SESSION['id'])) {
    header("Location: views/home.php"); 
    exit();
}

// Lógica para mostrar mensajes de éxito o error desde el backend
$message = '';
$alert_type = '';
if (isset($_GET['status']) && $_GET['status'] === 'ok') {
    $message = '¡Registro exitoso! Por favor, inicia sesión con tus credenciales.';
    $alert_type = 'success';
} elseif (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'datosInvalidos':
            $message = 'Error: Los datos proporcionados no son válidos.';
            $alert_type = 'danger';
            break;
        case 'credencialesIncorrectas':
            $message = 'Error: Nombre de usuario o contraseña incorrectos.';
            $alert_type = 'danger';
            break;
        case 'usuarioExistente':
            $message = 'Error: El nombre de usuario o correo ya están registrados.';
            $alert_type = 'warning';
            break;
        case 'falloRegistro':
            $message = 'Error: No se pudo completar el registro. Inténtalo de nuevo.';
            $alert_type = 'danger';
            break;
        case 'excepcion':
            $message = 'Ocurrió un error inesperado. Inténtalo de nuevo más tarde.';
            $alert_type = 'danger';
            break;
        default:
            $message = 'Ocurrió un error desconocido.';
            $alert_type = 'danger';
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario - Login & Registro</title>
    <!-- Estilos locales de Bootstrap -->
    <link rel="stylesheet" href="public/lib/bootstrap/css/bootstrap.min.css">
    <!-- Estilos locales de Font Awesome -->
    <link rel="stylesheet" href="public/lib/fontawesome/css/all.min.css">
    <!-- Estilos personalizados locales -->
    <link rel="stylesheet" href="public/css/estilos-offline.css">
</head>
<body class="d-flex flex-column justify-content-center align-items-center" style="min-height: 100vh;">

    <h1 class="inventario-title mb-4">Inventario</h1>

    <?php if (!empty($message)): ?>
        <div class="alert alert-<?php echo $alert_type; ?> alert-dismissible fade show w-75" role="alert">
            <?php echo htmlspecialchars($message); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="container">
        <div class="row justify-content-center">
            
            <!-- Tarjeta de Login -->
            <div class="col-md-5 mb-4">
                <div class="card shadow p-4 h-100">
                    <h3 class="card-title text-center mb-4">Iniciar Sesión</h3>
                    <form action="php/login.php" method="POST">
                        <div class="mb-3">
                            <label for="nombreUsuarioLogin" class="form-label">Usuario o Correo:</label>
                            <input type="text" class="form-control" id="nombreUsuarioLogin" name="nombreUsuario" required>
                        </div>
                        <div class="mb-4">
                            <label for="passwordLogin" class="form-label">Contraseña:</label>
                            <input type="password" class="form-control" id="passwordLogin" name="password" required>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-sign-in-alt"></i> Iniciar Sesión
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Tarjeta de Registro -->
            <div class="col-md-5 mb-4">
                <div class="card shadow p-4 h-100">
                    <h3 class="card-title text-center mb-4">Registrarse</h3>
                    <form action="php/registro.php" method="POST">
                        <div class="mb-3">
                            <label for="nombreUsuarioRegistro" class="form-label">Nombre de Usuario:</label>
                            <input type="text" class="form-control" id="nombreUsuarioRegistro" name="nombreUsuario" required>
                        </div>
                        <div class="mb-3">
                            <label for="correoUsuario" class="form-label">Correo Electrónico:</label>
                            <input type="email" class="form-control" id="correoUsuario" name="correoUsuario" required>
                        </div>
                        <div class="mb-4">
                            <label for="passwordRegistro" class="form-label">Contraseña:</label>
                            <input type="password" class="form-control" id="passwordRegistro" name="password" required>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-user-plus"></i> Registrarme
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
        </div>
    </div>
    <!-- Scripts locales de Bootstrap -->
    <script src="public/lib/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>