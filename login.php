<?php
include_once 'header.php'
?>

<section class="signup-form">
  <h2>Sign Up</h2>
  <div class="signup-form-from">
    <form action="includes/login.inc.php" method="post">
      <input type="text" name="uid" placeholder="Username/Email...">
      <input type="password" name="pwd" placeholder="Password...">
      <a class="form-link" href="forgot-password.php">Forgot your password?</a>
      <button type="submit" name="submit">Login</button>
    </form>
  </div>
  <?php
  if (isset($_GET["error"])) {
    $err = $_GET["error"];
    if ($err === "emptyinput") {
      echo "<p>Please fill all fields </p>";
    } else
     if ($err === "wronglogin") {
      echo "<p>Incorrect login credential </p>";
    } else
     if ($err === "none") {
      echo "<p>Password changed! You can log in now. </p>";
    }
  }
  ?>
</section>

<?php include 'footer.php' ?>