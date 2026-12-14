<?php
include_once 'header.php'
?>

<section class="signup-form">
  <h2>Sign Up</h2>
  <div class="signup-form-from">
    <form action="includes/signup.inc.php" method="post">
      <input type="text" name="name" placeholder="Full name...">
      <input type="text" name="email" placeholder="Email...">
      <input type="text" name="uid" placeholder="Username...">
      <input type="password" name="pwd" placeholder="Password...">
      <input type="password" name="pwdRepeat" placeholder="Repeate Password">
      <button type="submit" name="submit">Sign Up</button>
    </form>
  </div>
  <?php
  if (isset($_GET["error"])) {
    $err = $_GET["error"];
    if ($err === "emptyinput") {
      echo "<p>Please fill all fields </p>";
    } else
     if ($err === "invaliduid") {
      echo "<p>Choose Proper Username </p>";
    } else
     if ($err === "invalidemail") {
      echo "<p>Choose Proper Email </p>";
    } else
     if ($err === "passwordsdontmatch") {
      echo "<p>Password doesn't match </p>";
    } else
     if ($err === "usernametaken") {
      echo "<p>User Already exist in this name </p>";
    } else
     if ($err === "none") {
      echo "<p>Signed up sucessfully! </p>";
    }
  }
  ?>
</section>

<?php include 'footer.php' ?>