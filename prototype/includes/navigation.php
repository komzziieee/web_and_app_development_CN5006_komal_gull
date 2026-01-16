<?php
require_once __DIR__ . '/../controllers/AuthController.php';
$isLoggedIn = AuthController::isLoggedIn();
?>
<div class="scroll-progress"></div>

<header class="header">
    <a href="<?php echo $base_url ?? '../'; ?>index.php" class="logo">M<span>C</span></a>

    <nav class="nav">
        <a href="<?php echo $base_url ?? '../'; ?>index.php#home">Home</a>
        <a href="<?php echo $base_url ?? '../'; ?>index.php#about">About</a>
        <a href="<?php echo $base_url ?? '../'; ?>index.php#gallery">Gallery</a>
        <a href="<?php echo $base_url ?? '../'; ?>index.php#campus">Campus</a>
        <a href="<?php echo $base_url ?? '../'; ?>index.php#map">Location</a>
        <?php if ($isLoggedIn): ?>
            <a href="<?php echo $base_url ?? '../'; ?>views/dashboard.php">Dashboard</a>
        <?php else: ?>
            <a href="<?php echo $base_url ?? '../'; ?>views/login.php">Login</a>
            <a href="<?php echo $base_url ?? '../'; ?>views/register.php">Register</a>
        <?php endif; ?>
    </nav>
    <div class="nav-toggle">
        <span></span>
        <span></span>
        <span></span>
    </div>
</header>