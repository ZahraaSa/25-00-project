<?php
$activePage = $activePage ?? '';
?>
<header class="site-navbar admin-navbar">
    <div class="container navbar-inner">
        <a href="dashboard.php" class="site-logo">25:00</a>
        <nav class="site-nav admin-nav" aria-label="Admin navigation">
            <a href="dashboard.php" <?= $activePage === 'dashboard' ? 'aria-current="page"' : '' ?>>Dashboard</a>
            <a href="halls.php" <?= $activePage === 'halls' ? 'aria-current="page"' : '' ?>>Halls</a>
            <a href="bookings.php" <?= $activePage === 'bookings' ? 'aria-current="page"' : '' ?>>Bookings</a>
            <a href="news.php" <?= $activePage === 'news' ? 'aria-current="page"' : '' ?>>News</a>
        </nav>
        <div class="nav-account admin-account">
            <a class="nav-button" href="../index.php">View Website</a>
            <a class="nav-button" href="../auth/logout.php">Logout</a>
        </div>
    </div>
</header>