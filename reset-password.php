<?php
// This page has a secret code in its address: do not pass it on to other sites or keep a copy in the cache.
header("Referrer-Policy: no-referrer");
header("Cache-Control: no-store");

include_once 'header.php';
require_once 'includes/dbh.inc.php';
require_once 'includes/reset-functions.inc.php';

// The two codes from the link in the email.
$selector = isset($_GET["selector"]) ? $_GET["selector"] : "";
$validator = isset($_GET["validator"]) ? $_GET["validator"] : "";

$reset = findValidReset($conn, $selector, $validator);
?>

<section class="signup-form">
  <?php if ($reset === false) { ?>

    <h2>Link expired</h2>
    <p>This reset link has expired or was already used </p>
    <div class="signup-form-from">
      <a class="form-link" href="forgot-password.php">Get a new link</a>
    </div>

  <?php } else { ?>

    <h2>New password</h2>
    <div class="signup-form-from">
      <form action="includes/reset.inc.php" method="post">
        <input type="hidden" name="selector" value="<?php echo htmlspecialchars($selector, ENT_QUOTES, 'UTF-8'); ?>">
        <input type="hidden" name="validator" value="<?php echo htmlspecialchars($validator, ENT_QUOTES, 'UTF-8'); ?>">
        <input type="password" name="pwd" placeholder="New password..." autocomplete="new-password">
        <input type="password" name="pwdRepeat" placeholder="Repeat new password..." autocomplete="new-password">
        <button type="submit" name="submit">Change password</button>
      </form>
    </div>
    <?php
    if (isset($_GET["error"])) {
      $err = $_GET["error"];
      if ($err === "emptyinput") {
        echo "<p>Please fill both fields </p>";
      } else
       if ($err === "passwordsdontmatch") {
        echo "<p>Passwords do not match </p>";
      } else
       if ($err === "stmtfailed") {
        echo "<p>Something went wrong. Please try again </p>";
      }
    }
    ?>

  <?php } ?>
</section>

<?php include 'footer.php' ?>
