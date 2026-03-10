// game3/script.js

// Game variables
let randomNumber;
let attempts = 0;
let bestScore = Infinity;

// DOM elements
const guessInput = document.getElementById('guess-input');
const submitBtn = document.getElementById('submit-btn');
const messageEl = document.getElementById('message');
const attemptsEl = document.getElementById('attempts');
const bestScoreEl = document.getElementById('best-score');
const restartBtn = document.getElementById('restart-btn');

// Initialize game
function initGame() {
    randomNumber = Math.floor(Math.random() * 100) + 1;
    attempts = 0;
    attemptsEl.textContent = attempts;
    messageEl.textContent = "Start guessing!";
    messageEl.className = '';
    guessInput.value = '';
    guessInput.disabled = false;
    submitBtn.disabled = false;
    console.log("Random number (for testing):", randomNumber);
}

// Check the guess
function checkGuess() {
    const userGuess = parseInt(guessInput.value);
    
    // Validate input
    if (isNaN(userGuess) || userGuess < 1 || userGuess > 100) {
        messageEl.textContent = "Please enter a valid number between 1 and 100!";
        messageEl.className = 'message-wrong';
        return;
    }

    attempts++;
    attemptsEl.textContent = attempts;

    // Check guess
    if (userGuess === randomNumber) {
        messageEl.textContent = `🎉 Congratulations! You got it in ${attempts} attempts!`;
        messageEl.className = 'message-correct';
        
        // Update best score
        if (attempts < bestScore) {
            bestScore = attempts;
            bestScoreEl.textContent = bestScore;
        }
        
        guessInput.disabled = true;
        submitBtn.disabled = true;
        
    } else if (userGuess < randomNumber) {
        messageEl.textContent = "📉 Too low! Try a higher number.";
        messageEl.className = 'message-wrong';
    } else {
        messageEl.textContent = "📈 Too high! Try a lower number.";
        messageEl.className = 'message-wrong';
    }
    
    guessInput.value = '';
    guessInput.focus();
}

// Event listeners
submitBtn.addEventListener('click', checkGuess);

// Allow pressing Enter to submit
guessInput.addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        checkGuess();
    }
});

restartBtn.addEventListener('click', initGame);

// Start the game when page loads
initGame();