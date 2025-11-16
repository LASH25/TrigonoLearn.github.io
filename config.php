<?php
// Configuración de la base de datos para Byethost
define('DB_HOST', 'sql113.byethost.com'); // Cambia esto por tu servidor MySQL de Byethost
define('DB_USER', 'b113_123456'); // Tu usuario de MySQL en Byethost
define('DB_PASS', 'tu_contraseña'); // Tu contraseña de MySQL
define('DB_NAME', 'b113_123456_trigonolearn'); // Nombre de tu base de datos

// Crear conexión
function getConnection() {
    try {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        
        if ($conn->connect_error) {
            throw new Exception("Error de conexión: " . $conn->connect_error);
        }
        
        $conn->set_charset("utf8mb4");
        return $conn;
    } catch (Exception $e) {
        die("Error al conectar con la base de datos: " . $e->getMessage());
    }
}

// Iniciar sesión si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Función para verificar si el usuario está logueado
function isLoggedIn() {
    return isset($_SESSION['usuario_id']);
}

// Función para obtener el ID del usuario actual
function getCurrentUserId() {
    return $_SESSION['usuario_id'] ?? null;
}

// Función para obtener datos del usuario actual
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    $conn = getConnection();
    $userId = getCurrentUserId();
    
    $stmt = $conn->prepare("SELECT id, nombre, email, puntos, racha_dias, ultimo_acceso FROM usuarios WHERE id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    
    $stmt->close();
    $conn->close();
    
    return $user;
}

// Función para requerir login
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit();
    }
}
?>