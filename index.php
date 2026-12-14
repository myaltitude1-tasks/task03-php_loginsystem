<?php
include_once 'header.php'
?>
<div class="wrapper">
  <section class="index-intro">
    <?php
    if (isset($_SESSION["useruid"])) {

      echo "<p> Hello there" . $_SESSION["useruid"] . "</p>";
    }
    ?>
    <h1>This Is An Introduction</h1>
    <p>Here is an importent paragraph that explains the purpose of the website</p>
  </section>
  <section>
    <h2>Some Basic Categories</h2>
    <div class="index-categories">
      <div>
        <h3>Fun Staff</h3>
      </div>
      <div>
        <h3>Serious Stuff</h3>
      </div>
      <div>
        <h3>Exciting Stuff</h3>
      </div>
      <div>
        <h3>Boring Stuff</h3>
      </div>
    </div>
  </section>
</div>
<?php include 'footer.php' ?>