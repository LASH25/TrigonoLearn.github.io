<?php
require_once 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $conn = getConnection();
    
    if ($_POST['action'] === 'login') {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        
        $stmt = $conn->prepare("SELECT id, nombre, contrasena FROM usuarios WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($user = $result->fetch_assoc()) {
            if (password_verify($password, $user['contrasena'])) {
                $_SESSION['usuario_id'] = $user['id'];
                $_SESSION['usuario_nombre'] = $user['nombre'];
                
                // Actualizar último acceso
                $updateStmt = $conn->prepare("UPDATE usuarios SET ultimo_acceso = CURDATE() WHERE id = ?");
                $updateStmt->bind_param("i", $user['id']);
                $updateStmt->execute();
                $updateStmt->close();
                
                header("Location: dashboard.php");
                exit();
            } else {
                $error = 'Contraseña incorrecta';
            }
        } else {
            $error = 'Usuario no encontrado';
        }
        $stmt->close();
    }
    
    if ($_POST['action'] === 'register') {
        $nombre = $_POST['nombre'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        
        // Verificar si el email ya existe
        $checkStmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
        $checkStmt->bind_param("s", $email);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();
        
        if ($checkResult->num_rows > 0) {
            $error = 'Este email ya está registrado';
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO usuarios (nombre, email, contrasena) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $nombre, $email, $hashedPassword);
            
            if ($stmt->execute()) {
                $_SESSION['usuario_id'] = $conn->insert_id;
                $_SESSION['usuario_nombre'] = $nombre;
                header("Location: dashboard.php");
                exit();
            } else {
                $error = 'Error al registrar usuario';
            }
            $stmt->close();
        }
        $checkStmt->close();
    }
    
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - TrigonoLearn</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="logo-small">△ TrigonoLearn</div>
                <p>Aprende trigonometría de forma divertida</p>
            </div>
            
            <div class="tabs">
                <button class="tab active" onclick="showTab('login')">Iniciar Sesión</button>
                <button class="tab" onclick="showTab('register')">Registrarse</button>
            </div>
            
            <?php if ($error): ?>
                <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <!-- Formulario de Login -->
            <form id="loginForm" class="auth-form active" method="POST">
                <input type="hidden" name="action" value="login">
                
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="tu@email.com" required>
                </div>
                
                <div class="form-group">
                    <label>Contraseña</label>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>
                
                <button type="submit" class="btn-submit">Iniciar Sesión</button>
            </form>
            
            <!-- Formulario de Registro -->
            <form id="registerForm" class="auth-form" method="POST">
                <input type="hidden" name="action" value="register">
                
                <div class="form-group">
                    <label>Nombre</label>
                    <input type="text" name="nombre" placeholder="Tu nombre" required>
                </div>
                
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="tu@email.com" required>
                </div>
                
                <div class="form-group">
                    <label>Contraseña</label>
                    <input type="password" name="password" placeholder="••••••••" required minlength="6">
                </div>
                
                <button type="submit" class="btn-submit">Registrarse</button>
            </form>
        </div>
    </div>
    
    <script src="js/script.js"></script>
</body>
</html>