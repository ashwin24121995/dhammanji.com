<?php
$page_title = "Home";
include 'includes/header.php';
?>

<section class="hero">
    <div class="container">
        <h1>Welcome to Dhammanji Gaming Portal</h1>
        <p>Experience the thrill of free online gaming with our collection of exciting gamble-themed games. Play anytime, anywhere, completely free!</p>
        <a href="/games.php" class="btn">Explore All Games</a>
    </div>
</section>

<section class="games-section">
    <div class="container">
        <h2 class="section-title">Featured Games</h2>
        <div class="games-grid">
            <a href="/play.php?game=bingo-bash" class="game-card">
                <img src="/games/bingo-bash-html5-game/preview/02_preview_landing.jpg" alt="Bingo Bash" class="game-card-image">
                <div class="game-card-content">
                    <h3>Bingo Bash</h3>
                    <p>Match numbers on your 5x5 card and complete rows, columns, or diagonals to win!</p>
                    <span class="btn btn-secondary">Play Now</span>
                </div>
            </a>

            <a href="/play.php?game=dice-game" class="game-card">
                <img src="/games/dice-game-html5-game/preview/02_preview_landing.jpg" alt="Dice Game" class="game-card-image">
                <div class="game-card-content">
                    <h3>Dice Game</h3>
                    <p>Roll three dice and place your bets on the outcome. Test your luck!</p>
                    <span class="btn btn-secondary">Play Now</span>
                </div>
            </a>

            <a href="/play.php?game=slot-machine" class="game-card">
                <img src="/games/slot-machine-html5-game/preview/02_preview_landing.jpg" alt="Slot Machine" class="game-card-image">
                <div class="game-card-content">
                    <h3>Slot Machine</h3>
                    <p>Spin the reels and match symbols to win big in this classic slot game!</p>
                    <span class="btn btn-secondary">Play Now</span>
                </div>
            </a>

            <a href="/play.php?game=lucky-wheels" class="game-card">
                <img src="/games/lucky-wheels-html5-game/preview/02_preview_landing.jpg" alt="Lucky Wheels" class="game-card-image">
                <div class="game-card-content">
                    <h3>Lucky Wheels</h3>
                    <p>Spin the wheel of fortune and see where it lands. Feeling lucky?</p>
                    <span class="btn btn-secondary">Play Now</span>
                </div>
            </a>

            <a href="/play.php?game=lottery-numbers" class="game-card">
                <img src="/games/lottery-numbers-html5-game/preview/02_preview_landing.jpg" alt="Lottery Numbers" class="game-card-image">
                <div class="game-card-content">
                    <h3>Lottery Numbers</h3>
                    <p>Pick your lucky numbers and see if they match the winning combination!</p>
                    <span class="btn btn-secondary">Play Now</span>
                </div>
            </a>

            <a href="/play.php?game=jungle-scratch" class="game-card">
                <img src="/games/jungle-scratch-html5-game/preview/02_preview_landing.jpg" alt="Jungle Scratch" class="game-card-image">
                <div class="game-card-content">
                    <h3>Jungle Scratch</h3>
                    <p>Scratch the cards to reveal hidden symbols and win exciting prizes!</p>
                    <span class="btn btn-secondary">Play Now</span>
                </div>
            </a>

            <a href="/play.php?game=egypt-scratch" class="game-card">
                <img src="/games/jungle-scratch-html5-game/preview/02_preview_landing.jpg" alt="Egypt Scratch" class="game-card-image">
                <div class="game-card-content">
                    <h3>Egypt Scratch</h3>
                    <p>Uncover ancient Egyptian treasures in this exciting scratch card game!</p>
                    <span class="btn btn-secondary">Play Now</span>
                </div>
            </a>
        </div>
    </div>
</section>

<section class="about-section" style="background-color: var(--light-green); padding: 3rem 0;">
    <div class="container">
        <h2 class="section-title">Why Choose Dhammanji?</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; text-align: center;">
            <div>
                <h3 style="color: var(--primary-color); margin-bottom: 1rem;">🎮 Free to Play</h3>
                <p>All games are completely free with no hidden costs or in-app purchases.</p>
            </div>
            <div>
                <h3 style="color: var(--primary-color); margin-bottom: 1rem;">📱 Fully Responsive</h3>
                <p>Play seamlessly on any device - desktop, tablet, or mobile.</p>
            </div>
            <div>
                <h3 style="color: var(--primary-color); margin-bottom: 1rem;">🎯 No Registration</h3>
                <p>Jump right in and start playing without creating an account.</p>
            </div>
            <div>
                <h3 style="color: var(--primary-color); margin-bottom: 1rem;">🔒 Safe & Secure</h3>
                <p>Your privacy is our priority. We don't collect personal data.</p>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
