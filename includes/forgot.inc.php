<?php

if (isset($_POST["submit"])) {
  $email = isset($_POST["email"]) && is_string($_POST["email"]) ? trim($_POST["email"]) : "";

  require_once 'dbh.inc.php';
  require_once 'functions.inc.php';
  require_once 'reset-functions.inc.php';

  if ($email === "") {
    header("location: ../forgot-password.php?error=emptyinput");
    exit();
  }

  if (invalidEmail($email) !== false) {
    header("location: ../forgot-password.php?error=invalidemail");
    exit();
  }

  if (session_status() === PHP_SESSION_NONE) {
    session_start();
  }

  $user = uidExists($conn, $email, $email);
  $mailDebug = MAIL_DEBUG && isLocalRequest();

  // Whether or not the email belongs to an account, the visitor sees the
  // same answer, so nobody can use this form to find out who has an account.
  if ($user !== false) {
    $reset = createReset($conn, $user["usersId"]);

    if ($reset === false) {
      header("location: ../forgot-password.php?error=stmtfailed");
      exit();
    }

    $link = resetLink($reset);

    if ($link !== false) {
      $mailDiagnostic = "";
      $emailSent = sendResetEmail($user["usersEmail"], $link, $mailDiagnostic);

      if ($mailDebug) {
        $_SESSION["maildebugresult"] = $emailSent
          ? "SMTP accepted the message for delivery. This confirms submission, not final inbox delivery."
          : "Email sending failed: " . ($mailDiagnostic !== "" ? $mailDiagnostic : "No diagnostic was returned.");
      }

      // Optional localhost-only fallback for debugging. Keep disabled on a live site.
      if (resetShowLinkOnPage()) {
        $_SESSION["devresetlink"] = $link;
      }
    } elseif ($mailDebug) {
      $_SESSION["maildebugresult"] = "Email was not sent because a reset link could not be created. Check RESET_SITE_URL and the PHP error log.";
    }
  } elseif ($mailDebug) {
    $_SESSION["maildebugresult"] = "No reset email was sent because this address does not match a registered account.";
  }

  header("location: ../forgot-password.php?error=none");
  exit();
} else {
  header("location: ../forgot-password.php");
  exit();
}
