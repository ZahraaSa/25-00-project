<?php
$siteBase = $siteBase ?? '';
?>
<footer class="site-footer" id="contact">
    <div class="container footer-grid">
        <div class="footer-brand">
            <a href="<?= htmlspecialchars($siteBase, ENT_QUOTES, 'UTF-8') ?>index.php" class="site-logo">25:00</a>
            <p>Beyond the Ordinary Hour.</p>
        </div>
        <div class="footer-links">
            <h3>Quick Links</h3>
            <a href="<?= htmlspecialchars($siteBase, ENT_QUOTES, 'UTF-8') ?>index.php">Home</a>
            <a href="<?= htmlspecialchars($siteBase, ENT_QUOTES, 'UTF-8') ?>products.php">Our Halls</a>
            <a href="<?= htmlspecialchars($siteBase, ENT_QUOTES, 'UTF-8') ?>index.php#about">About Us</a>
            <a href="<?= htmlspecialchars($siteBase, ENT_QUOTES, 'UTF-8') ?>index.php#gallery">Gallery</a>
        </div>
        <div class="footer-contact">
            <h3>Contact</h3>
            <a href="mailto:zahorty.1@gmail.com">zahorty.1@gmail.com</a>
            <a href="tel:+963944123456">+963 944 123 456</a>
            <a href="https://maps.app.goo.gl/DhSa851rxK6LK1SG8" target="_blank" rel="noopener noreferrer">123 Main Street, Damascus, Syria</a>
        </div>
    </div>
    <div class="container footer-bottom">
        &copy; 2026 25:00. All Rights Reserved.
    </div>
</footer>