// -------------------- NAVIGATION --------------------
function goToPage(level) {
    if (level === "low") {
        window.location.href = "low.html";
    }
    else if (level === "medium") {
        window.location.href = "medium.html";
    }
    else if (level === "high") {
        window.location.href = "high.html";
    }
}

function goBack() {
    window.location.href = "stress.html";
}


// -------------------- TIMER (LOW PAGE) --------------------
function startTimer() {
    let time = 120;
    let timerDisplay = document.getElementById("timer");

    let countdown = setInterval(() => {
        timerDisplay.innerHTML = "Time left: " + time + " sec";
        time--;

        if (time < 0) {
            clearInterval(countdown);
            timerDisplay.innerHTML = "Time's up! 😊";
        }
    }, 1000);
}


// -------------------- BREATHING (MEDIUM PAGE) --------------------
let breathingStarted = false;
let breathingInterval;

function startBreathing() {
    if (breathingStarted) return;
    breathingStarted = true;

    let circle = document.getElementById("breathing-circle");
    let text = document.getElementById("breathing-text");

    let inhale = true;

    breathingInterval = setInterval(() => {
        if (inhale) {
            text.innerHTML = "Inhale...";
            circle.style.transform = "scale(1.5)";
        } else {
            text.innerHTML = "Exhale...";
            circle.style.transform = "scale(1)";
        }
        inhale = !inhale;
    }, 4000);
}
function stopBreathing() {
    clearInterval(breathingInterval);
    breathingStarted = false;

    let text = document.getElementById("breathing-text");
    let circle = document.getElementById("breathing-circle");

    if (text) text.innerHTML = "Breathing stopped";
    if (circle) circle.style.transform = "scale(1)";
}

// -------------------- MUSIC (MEDIUM PAGE) --------------------
function playMusic() {
    stopBreathing(); // stop breathing first

    let music = document.getElementById("music");
    music.play();
}

function pauseMusic() {
    let music = document.getElementById("music");
    music.pause();
}


let score = 0;
let gameRunning = false;

function startGame() {
    score = 0;
    gameRunning = true;

    document.getElementById("score").innerHTML = "Score: 0";

    setTimeout(() => {
        gameRunning = false;
        alert("Game Over! Your score: " + score);
    }, 10000);
}

function increaseScore() {
    if (gameRunning) {
        score++;
        document.getElementById("score").innerHTML = "Score: " + score;
    }
}