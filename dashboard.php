<?php
require_once 'config.php';
requireLogin();

$user = getCurrentUser();
$conn = getConnection();

// Obtener lecciones con progreso
$stmt = $conn->prepare("
    SELECT l.*, 
           COALESCE(p.completado, 0) as completado,
           COALESCE(p.porcentaje, 0) as porcentaje
    FROM lecciones l
    LEFT JOIN progreso_usuario p ON l.id = p.leccion_id AND p.usuario_id = ?
    ORDER BY l.orden
");
$stmt->bind_param("i", $user['id']);
$stmt->execute();
$lecciones = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Calcular progreso total
$totalLecciones = count($lecciones);
$leccionesCompletadas = count(array_filter($lecciones, fn($l) => $l['completado']));
$progresoTotal = $totalLecciones > 0 ? round(($leccionesCompletadas / $totalLecciones) * 100) : 0;

$conn->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - TrigonoLearn</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="dashboard-page">
    <nav class="navbar">
        <div class="nav-left">
            <span class="logo">TrigonoLearn</span>
        </div>
        <div class="nav-right">
            <div class="stat-badge">⚡ <?php echo $user['puntos']; ?> XP</div>
            <div class="stat-badge">🔥 <?php echo $user['racha_dias']; ?> Racha</div>
            <div class="stat-badge">⭐ 0 Gemas</div>
            <div class="user-menu">
                <span class="user-avatar">👤</span>
                <span><?php echo htmlspecialchars($user['nombre']); ?></span>
                <button class="btn-icon" onclick="window.location.href='logout.php'">🚪</button>
            </div>
        </div>
    </nav>

    <div class="container-dashboard">
        <!-- Barra de Progreso General -->
        <div class="progress-card">
            <h2>Tu Progreso</h2>
            <p>Lecciones completadas: <?php echo $leccionesCompletadas; ?> / <?php echo $totalLecciones; ?></p>
            <div class="progress-bar-container">
                <div class="progress-bar" style="width: <?php echo $progresoTotal; ?>%"></div>
            </div>
            <p class="progress-text"><?php echo $progresoTotal; ?>%</p>
        </div>

        <!-- Lista de Lecciones -->
        <div class="lessons-section">
            <h2>Lecciones</h2>
            
            <?php foreach ($lecciones as $leccion): ?>
                <?php 
                    $bloqueada = $leccion['puntos_requeridos'] > $user['puntos'];
                    $completada = $leccion['completado'];
                ?>
                <div class="lesson-card <?php echo $bloqueada ? 'locked' : ($completada ? 'completed' : ''); ?>">
                    <div class="lesson-icon">
                        <?php 
                        if ($bloqueada) {
                            echo '🔒';
                        } elseif ($completada) {
                            echo '✅';
                        } else {
                            echo $leccion['icono'] ?: '📚';
                        }
                        ?>
                    </div>
                    <div class="lesson-info">
                        <h3><?php echo htmlspecialchars($leccion['titulo']); ?></h3>
                        <p><?php echo htmlspecialchars($leccion['descripcion']); ?></p>
                        
                        <?php if (!$bloqueada && !$completada): ?>
                            <div class="lesson-progress">
                                <div class="progress-bar-small">
                                    <div class="progress-fill" style="width: <?php echo $leccion['porcentaje']; ?>%"></div>
                                </div>
                                <span><?php echo $leccion['porcentaje']; ?>%</span>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($bloqueada): ?>
                            <p class="locked-message">🔒 Requiere <?php echo $leccion['puntos_requeridos']; ?> XP</p>
                        <?php endif; ?>
                    </div>
                    <div class="lesson-action">
                        <?php if (!$bloqueada): ?>
                            <a href="leccion.php?id=<?php echo $leccion['id']; ?>" class="btn-start">
                                <?php echo $completada ? 'Repasar' : ($leccion['porcentaje'] > 0 ? 'Continuar' : 'Iniciar'); ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script src="js/script.js"></script>
</body>
</html>