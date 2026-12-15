<?php
include_once 'header.php';
?>

<div class="wrapper">
  <div class="page-head">
    <h1>About Us</h1>
    <p>Blogs is a place to read and write about anything. We sort posts by mood instead of topic, so you can find the right kind of read for right now.</p>
  </div>

  <section class="about-moods">
    <h2>Pick a mood, not a topic</h2>
    <div class="mood-grid">
      <div class="mood poster-fun">
        <h3>Fun</h3>
        <p>Jokes, hobbies and small joys. Nobody is keeping score.</p>
      </div>
      <div class="mood poster-serious">
        <h3>Serious</h3>
        <p>Long reads and honest opinions about things that deserve a second thought.</p>
      </div>
      <div class="mood poster-exciting">
        <h3>Exciting</h3>
        <p>Trips, launches and big days, written while the feeling is still fresh.</p>
      </div>
      <div class="mood poster-boring">
        <h3>Boring</h3>
        <p>Checklists, receipts and how-tos. Useful, and not ashamed of it.</p>
      </div>
    </div>
  </section>

  <section class="about-steps">
    <h2>How it works</h2>
    <ol class="steps">
      <li>
        <h3>Create an account</h3>
        <p>Sign up with your name, an email address and a username. It takes under a minute.</p>
      </li>
      <li>
        <h3>Write and pick a mood</h3>
        <p>Give your post one of the four moods so readers know what they are getting into.</p>
      </li>
      <li>
        <h3>Get found</h3>
        <p>Readers browse and search on the Find Blogs page, and your post shows up under its mood.</p>
      </li>
    </ol>
  </section>

  <div class="cta-band">
    <?php
    if (isset($_SESSION["useruid"])) {
      echo "<h2>Your profile is waiting</h2>";
      echo "<p>Check your details, or see what other people are writing.</p>";
      echo "<div class='cta-actions'>";
      echo "<a class='button button-yellow' href='profile.php'>Open my profile</a>";
      echo "<a class='button button-line' href='blog.php'>Find blogs</a>";
      echo "</div>";
    } else {
      echo "<h2>Ready to start?</h2>";
      echo "<p>Make an account to join in, or log in if you already have one.</p>";
      echo "<div class='cta-actions'>";
      echo "<a class='button button-yellow' href='signup.php'>Create an account</a>";
      echo "<a class='button button-line' href='login.php'>Log in</a>";
      echo "</div>";
    }
    ?>
  </div>
</div>

<?php include 'footer.php' ?>
