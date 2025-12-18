<?php
require 'db.php';
$php_start = microtime(true);

$page_title = "News - Lab Work #1";
$x_mark = "X: News Page";
$y_mark = "Y: Korchova Karina, IM-34";

$menu = [
        "index.php" => "Home",
        "page2.php" => "About",
        "page3.php" => "Gallery",
        "page4.php" => "News",
        "page5.php" => "Contacts"
];

$current = basename($_SERVER['SCRIPT_NAME']);

$blocks = [
        2 => "Latest headlines summary:",
        3 => "Block 3: Upcoming events or updates.",
        4 => "Block 4: Japan or tech-related news.",
        6 => "Updated weekly.",
        7 => "News sources may vary."
];

function loadBlock($id, $default) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT content FROM editable_content WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    return $row ? $row['content'] : $default;
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($page_title) ?></title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>
<div class="container">
    <div class="grid">

        <div class="block-x" data-editable="news:block-x"><h2><?= nl2br(htmlspecialchars(loadBlock('news:block-x', $x_mark))) ?></h2></div>
        <div class="block-1">
            <nav>
                <ul class="menu">
                    <?php foreach ($menu as $file => $label): ?>
                        <li><a class="<?= $current === $file ? 'active' : '' ?>" href="<?= $file ?>"><?= htmlspecialchars($label) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </nav>
        </div>

        <div class="block-2" data-editable="news:block-2"><p><?= nl2br(htmlspecialchars(loadBlock('news:block-2', $blocks[2]))) ?></p></div>
        <div class="block-3" data-editable="news:block-3"><p><?= nl2br(htmlspecialchars(loadBlock('news:block-3', $blocks[3]))) ?></p></div>
        <div class="block-4" data-editable="news:block-4"><p><?= nl2br(htmlspecialchars(loadBlock('news:block-4', $blocks[4]))) ?></p></div>
        <div class="block-6" data-editable="news:block-6"><p><?= nl2br(htmlspecialchars(loadBlock('news:block-6', $blocks[6]))) ?></p></div>

        <div class="block-5" data-editable="news:block-5">
            <h2>News</h2>
            <article>
                <h3>Japan Innovation & Technology</h3>
                <p><?= nl2br(htmlspecialchars(loadBlock('news:article1', 'Japan continues to advance in robotics, AI, and engineering fields.'))) ?></p>
            </article>
            <hr>
            <article>
                <h3>Cultural News</h3>
                <p><?= nl2br(htmlspecialchars(loadBlock('news:article2', 'Traditional Japanese events continue to attract tourists from all over the world.'))) ?></p>
            </article>
        </div>

        <div class="block-7" data-editable="news:block-7"><p><?= nl2br(htmlspecialchars(loadBlock('news:block-7', $blocks[7]))) ?></p></div>
        <div class="block-y" data-editable="news:block-y"><strong><?= nl2br(htmlspecialchars(loadBlock('news:block-y', $y_mark))) ?></strong></div>

    </div>
</div>

<?php $php_ms = round((microtime(true) - $php_start) * 1000); ?>
<div id="timing-info" style="font-size:14px;color:#333;margin-top:20px;padding:10px; text-align:center;">
    Server render time: <b><?= $php_ms ?> ms</b>,
    Client/processing time: <span id="client-time"></span>
</div>

</body>
</html>
