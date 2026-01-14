<?php
// Get game parameter from URL
$game = isset($_GET['game']) ? $_GET['game'] : '';

// Define available games
$games = [
    'bingo-bash' => [
        'name' => 'Bingo Bash',
        'path' => 'bingo-bash-html5-game/game/index.html'
    ],
    'dice-game' => [
        'name' => 'Dice Game',
        'path' => 'dice-game-html5-game/game/index.html'
    ],
    'slot-machine' => [
        'name' => 'Slot Machine',
        'path' => 'slot-machine-html5-game/game/index.html'
    ],
    'lucky-wheels' => [
        'name' => 'Lucky Wheels',
        'path' => 'lucky-wheels-html5-game/game/index.html'
    ],
    'lottery-numbers' => [
        'name' => 'Lottery Numbers',
        'path' => 'lottery-numbers-html5-game/game/index.html'
    ],
    'jungle-scratch' => [
        'name' => 'Jungle Scratch',
        'path' => 'jungle-scratch-html5-game/game/index.html'
    ],
    'egypt-scratch' => [
        'name' => 'Egypt Scratch',
        'path' => 'jungle-scratch-html5-game/game/extended/index.html'
    ]
];

// Check if game exists
if (!isset($games[$game])) {
    header('Location: /games.php');
    exit;
}

$game_info = $games[$game];
$page_title = $game_info['name'];
include 'includes/header.php';
?>

<section class="game-container">
    <div class="container">
        <a href="/games.php" class="back-button">← Back to Games</a>
        
        <div class="game-header">
            <h1><?php echo htmlspecialchars($game_info['name']); ?></h1>
            <p style="color: var(--text-light);">Enjoy playing! Use your mouse on desktop or touch on mobile devices.</p>
        </div>

        <div class="game-frame-container">
            <iframe 
                src="/games/<?php echo htmlspecialchars($game_info['path']); ?>" 
                class="game-frame"
                allowfullscreen
                title="<?php echo htmlspecialchars($game_info['name']); ?>"
            ></iframe>
        </div>

        <div style="text-align: center; margin-top: 2rem;">
            <a href="/games.php" class="btn">Play Another Game</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
