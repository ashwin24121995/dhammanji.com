<?php
$page_title = "All Games";
include 'includes/header.php';
?>

<section class="games-section">
    <div class="container">
        <h1 class="section-title">All Games</h1>
        <p style="text-align: center; max-width: 700px; margin: 0 auto 3rem; color: var(--text-light); font-size: 1.1rem;">
            Explore our complete collection of free online games. Click on any game to start playing instantly!
        </p>
        
        <div class="games-grid">
            <a href="/play.php?game=bingo-bash" class="game-card">
                <img src="/games/bingo-bash-html5-game/preview/02_preview_landing.jpg" alt="Bingo Bash" class="game-card-image">
                <div class="game-card-content">
                    <h3>Bingo Bash</h3>
                    <p>A classic bingo game where players match numbers on a 5x5 card with numbers drawn at random. Complete rows, columns, or diagonals to win!</p>
                    <span class="btn btn-secondary">Play Now</span>
                </div>
            </a>

            <a href="/play.php?game=dice-game" class="game-card">
                <img src="/games/dice-game-html5-game/preview/02_preview_landing.jpg" alt="Dice Game" class="game-card-image">
                <div class="game-card-content">
                    <h3>Dice Game</h3>
                    <p>Roll three dice and place your bets on different outcomes. Will you predict the winning combination? Test your luck and strategy!</p>
                    <span class="btn btn-secondary">Play Now</span>
                </div>
            </a>

            <a href="/play.php?game=slot-machine" class="game-card">
                <img src="/games/slot-machine-html5-game/preview/02_preview_landing.jpg" alt="Slot Machine" class="game-card-image">
                <div class="game-card-content">
                    <h3>Slot Machine</h3>
                    <p>Pull the lever and watch the reels spin! Match symbols across paylines to win big in this classic casino-style slot machine game.</p>
                    <span class="btn btn-secondary">Play Now</span>
                </div>
            </a>

            <a href="/play.php?game=lucky-wheels" class="game-card">
                <img src="/games/lucky-wheels-html5-game/preview/02_preview_landing.jpg" alt="Lucky Wheels" class="game-card-image">
                <div class="game-card-content">
                    <h3>Lucky Wheels</h3>
                    <p>Spin the colorful wheel of fortune and see where it lands. Each spin brings new excitement and surprises!</p>
                    <span class="btn btn-secondary">Play Now</span>
                </div>
            </a>

            <a href="/play.php?game=lottery-numbers" class="game-card">
                <img src="/games/lottery-numbers-html5-game/preview/02_preview_landing.jpg" alt="Lottery Numbers" class="game-card-image">
                <div class="game-card-content">
                    <h3>Lottery Numbers</h3>
                    <p>Pick your lucky numbers and wait for the draw. Will your numbers match the winning combination? Find out now!</p>
                    <span class="btn btn-secondary">Play Now</span>
                </div>
            </a>

            <a href="/play.php?game=jungle-scratch" class="game-card">
                <img src="/games/jungle-scratch-html5-game/preview/02_preview_landing.jpg" alt="Jungle Scratch" class="game-card-image">
                <div class="game-card-content">
                    <h3>Jungle Scratch</h3>
                    <p>Scratch away the jungle-themed cards to reveal hidden symbols. Match three symbols to win exciting prizes!</p>
                    <span class="btn btn-secondary">Play Now</span>
                </div>
            </a>

            <a href="/play.php?game=egypt-scratch" class="game-card">
                <img src="/games/jungle-scratch-html5-game/preview/02_preview_landing.jpg" alt="Egypt Scratch" class="game-card-image">
                <div class="game-card-content">
                    <h3>Egypt Scratch</h3>
                    <p>Journey to ancient Egypt and uncover hidden treasures! Scratch the cards to reveal mysterious Egyptian symbols and win.</p>
                    <span class="btn btn-secondary">Play Now</span>
                </div>
            </a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
