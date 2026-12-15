<?php
// Everything the "forgot password" feature needs.
// Used by forgot.inc.php, reset.inc.php and reset-password.php.

require_once __DIR__ . "/env.inc.php";

// ---------------------------------------------------------------
// SETTINGS
// ---------------------------------------------------------------

// These values come from the project's root .env file.
// Reset links are valid for one hour unless RESET_LIFETIME is changed.
$resetLifetime = (int) appEnv("RESET_LIFETIME", "3600");
define("RESET_LIFETIME", $resetLifetime > 0 ? $resetLifetime : 3600);

// This is for localhost debugging only. Keep it false on a live website.
define("RESET_SHOW_LINK_ON_PAGE", appEnvBool("RESET_SHOW_LINK_ON_PAGE", false));
// Detailed send results are displayed only for requests coming from localhost.
define("MAIL_DEBUG", appEnvBool("MAIL_DEBUG", false));

// Full project URL used in reset emails. It must be configured on a live site.
define("RESET_SITE_URL", trim(appEnv("RESET_SITE_URL", "")));

// ---------------------------------------------------------------
// HELPERS
// ---------------------------------------------------------------

function isLocalRequest()
{
  $addr = isset($_SERVER["REMOTE_ADDR"]) ? $_SERVER["REMOTE_ADDR"] : "";
  return $addr === "127.0.0.1" || $addr === "::1";
}

function resetShowLinkOnPage()
{
  return RESET_SHOW_LINK_ON_PAGE === true && isLocalRequest();
}

// Link to reset-password.php, e.g. http://localhost/phpproject01/reset-password.php?selector=..&validator=..
// Returns false when the site address is not known (see RESET_SITE_URL).
function resetBaseUrl()
{
  if (RESET_SITE_URL !== "") {
    return rtrim(RESET_SITE_URL, "/");
  }

  // Only trust the Host header while working on localhost,
  // otherwise a stranger could put his own website into the email.
  if (!isLocalRequest()) {
    return false;
  }

  $scheme = (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off") ? "https" : "http";
  $host = isset($_SERVER["HTTP_HOST"]) ? $_SERVER["HTTP_HOST"] : "localhost";
  // This file is called from includes/, so the project folder is one level up.
  $folder = rtrim(str_replace("\\", "/", dirname(dirname($_SERVER["SCRIPT_NAME"]))), "/");
  return $scheme . "://" . $host . $folder;
}

// The table is created the first time it is needed, so there is nothing
// to set up by hand.
function ensureResetTable($conn)
{
  $sql = "CREATE TABLE IF NOT EXISTS pwdreset (
    pwdResetId INT AUTO_INCREMENT PRIMARY KEY,
    pwdResetUserId INT NOT NULL,
    pwdResetSelector CHAR(16) NOT NULL,
    pwdResetToken CHAR(64) NOT NULL,
    pwdResetExpires BIGINT NOT NULL,
    INDEX (pwdResetSelector),
    INDEX (pwdResetUserId)
  );";
  return mysqli_query($conn, $sql);
}

function deleteResets($conn, $userId)
{
  $stmt = mysqli_stmt_init($conn);
  if (!mysqli_stmt_prepare($stmt, "DELETE FROM pwdreset WHERE pwdResetUserId = ?;")) {
    return false;
  }
  mysqli_stmt_bind_param($stmt, "i", $userId);
  $ok = mysqli_stmt_execute($stmt);
  mysqli_stmt_close($stmt);
  return $ok;
}

