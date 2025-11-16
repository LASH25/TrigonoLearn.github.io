let currentQuestionIndex = 0;
let selectedAnswer = null;
let correctAnswers = 0;
let totalPoints = 0;

// Cargar la primera pregunta al iniciar
document.addEventListener('DOMContentLoaded', function() {
    if (typeof ejercicios !== 'undefined' && ejercicios && ejercicios.length > 0) {
        loadQuestion(currentQuestionIndex);
    } else {
        console.error('No hay ejercicios disponibles');
    }
});

function loadQuestion(index) {
    if (index >= ejercicios.length) {
        showCompletionModal();
        return;
    }
    
    const ejercicio = ejercicios[index];
    const exerciseArea = document.getElementById('exerciseArea');
    
    // Actualizar contador de preguntas
    document.getElementById('currentQuestion').textContent = index + 1;
    document.getElementById('totalQuestions').textContent = ejercicios.length;
    
    // Limpiar área de ejercicio
    exerciseArea.innerHTML = '';
    
    // Crear pregunta
    const questionDiv = document.createElement('div');
    questionDiv.className = 'exercise-question';
    questionDiv.textContent = ejercicio.pregunta;
    exerciseArea.appendChild(questionDiv);
    
    // Crear opciones
    const optionsDiv = document.createElement('div');
    optionsDiv.className = 'exercise-options';
    
    let opciones = [];
    try {
        opciones = JSON.parse(ejercicio.opciones);
    } catch (e) {
        console.error('Error parsing options:', e);
        opciones = [];
    }
    
    opciones.forEach((opcion, i) => {
        const optionBtn = document.createElement('button');
        optionBtn.className = 'option-btn';
        optionBtn.textContent = opcion;
        optionBtn.onclick = () => selectOption(optionBtn, opcion);
        optionsDiv.appendChild(optionBtn);
    });
    
    exerciseArea.appendChild(optionsDiv);
    
    // Botón de verificar
    const checkBtn = document.createElement('button');
    checkBtn.className = 'btn-check';
    checkBtn.id = 'btnCheck';
    checkBtn.textContent = 'Verificar Respuesta';
    checkBtn.disabled = true;
    checkBtn.onclick = checkAnswer;
    exerciseArea.appendChild(checkBtn);
    
    selectedAnswer = null;
}

function selectOption(button, answer) {
    // Remover selección previa
    document.querySelectorAll('.option-btn').forEach(btn => {
        btn.classList.remove('selected');
    });
    
    // Seleccionar nueva opción
    button.classList.add('selected');
    selectedAnswer = answer;
    
    // Habilitar botón de verificar
    document.getElementById('btnCheck').disabled = false;
}

async function checkAnswer() {
    if (!selectedAnswer) return;
    
    const ejercicio = ejercicios[currentQuestionIndex];
    
    // Deshabilitar botones mientras se verifica
    document.querySelectorAll('.option-btn').forEach(btn => btn.disabled = true);
    document.getElementById('btnCheck').disabled = true;
    
    try {
        const response = await fetch('responder.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                ejercicio_id: ejercicio.id,
                respuesta: selectedAnswer
            })
        });
        
        const result = await response.json();
        
        if (result.correcta) {
            correctAnswers++;
            totalPoints += result.puntos;
        }
        
        showFeedback(result);
        
    } catch (error) {
        console.error('Error:', error);
        alert('Error al verificar la respuesta. Por favor intenta de nuevo.');
        // Re-habilitar botones en caso de error
        document.querySelectorAll('.option-btn').forEach(btn => btn.disabled = false);
        document.getElementById('btnCheck').disabled = false;
    }
}

function showFeedback(result) {
    const modal = document.getElementById('feedbackModal');
    const icon = document.getElementById('feedbackIcon');
    const title = document.getElementById('feedbackTitle');
    const message = document.getElementById('feedbackMessage');
    
    if (result.correcta) {
        icon.textContent = '✅';
        icon.style.color = '#22C55E';
        title.textContent = '¡Correcto!';
        message.textContent = result.explicacion || 'Excelente trabajo.';
    } else {
        icon.textContent = '❌';
        icon.style.color = '#EF4444';
        title.textContent = 'Incorrecto';
        message.textContent = 'La respuesta correcta es: ' + result.respuesta_correcta + '. ' + (result.explicacion || '');
    }
    
    modal.classList.add('active');
    
    // Configurar botón de siguiente
    document.getElementById('btnNextQuestion').onclick = () => {
        modal.classList.remove('active');
        currentQuestionIndex++;
        loadQuestion(currentQuestionIndex);
    };
}

async function showCompletionModal() {
    // Guardar progreso de la lección
    try {
        await fetch('completar_leccion.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                leccion_id: leccionId,
                correctas: correctAnswers,
                total: ejercicios.length
            })
        });
    } catch (error) {
        console.error('Error al guardar progreso:', error);
    }
    
    // Mostrar modal de completado
    const modal = document.getElementById('completedModal');
    const accuracy = Math.round((correctAnswers / ejercicios.length) * 100);
    
    document.getElementById('correctAnswers').textContent = correctAnswers + ' / ' + ejercicios.length;
    document.getElementById('earnedPoints').textContent = totalPoints;
    document.getElementById('accuracy').textContent = accuracy + '%';
    
    modal.classList.add('active');
}