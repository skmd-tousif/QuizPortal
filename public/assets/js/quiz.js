let currentQuestion = 0;
let answered = new Set();
let timerInterval = null;

/* ===== INIT ===== */
document.addEventListener("DOMContentLoaded", function () {
    showQuestion(0);        // First question visible
    startTimer(900);       // 30 minutes = 1800 seconds
});

/* ===== QUESTION DISPLAY ===== */
function showQuestion(index) {
    const questions = document.querySelectorAll('.single-question');
    const navBtns = document.querySelectorAll('.question-nav button');

    questions.forEach((q, i) => {
        q.style.display = (i === index) ? 'block' : 'none';
    });

    navBtns.forEach((btn, i) => {
        btn.classList.toggle('active', i === index);
    });

    currentQuestion = index;
}

function nextQuestion() {
    if (currentQuestion < document.querySelectorAll('.single-question').length - 1) {
        showQuestion(currentQuestion + 1);
    }
}

function prevQuestion() {
    if (currentQuestion > 0) {
        showQuestion(currentQuestion - 1);
    }
}

/* ===== ANSWER TRACKING ===== */
function markAnswered(index) {
    answered.add(index);
    document.getElementById(`nav${index}`).classList.add("answered");
}

/* ===== FORM VALIDATION ===== */
document.getElementById("quizForm").addEventListener("submit", function (e) {
    const total = document.querySelectorAll('.single-question').length;

    // Block manual submit if unanswered
    if (answered.size < total && !this.dataset.autoSubmit) {
        e.preventDefault();
        alert("Please answer all questions before submitting.");
    }
});

/* ===== TIMER (FIXED & RELIABLE) ===== */
function startTimer(seconds) {
    const timerEl = document.getElementById("timer");

    if (!timerEl) {
        console.error("Timer element not found");
        return;
    }

    let remaining = seconds;

    timerEl.style.display = "block";

    timerInterval = setInterval(() => {
        const min = Math.floor(remaining / 60);
        const sec = remaining % 60;

        timerEl.innerText = `Time Left: ${min}:${sec.toString().padStart(2, '0')}`;

        if (remaining <= 0) {
            clearInterval(timerInterval);

            // Allow auto submit bypassing validation
            const form = document.getElementById("quizForm");
            form.dataset.autoSubmit = "true";
            form.submit();
        }

        remaining--;
    }, 1000);
}