// Makes a new reset request for this user (an older one is removed).
// Returns ["selector" => ..., "validator" => ...] or false.
//
// The selector is public and only finds the row. The validator is the
// secret. Only a hash of the validator is saved, so a leaked database
// does not leak working reset links.
function createReset($conn, $userId)
{
  if (!ensureResetTable($conn) || !deleteResets($conn, $userId)) {
    return false;
  }

  $selector = bin2hex(random_bytes(8));
  $validator = bin2hex(random_bytes(32));
  $hash = hash("sha256", $validator);
  $expires = time() + RESET_LIFETIME;

  $stmt = mysqli_stmt_init($conn);
  $sql = "INSERT INTO pwdreset (pwdResetUserId, pwdResetSelector, pwdResetToken, pwdResetExpires) VALUES (?, ?, ?, ?);";
  if (!mysqli_stmt_prepare($stmt, $sql)) {
    return false;
  }
  mysqli_stmt_bind_param($stmt, "issi", $userId, $selector, $hash, $expires);
  $ok = mysqli_stmt_execute($stmt);
  mysqli_stmt_close($stmt);

  return $ok ? ["selector" => $selector, "validator" => $validator] : false;
}

// Checks a link. Returns the saved request (with pwdResetUserId) or false.
function findValidReset($conn, $selector, $validator)
{
  if (!is_string($selector) || !is_string($validator)) {
    return false;
  }
  if (!preg_match("/^[0-9a-f]{16}$/", $selector) || !preg_match("/^[0-9a-f]{64}$/", $validator)) {
    return false;
  }
  if (!ensureResetTable($conn)) {
    return false;
  }

  $stmt = mysqli_stmt_init($conn);
  $sql = "SELECT pwdResetUserId, pwdResetToken FROM pwdreset WHERE pwdResetSelector = ? AND pwdResetExpires >= ?;";
  if (!mysqli_stmt_prepare($stmt, $sql)) {
    return false;
  }
  $now = time();
  mysqli_stmt_bind_param($stmt, "si", $selector, $now);
  mysqli_stmt_execute($stmt);
  $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
  mysqli_stmt_close($stmt);

  if (!$row || !hash_equals($row["pwdResetToken"], hash("sha256", $validator))) {
    return false;
  }
  return $row;
}

function resetLink($reset)
{
  $base = resetBaseUrl();
  if ($base === false) {
    error_log("Password reset link was not created: set RESET_SITE_URL in .env.");
    return false;
  }
  return $base . "/reset-password.php?selector=" . $reset["selector"] . "&validator=" . $reset["validator"];
}

// Keep useful SMTP diagnostics while removing credentials, addresses, and
// reset-link secrets before displaying or logging them.
function sanitizeResetEmailDiagnostic($message, $link = "", $to = "")
{
  $sensitiveValues = array(
    appEnv("SMTP_USERNAME", ""),
    appEnv("SMTP_PASSWORD", ""),
    appEnv("MAIL_FROM_ADDRESS", ""),
    $to,
    $link
  );

  foreach ($sensitiveValues as $sensitiveValue) {
    if ($sensitiveValue !== "") {
      $message = str_replace($sensitiveValue, "[redacted]", $message);
    }
  }

  $message = preg_replace('/([?&](?:selector|validator)=)[^&\s]+/i', '$1[redacted]', $message);
  $message = preg_replace('/\b[0-9a-f]{64}\b/i', '[redacted]', $message);
  $message = preg_replace('/[\r\n\t]+/', ' ', $message);

  return trim($message);
}

function logResetEmailFailure($message)
{
  error_log("Password reset email failed: " . $message);
}

