<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Dhammanji Gaming Portal - Play free online gamble games including Bingo Bash, Dice Game, Slot Machine, and more!">
    <meta name="keywords" content="free games, online games, bingo, dice game, slot machine, scratch cards, lottery, wheel of fortune">
    <title><?php echo isset($page_title) ? $page_title . ' - Dhammanji' : 'Dhammanji Gaming Portal'; ?></title>
    <link rel="stylesheet" href="/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <header class="site-header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <a href="/index.php">
                        <h1>Dhammanji</h1>
                    </a>
                </div>
                <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Toggle menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
                <nav class="main-nav" id="mainNav">
                    <ul>
                        <li><a href="/index.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'class="active"' : ''; ?>>Home</a></li>
                        <li><a href="/games.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'games.php') ? 'class="active"' : ''; ?>>Games</a></li>
                        <li><a href="/about.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'about.php') ? 'class="active"' : ''; ?>>About</a></li>
                        <li><a href="/contact.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'contact.php') ? 'class="active"' : ''; ?>>Contact</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>
    <main class="main-content">
