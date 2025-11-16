<?php
require_once 'config.php';

// Si ya está logueado, redirigir al dashboard
if (isLoggedIn()) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TrigonoLearn - Aprende Trigonometría de Forma Divertida</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="landing-page">
    <div class="container">
        <header class="hero">
            <div class="logo-icon">△</div>
            <h1>Aprende Trigonometría<br><span class="highlight">de Forma Divertida</span></h1>
            <p class="subtitle">
                Domina los conceptos de trigonometría con ejercicios interactivos,<br>
                progreso gamificado y lecciones diseñadas para aprender jugando.
            </p>
            <button class="btn-primary" onclick="window.location.href='login.php'">
                🚀 Comenzar Ahora
            </button>
        </header>

        <section class="features">
            <div class="feature-card">
                <div class="feature-icon">🧠</div>
                <h3>Lecciones Progresivas</h3>
                <p>Avanza a tu ritmo con lecciones estructuradas</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">△</div>
                <h3>Ejercicios Interactivos</h3>
                <p>Practica con problemas dinámicos y divertidos</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🏆</div>
                <h3>Sistema Gamificado</h3>
                <p>Gana XP, logra rachas y desbloquea medallas</p>
            </div>
        </section>
    </div>
</body>
</html>