<?php
require_once 'config.php';
requireLogin();

$leccionId = $_GET['id'] ?? 0;
$user = getCurrentUser();
$conn = getConnection();

// Obtener información de la lección
$stmt = $conn->prepare("SELECT * FROM lecciones WHERE id = ?");
$stmt->bind_param("i", $leccionId);
$stmt->execute();
$leccion = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$leccion) {
    header("Location: dashboard.php");
    exit();
}

// Verificar si está bloqueada
if ($leccion['puntos_requeridos'] > $user['puntos']) {
    header("Location: dashboard.php");
    exit();
}

// Obtener ejercicios de la lección
$stmt = $conn->prepare("SELECT * FROM ejercicios WHERE leccion_id = ? ORDER BY id");
$stmt->bind_param("i", $leccionId);
$stmt->execute();
$ejercicios = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$conn->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($leccion['titulo']); ?> - TrigonoLearn</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="lesson-page">
    <div class="lesson-header">
        <button class="btn-back" onclick="window.location.href='dashboard.php'">← Volver</button>
        <h1><?php echo htmlspecialchars($leccion['titulo']); ?></h1>
        <div class="lesson-progress-header">
            <span id="currentQuestion">1</span> / <span id="totalQuestions"><?php echo count($ejercicios); ?></span>
        </div>
    </div>

    <div class="lesson-container">
        <div class="exercise-area" id="exerciseArea">
            <!-- Los ejercicios se cargarán dinámicamente con JavaScript -->
        </div>
    </div>

    <!-- Modal de Retroalimentación -->
    <div id="feedbackModal" class="modal">
        <div class="modal-content">
            <div id="feedbackIcon" class="feedback-icon"></div>
            <h2 id="feedbackTitle"></h2>
            <p id="feedbackMessage"></p>
            <button class="btn-primary" id="btnNextQuestion">Continuar</button>
        </div>
    </div>

    <!-- Modal de Completado -->
    <div id="completedModal" class="modal">
        <div class="modal-content completion-modal">
            <div class="completion-icon">🎉</div>
            <h2>¡Lección Completada!</h2>
            <div class="completion-stats">
                <div class="stat">
                    <span class="stat-value" id="correctAnswers">0</span>
                    <span class="stat-label">Respuestas Correctas</span>
                </div>
                <div class="stat">
                    <span class="stat-value" id="earnedPoints">0</span>
                    <span class="stat-label">XP Ganados</span>
                </div>
                <div class="stat">
                    <span class="stat-value" id="accuracy">0%</span>
                    <span class="stat-label">Precisión</span>
                </div>
            </div>
            <button class="btn-primary" onclick="window.location.href='dashboard.php'">Volver al Dashboard</button>
        </div>
    </div>

    <script>
        const ejercicios = <?php echo json_encode($ejercicios); ?>;
        const leccionId = <?php echo $leccionId; ?>;
        const userId = <?php echo $user['id']; ?>;
    </script>
    <script src="js/leccion.js"></script>
</body>
</html>