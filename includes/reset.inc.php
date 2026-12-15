<?php

if (isset($_POST["submit"])) {
  $selector = isset($_POST["selector"]) && is_string($_POST["selector"]) ? $_POST["selector"] : "";
  $validator = isset($_POST["validator"]) && is_string($_POST["validator"]) ? $_POST["validator"] : "";
  $pwd = isset($_POST["pwd"]) && is_string($_POST["pwd"]) ? $_POST["pwd"] : "";
  $pwdRepeat = isset($_POST["pwdRepeat"]) && is_string($_POST["pwdRepeat"]) ? $_POST["pwdRepeat"] : "";

  require_once 'dbh.inc.php';
  require_once 'functions.inc.php';
  require_once 'reset-functions.inc.php';

  // Back to the form, keeping the link's two codes.
  $back = "../reset-password.php?selector=" . urlencode($selector) . "&validator=" . urlencode($validator);

  // The link is checked again here, not only when the page was opened.
  $reset = findValidReset($conn, $selector, $validator);

  if ($reset === false) {
    header("location: " . $back);
    exit();
  }

  if (empty($pwd) || empty($pwdRepeat)) {
    header("location: " . $back . "&error=emptyinput");
    exit();
  }

  if (pwdMatch($pwd, $pwdRepeat) !== false) {
    header("location: " . $back . "&error=passwordsdontmatch");
    exit();
  }

  if (!setNewPassword($conn, $reset["pwdResetUserId"], $pwd)) {
    header("location: " . $back . "&error=stmtfailed");
    exit();
  }

  // A link works only once.
  deleteResets($conn, $reset["pwdResetUserId"]);

  header("location: ../login.php?error=none");
  exit();
} else {
  header("location: ../forgot-password.php");
  exit();
}
