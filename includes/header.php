<link rel="stylesheet" href="/task2-apex/style.css">

<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Blog</title>
    <link rel="stylesheet" href="/task2-apex/style.css">
</head>
<body>
<div class="navbar">
    <a href="/task2-apex/index.php">Home</a>
    <a href="/task2-apex/posts/index.php">Posts</a>

    <?php if(isset($_SESSION['username'])): ?>
        <span>Welcome, <?= $_SESSION['username'] ?></span>
        <a href="/task2-apex/auth/logout.php">Logout</a>
    <?php else: ?>
        <a href="/task2-apex/auth/login.php">Login</a>
        <a href="/task2-apex/auth/register.php">Register</a>
    <?php endif; ?>
</div>

<div class="container">