// Sends a password-reset message through the SMTP account in .env.
// Returns true only when PHPMailer reports that the message was accepted.
function sendResetEmail($to, $link, &$diagnostic = null)
{
  $diagnostic = "";
  $autoloadPath = dirname(__DIR__) . DIRECTORY_SEPARATOR . "vendor" . DIRECTORY_SEPARATOR . "autoload.php";

  if (!is_file($autoloadPath)) {
    $diagnostic = sanitizeResetEmailDiagnostic("Composer dependencies are missing. Run composer install.", $link, $to);
    logResetEmailFailure($diagnostic);
    return false;
  }

  require_once $autoloadPath;

  $requiredSettings = array("SMTP_HOST", "SMTP_USERNAME", "SMTP_PASSWORD", "MAIL_FROM_ADDRESS");
  $missingSettings = array();

  foreach ($requiredSettings as $setting) {
    if (trim((string) appEnv($setting, "")) === "") {
      $missingSettings[] = $setting;
    }
  }

  if (!empty($missingSettings)) {
    $diagnostic = sanitizeResetEmailDiagnostic("Missing .env settings: " . implode(", ", $missingSettings), $link, $to);
    logResetEmailFailure($diagnostic);
    return false;
  }

  $smtpHostname = trim(appEnv("SMTP_HOST"));
  $smtpIpv4 = gethostbyname($smtpHostname);
  if (
    $smtpIpv4 === $smtpHostname ||
    filter_var($smtpIpv4, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) === false
  ) {
    $diagnostic = sanitizeResetEmailDiagnostic(
      "Could not resolve SMTP hostname to an IPv4 address: " . $smtpHostname,
      $link,
      $to
    );
    logResetEmailFailure($diagnostic);
    return false;
  }

  $encryption = strtolower(trim(appEnv("SMTP_ENCRYPTION", "tls")));
  if ($encryption !== "tls" && $encryption !== "ssl") {
    $diagnostic = sanitizeResetEmailDiagnostic("SMTP_ENCRYPTION must be tls or ssl.", $link, $to);
    logResetEmailFailure($diagnostic);
    return false;
  }

  try {
    $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = $smtpIpv4;
    $mail->SMTPAuth = true;
    $mail->Username = appEnv("SMTP_USERNAME");
    $mail->Password = appEnv("SMTP_PASSWORD");
    $mail->Port = (int) appEnv("SMTP_PORT", "587");
    $mail->Timeout = 15;
    $mail->SMTPDebug = 0;
    $mail->CharSet = "UTF-8";
    $mail->SMTPOptions = array(
      "ssl" => array(
        "peer_name" => $smtpHostname,
        "verify_peer" => true,
        "verify_peer_name" => true,
        "allow_self_signed" => false,
        "SNI_enabled" => true,
        "SNI_server_name" => $smtpHostname
      )
    );

    if ($encryption === "ssl") {
      $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;
    } else {
      $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
    }

    $fromAddress = trim(appEnv("MAIL_FROM_ADDRESS"));
    $fromName = trim(appEnv("MAIL_FROM_NAME", "Blogs Password Reset"));
    $mail->setFrom($fromAddress, $fromName !== "" ? $fromName : "Blogs Password Reset");
    $mail->addAddress($to);
    $mail->Subject = "Reset your password";

    $safeLink = htmlspecialchars($link, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
    $mail->isHTML(true);
    $mail->Body = "<p>Someone asked to reset the password for this email address.</p>"
      . "<p><a href=\"" . $safeLink . "\">Reset your password</a></p>"
      . "<p>This link works for one hour. If you did not request this, you can ignore this email.</p>";
    $mail->AltBody = "Someone asked to reset the password for this email address.\r\n\r\n"
      . "Open this link to choose a new password. It works for one hour:\r\n"
      . $link . "\r\n\r\n"
      . "If you did not request this, you can ignore this email.";

    if (!$mail->send()) {
      $detail = trim((string) $mail->ErrorInfo);
      $diagnostic = sanitizeResetEmailDiagnostic(
        $detail !== "" ? $detail : "PHPMailer did not accept the message.",
        $link,
        $to
      );
      logResetEmailFailure($diagnostic);
      return false;
    }

    return true;
  } catch (\Throwable $exception) {
    $diagnostic = sanitizeResetEmailDiagnostic(
      get_class($exception) . ": " . $exception->getMessage(),
      $link,
      $to
    );
    logResetEmailFailure($diagnostic);
    return false;
  }
}

function setNewPassword($conn, $userId, $pwd)
{
  $stmt = mysqli_stmt_init($conn);
  if (!mysqli_stmt_prepare($stmt, "UPDATE users SET usersPwd = ? WHERE usersId = ?;")) {
    return false;
  }
  $hashedPWD = password_hash($pwd, PASSWORD_DEFAULT);
  mysqli_stmt_bind_param($stmt, "si", $hashedPWD, $userId);
  $ok = mysqli_stmt_execute($stmt);
  mysqli_stmt_close($stmt);
  return $ok;
}
