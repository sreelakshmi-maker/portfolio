
// Animated Typing Effect

const words = [
    "Software Developer",
    "AI Enthusiast",
    "Data Science Learner",
    "Creative Thinker"
];

let wordIndex = 0;
let charIndex = 0;
let deleting = false;

function typingEffect() {

    const typingElement = document.getElementById("typing");

    const currentWord = words[wordIndex];

    if (deleting) {
        charIndex--;
    } else {
        charIndex++;
    }

    typingElement.textContent = currentWord.substring(0, charIndex);

    let speed = deleting ? 60 : 100;

    if (!deleting && charIndex === currentWord.length) {
        deleting = true;
        speed = 1200;
    }

    else if (deleting && charIndex === 0) {
        deleting = false;
        wordIndex = (wordIndex + 1) % words.length;
        speed = 400;
    }

    setTimeout(typingEffect, speed);
}

typingEffect();


// Matrix Digital Rain Effect

const canvas = document.getElementById("matrix");
const ctx = canvas.getContext("2d");

let columns;
let drops;

function resizeCanvas() {

    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;

    columns = Math.floor(canvas.width / 18);

    drops = Array(columns).fill(1);
}

resizeCanvas();

window.addEventListener("resize", resizeCanvas);

const characters = "01ABCDEFGHIJKLMNOPQRSTUVWXYZ";

function drawMatrix() {

    ctx.fillStyle = "rgba(0, 0, 0, 0.08)";
    ctx.fillRect(0, 0, canvas.width, canvas.height);

    ctx.fillStyle = "#00ff66";
    ctx.font = "15px monospace";

    for (let i = 0; i < drops.length; i++) {

        const character = characters[
            Math.floor(Math.random() * characters.length)
        ];

        ctx.fillText(character, i * 18, drops[i] * 18);

        if (drops[i] * 18 > canvas.height && Math.random() > 0.975) {
            drops[i] = 0;
        }

        drops[i]++;
    }
}

setInterval(drawMatrix, 50);
