<?php
// Only start a session if profile.php (or another page) has not started one already.
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PHP Project 01</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/reset.css">
  <link rel="stylesheet" href="css/style.css">
</head>

<body>
  <nav>
    <div class="wrapper">
      <a href="index.php">
        <img src="img/logo-white.png" alt="Blogs logo">
      </a>
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="discover.php">About Us</a></li>
        <li><a href="blog.php">Find Blogs</a></li>
        <?php
        if (isset($_SESSION["useruid"])) {

          echo "<li><a href='profile.php'>Profile Page</a></li>";
          echo "<li><a href='includes/logout.inc.php'>Logout</a></li>";
        } else {
          echo "<li><a href='signup.php'>Sign up</a></li>";
          echo "<li><a href='login.php'>Log in</a></li>";
        }
        ?>
      </ul>
    </div>
  </nav>