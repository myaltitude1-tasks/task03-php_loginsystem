<?php
// The session and the database are needed BEFORE any HTML is printed,
// so a visitor who is not logged in can be sent to the login page.
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

if (!isset($_SESSION["userid"])) {
  header("location: login.php");
  exit();
}

require_once 'includes/dbh.inc.php';

// Look the logged in user up by the id saved in the session at login.
$sql = "SELECT usersId, usersName, usersEmail, usersUid FROM users WHERE usersId = ?;";
$stmt = mysqli_stmt_init($conn);

if (!mysqli_stmt_prepare($stmt, $sql)) {
  header("location: index.php?error=stmtfailed");
  exit();
}

mysqli_stmt_bind_param($stmt, "i", $_SESSION["userid"]);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

// The account was deleted while the session was still open.
if (!$user) {
  header("location: includes/logout.inc.php");
  exit();
}

// Small helper: print user text safely inside HTML.
function h($text)
{
  return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

// The avatar is a small poster. Its colour follows the user id (1 to 4, then repeats),
// and its letter is the first letter of the name.
$posters = ["fun", "serious", "exciting", "boring"];
$poster = $posters[$user["usersId"] % 4];
$initial = mb_strtoupper(mb_substr(trim($user["usersName"]) !== "" ? trim($user["usersName"]) : $user["usersUid"], 0, 1));

include_once 'header.php';
?>

<div class="wrapper">
  <section class="profile">
    <div class="profile-avatar poster-<?php echo $poster; ?>" aria-hidden="true"><?php echo h($initial); ?></div>

    <div class="profile-main">
      <p class="profile-status">Logged in</p>
      <h1><?php echo h($user["usersName"]); ?></h1>
      <p class="profile-handle">@<?php echo h($user["usersUid"]); ?></p>

      <dl class="profile-details">
        <div>
          <dt>Full name</dt>
          <dd><?php echo h($user["usersName"]); ?></dd>
        </div>
        <div>
          <dt>Username</dt>
          <dd><?php echo h($user["usersUid"]); ?></dd>
        </div>
        <div>
          <dt>Email</dt>
          <dd><?php echo h($user["usersEmail"]); ?></dd>
        </div>
        <div>
          <dt>Member number</dt>
          <dd>#<?php echo h($user["usersId"]); ?></dd>
        </div>
      </dl>

      <div class="profile-actions">
        <a class="button button-primary" href="blog.php">Find blogs</a>
        <a class="button button-ghost" href="includes/logout.inc.php">Log out</a>
      </div>
    </div>
  </section>
</div>

<?php include 'footer.php' ?>
