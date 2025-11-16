<?php
require_once 'config.php';
requireLogin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'Método no permitido']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);
$ejercicioId = $data['ejercicio_id'] ?? 0;
$respuesta = $data['respuesta'] ?? '';
$userId = getCurrentUserId();

$conn = getConnection();

// Obtener el ejercicio
$stmt = $conn->prepare("SELECT * FROM ejercicios WHERE id = ?");
$stmt->bind_param("i", $ejercicioId);
$stmt->execute();
$ejercicio = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$ejercicio) {
    echo json_encode(['error' => 'Ejercicio no encontrado']);
    exit();
}

// Verificar si la respuesta es correcta
$correcta = (trim($respuesta) === trim($ejercicio['respuesta_correcta']));

// Guardar la respuesta del usuario
$stmt = $conn->prepare("INSERT INTO respuestas_usuario (usuario_id, ejercicio_id, respuesta_dada, correcta) VALUES (?, ?, ?, ?)");
$stmt->bind_param("iisi", $userId, $ejercicioId, $respuesta, $correcta);
$stmt->execute();
$stmt->close();

// Si es correcta, sumar puntos al usuario
if ($correcta) {
    $stmt = $conn->prepare("UPDATE usuarios SET puntos = puntos + ? WHERE id = ?");
    $puntos = $ejercicio['puntos'];
    $stmt->bind_param("ii", $puntos, $userId);
    $stmt->execute();
    $stmt->close();
}

$conn->close();

echo json_encode([
    'correcta' => $correcta,
    'respuesta_correcta' => $ejercicio['respuesta_correcta'],
    'explicacion' => $ejercicio['explicacion'],
    'puntos' => $correcta ? $ejercicio['puntos'] : 0
]);
?>