<?php
$page_title = "Page Not Found";
include 'includes/header.php';
?>

<section style="padding: 4rem 0; text-align: center;">
    <div class="container">
        <h1 style="font-size: 6rem; color: var(--primary-color); margin-bottom: 1rem;">404</h1>
        <h2 style="font-size: 2rem; color: var(--text-dark); margin-bottom: 1rem;">Page Not Found</h2>
        <p style="font-size: 1.1rem; color: var(--text-light); margin-bottom: 2rem;">
            Sorry, the page you're looking for doesn't exist or has been moved.
        </p>
        <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
            <a href="/index.php" class="btn">Go to Homepage</a>
            <a href="/games.php" class="btn btn-secondary">Browse Games</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
