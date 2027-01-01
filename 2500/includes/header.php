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
                <?php endif; ?>
                <a class="nav-button" href="auth/logout.php">Logout</a>
            <?php else: ?>
                <a class="nav-button" href="auth/login.php">Login</a>
            <?php endif; ?>
        </div>
    </div>
</header>
