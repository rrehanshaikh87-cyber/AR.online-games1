// game2/script.js
const choices = ['rock', 'paper', 'scissors'];
const playerScoreEl = document.getElementById('player-score');
const computerScoreEl = document.getElementById('computer-score');
const resultEl = document.getElementById('result');
const choiceButtons = document.querySelectorAll('.choice');
const resetBtn = document.getElementById('reset-score');

let playerScore = 0;
let computerScore = 0;

choiceButtons.forEach(button => {
    button.addEventListener('click', () => {
        const playerChoice = button.getAttribute('data-choice');
        const computerChoice = choices[Math.floor(Math.random() * 3)];
        
        const winner = getWinner(playerChoice, computerChoice);
        
        if (winner === 'player') {
            playerScore++;
            resultEl.textContent = `You: ${playerChoice} | Computer: ${computerChoice} | You Win! 🎉`;
            resultEl.style.color = '#28a745';
        } else if (winner === 'computer') {
            computerScore++;
            resultEl.textContent = `You: ${playerChoice} | Computer: ${computerChoice} | Computer Wins! 💻`;
            resultEl.style.color = '#dc3545';
        } else {
            resultEl.textContent = `You: ${playerChoice} | Computer: ${computerChoice} | It's a Draw! 🤝`;
            resultEl.style.color = '#ffc107';
        }

        playerScoreEl.textContent = playerScore;
        computerScoreEl.textContent = computerScore