<?php
require_once 'config.php';
requireLogin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'Método no permitido']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);
$leccionId = $data['leccion_id'] ?? 0;
$correctas = $data['correctas'] ?? 0;
$total = $data['total'] ?? 0;
$userId = getCurrentUserId();

$conn = getConnection();

// Calcular porcentaje
$porcentaje = $total > 0 ? round(($correctas / $total) * 100) : 0;
$completado = $porcentaje >= 70; // Completado si tiene 70% o más

// Actualizar o insertar progreso
$stmt = $conn->prepare("
    INSERT INTO progreso_usuario (usuario_id, leccion_id, completado, porcentaje, fecha_completado)
    VALUES (?, ?, ?, ?, NOW())
    ON DUPLICATE KEY UPDATE 
        completado = VALUES(completado),
        porcentaje = GREATEST(porcentaje, VALUES(porcentaje)),
        fecha_completado = IF(VALUES(completado) = 1 AND completado = 0, NOW(), fecha_completado)
");
$stmt->bind_param("iiii", $userId, $leccionId, $completado, $porcentaje);
$stmt->execute();
$stmt->close();

// Obtener puntos actuales del usuario
$stmt = $conn->prepare("SELECT puntos FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

$conn->close();

echo json_encode([
    'success' => true,
    'completado' => $completado,
    'porcentaje' => $porcentaje,
    'puntos_totales' => $user['puntos']
]);
?>