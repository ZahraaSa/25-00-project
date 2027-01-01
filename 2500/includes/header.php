<?php
if (isset($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'user' && empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<header class="site-navbar">
    <div class="container navbar-inner">
        <a href="index.php" class="site-logo">25:00</a>
        <nav class="site-nav">
            <a href="index.php">Home</a>
            <a href="products.php">Our Halls</a>
            <a href="index.php#about">About</a>
            <a href="index.php#news">News</a>
            <a href="index.php#gallery">Gallery</a>
            <a href="index.php#contact">Contact</a>
        </nav>
        <div class="nav-account">
            <?php if (isset($_SESSION['user_id'])): ?>
                <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                    <a class="nav-button" href="admin/dashboard.php">Dashboard</a>
                <?php else: ?>
                    <form method="post" action="auth/delete-account.php"
                          onsubmit="return confirm('Are you sure you want to permanently delete your account? This action cannot be undone.');"
                          style="display:inline;">
                        <input type="hidden" name="csrf_token"
                               value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                        <button type="submit" class="nav-button"
                                style="background:transparent; border:1px solid #D45B65; color:#D45B65; cursor:pointer;">
                            Delete Account
                        </button>
                    </form>
                <?php endif; ?>
                <a class="nav-button" href="auth/logout.php">Logout</a>
            <?php else: ?>
                <a class="nav-button" href="auth/login.php">Login</a>
            <?php endif; ?>
        </div>
    </div>
</header>
