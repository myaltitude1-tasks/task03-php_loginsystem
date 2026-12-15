<?php
include_once 'header.php';

// ---------------------------------------------------------------
// Sample posts, so the page has something to show.
// Later you can replace this array with the result of a SELECT
// from a "posts" table. The rest of the page will keep working.
// ---------------------------------------------------------------
$moods = [
  "fun"      => "Fun",
  "serious"  => "Serious",
  "exciting" => "Exciting",
  "boring"   => "Boring",
];

$posts = [
  ["mood" => "fun",      "title" => "Seven ways to lose a board game gracefully",   "text" => "A field guide to flipping the table less, tested on a family that takes Monopoly far too seriously.", "author" => "Nimali", "minutes" => 4],
  ["mood" => "serious",  "title" => "Why I stopped reading the comments",           "text" => "What changed in my week when I closed the tab, and the one thing I still miss.",                      "author" => "Amara",  "minutes" => 7],
  ["mood" => "exciting", "title" => "We booked a one-way ticket",                   "text" => "Eleven days to go: lists, panic and a very small suitcase.",                                           "author" => "Sasha",  "minutes" => 5],
  ["mood" => "boring",   "title" => "How to label a spice drawer",                  "text" => "Alphabetical, by cuisine or by how often you cook. A comparison with a clear winner.",                 "author" => "Maya",   "minutes" => 2],
  ["mood" => "fun",      "title" => "The great biscuit dunking debate, settled",    "text" => "We timed it. Eleven seconds is the line between crunch and soup.",                                     "author" => "Ravi",   "minutes" => 3],
  ["mood" => "serious",  "title" => "A year of writing one paragraph a day",        "text" => "Small, daily and a little embarrassing. Here is what it did to my sentences.",                         "author" => "Dilan",  "minutes" => 8],
  ["mood" => "exciting", "title" => "Launch day diary: from 0 to 100 sign-ups",     "text" => "Hour by hour, including the bug we found at hour three.",                                              "author" => "Imran",  "minutes" => 6],
  ["mood" => "boring",   "title" => "A receipt system that survives tax season",    "text" => "Three folders, one scanner and ten minutes every Sunday.",                                             "author" => "Tharin", "minutes" => 3],
];

// What the visitor asked for: ?q=word and ?mood=fun
$q = isset($_GET["q"]) && is_string($_GET["q"]) ? trim($_GET["q"]) : "";
$mood = isset($_GET["mood"]) && is_string($_GET["mood"]) && isset($moods[$_GET["mood"]]) ? $_GET["mood"] : "";

$found = [];
foreach ($posts as $post) {
  if ($mood !== "" && $post["mood"] !== $mood) {
    continue;
  }
  if ($q !== "") {
    $haystack = $post["title"] . " " . $post["text"] . " " . $post["author"];
    if (mb_stripos($haystack, $q) === false) {
      continue;
    }
  }
  $found[] = $post;
}

// Small helper: print text safely inside HTML.
function h($text)
{
  return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

// Link to this page with a different mood, keeping the search word.
function moodLink($mood, $q)
{
  $params = [];
  if ($q !== "") {
    $params["q"] = $q;
  }
  if ($mood !== "") {
    $params["mood"] = $mood;
  }
  return "blog.php" . ($params ? "?" . http_build_query($params) : "");
}
?>

<div class="wrapper">
  <div class="page-head">
    <h1>Find Blogs</h1>
    <p>Search by word, or filter by mood.</p>
  </div>

  <section class="blog-finder">
    <form class="blog-search" action="blog.php" method="get" role="search">
      <input type="search" name="q" value="<?php echo h($q); ?>" placeholder="Search titles, text or authors..." aria-label="Search blogs">
      <?php if ($mood !== "") { ?>
        <input type="hidden" name="mood" value="<?php echo h($mood); ?>">
      <?php } ?>
      <button type="submit">Search</button>
    </form>

    <ul class="mood-filter">
      <li><a href="<?php echo h(moodLink("", $q)); ?>"<?php echo $mood === "" ? " class='is-on' aria-current='true'" : ""; ?>>All</a></li>
      <?php foreach ($moods as $key => $label) { ?>
        <li><a class="mood-<?php echo $key; ?><?php echo $mood === $key ? " is-on" : ""; ?>" href="<?php echo h(moodLink($key, $q)); ?>"<?php echo $mood === $key ? " aria-current='true'" : ""; ?>><?php echo h($label); ?></a></li>
      <?php } ?>
    </ul>

    <p class="blog-count" role="status">
      <?php
      $count = count($found);
      echo $count . ($count === 1 ? " blog" : " blogs");
      if ($q !== "") {
        echo " for &ldquo;" . h($q) . "&rdquo;";
      }
      ?>
    </p>

    <?php if ($count > 0) { ?>
      <div class="blog-grid">
        <?php foreach ($found as $post) { ?>
          <article class="blog-card poster-<?php echo h($post["mood"]); ?>">
            <div class="blog-card-art" aria-hidden="true"></div>
            <div class="blog-card-body">
              <p class="blog-card-mood"><?php echo h($moods[$post["mood"]]); ?></p>
              <h3><?php echo h($post["title"]); ?></h3>
              <p><?php echo h($post["text"]); ?></p>
              <p class="blog-card-meta">
                <span>By <?php echo h($post["author"]); ?></span>
                <span><?php echo (int) $post["minutes"]; ?> min read</span>
              </p>
            </div>
          </article>
        <?php } ?>
      </div>
    <?php } else { ?>
      <div class="blog-empty">
        <h2>Nothing matches that</h2>
        <p>Try a shorter word, or pick a different mood.</p>
        <a class="button button-primary" href="blog.php">Show all blogs</a>
      </div>
    <?php } ?>
  </section>
</div>

<?php include 'footer.php' ?>
