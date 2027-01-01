<?php
session_start();
session_destroy(); 
header("Location: auth/login.php"); 
exit();
?> 

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="/25-00/assets/css/style.css">
<link rel="stylesheet" href="/25-00/assets/css/components.css">
<link rel="stylesheet" href="/25-00/assets/css/responsive.css">
