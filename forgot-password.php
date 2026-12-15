<?php
require_once 'includes/reset-functions.inc.php';
include_once 'header.php'
?>

<section class="signup-form">
  <h2>Forgot password</h2>
  <div class="signup-form-from">
    <p class="form-note">Enter the email you signed up with. We will send you a link to choose a new password.</p>
    <form action="includes/forgot.inc.php" method="post">
      <input type="email" name="email" placeholder="Email..." autocomplete="email">
      <button type="submit" name="submit">Send reset link</button>
    </form>
    <a class="form-link form-link-center" href="login.php">Back to log in</a>
  </div>
  <?php
  if (isset($_GET["error"])) {
    $err = $_GET["error"];
    if ($err === "emptyinput") {
      echo "<p>Please enter your email </p>";
    } else
     if ($err === "invalidemail") {
      echo "<p>That does not look like an email address </p>";
    } else
     if ($err === "stmtfailed") {
      echo "<p>Something went wrong. Please try again </p>";
    } else
     if ($err === "none") {
      echo "<p>If that email belongs to an account and email delivery is configured, a reset link will be sent. It works for 1 hour. </p>";
    }
  }

  // Detailed status is available only when explicitly enabled and the request is local.
  if (isset($_SESSION["maildebugresult"])) {
    if (MAIL_DEBUG && isLocalRequest()) {
      $mailDebugResult = htmlspecialchars($_SESSION["maildebugresult"], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
      echo "<p class='form-note'>Mail debug: " . $mailDebugResult . "</p>";
    }
    unset($_SESSION["maildebugresult"]);
  }

  // Optional local-only debugging link. It is disabled by default in .env.
  if (isset($_SESSION["devresetlink"])) {
    $devLink = htmlspecialchars($_SESSION["devresetlink"], ENT_QUOTES, 'UTF-8');
    unset($_SESSION["devresetlink"]);
    echo "<p><span>Local debugging link: <a href='" . $devLink . "'>Open the password reset page</a></span></p>";
  }
  ?>
</section>

<?php include 'footer.php' ?>
