<?php
// header.php - top of every page (head, header, nav)
?>
<!doctype html>
<html>
  <head>
    <title><?= e($pageTitle ?? 'My Learning Website') ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <!-- Header -->
    <header>
      <h1>My Learning Website</h1>
      <nav>
        <a href="index.php#home">Home</a>
        <a href="index.php#courses">Courses</a>
        <a href="index.php#resources">Resources</a>
        <a href="index.php#media">Media</a>
        <a href="index.php#about">About</a>
        <a href="add.php">Add Course</a>
        <?php if (isset($_SESSION['user_id'])): ?>
          <a href="logout.php">Logout</a>
        <?php else: ?>
          <a href="login.php">Login</a>
          <a href="register.php">Register</a>
        <?php endif; ?>
      </nav>
    </header>

    <!-- Main Content -->
    <main>
