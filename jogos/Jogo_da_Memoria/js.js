document.addEventListener('DOMContentLoaded', () => {
    let cards = [];
    let flippedCards = [];
    let matchedCards = [];
    let moves = 0;
    let isGameOver = false;

    const emoticons = ['😊', '🚀', '🍕', '🎧', '🐶', '🌟', '⚽', '🏎️','🤯'];
    const board = document.getElementById('board');
    const movesElement = document.getElementById('moves');
    const resetButton = document.getElementById('resetButton');

    function initializeGame() {
        const shuffledCards = shuffle([...emoticons, ...emoticons]);
        cards = shuffledCards.map((value, index) => ({ id: index, value, isFlipped: false }));
        renderBoard();
        flippedCards = [];
        matchedCards = [];
        moves = 0;
        isGameOver = false;
        movesElement.textContent = `Movimentos: ${moves}`;
        resetButton.style.display = 'none';
    }

    function shuffle(array) {
        return array.sort(() => Math.random() - 0.5);
    }

    function handleCardClick(id) {
        const card = cards.find(c => c.id === id);

        if (flippedCards.length === 2 || card.isFlipped || matchedCards.includes(card.value)) {
            return;
        }

        card.isFlipped = true;
        flippedCards.push(card);
        renderBoard();

        // realiza os movimentos a partir do click
        if (flippedCards.length === 2) {
            moves++;
            movesElement.textContent = `Movimentos: ${moves}`;

            // revela a carta
            if (flippedCards[0].value === flippedCards[1].value) {
                matchedCards.push(flippedCards[0].value);
                flippedCards = [];

                //mensagem de vitória
                if (matchedCards.length === cards.length / 2) {
                    isGameOver = true;
                    resetButton.style.display = 'block';
                    alert('Parabéns! Você encontrou todos os pares!');
                }
            // quando são cosideradas diferentes
            } else {
                setTimeout(() => {
                    cards = cards.map(c => ({
                        ...c,
                        isFlipped: flippedCards.includes(c) ? false : c.isFlipped
                    }));
                    flippedCards = [];
                    renderBoard();
                }, 1000);
            }
        }
    }

    // retorna a "carta" a estado de oringem apos "vira-la"
    function renderBoard() {
        board.innerHTML = '';
        cards.forEach(card => {
            const cardElement = document.createElement('div');
            cardElement.className = `card ${card.isFlipped || matchedCards.includes(card.value) ? 'flipped' : ''}`;
            cardElement.textContent = card.isFlipped || matchedCards.includes(card.value) ? card.value : '?';
            cardElement.addEventListener('click', () => handleCardClick(card.id));
            board.appendChild(cardElement);
        });
    }

    // botão de reset para recarregar a página apos vencer
    resetButton.addEventListener('click', () => {
        location.reload();
    });

    initializeGame();
});
