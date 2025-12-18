<?php
require 'db.php';
$php_start = microtime(true);

$page_title = "About - Lab Work #1";
$x_mark = "X: About Page";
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
        2 => "Short fact list:\n• HTML structure\n• CSS Grid\n• PHP variables\n• Dynamic Menu",
        3 => "Block 3 text: About the topic.",
        4 => "Block 4 text: Descriptive text about the project.",
        6 => "PHP is used to generate dynamic content.",
        7 => "Footer area for anything important."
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

        <div class="block-x" data-editable="about:block-x">
            <h2><?= nl2br(htmlspecialchars(loadBlock('about:block-x', $x_mark))) ?></h2>
        </div>

        <div class="block-1">
            <nav>
                <ul class="menu">
                    <?php foreach ($menu as $file => $label): ?>
                        <li><a class="<?= $current === $file ? 'active' : '' ?>" href="<?= $file ?>"><?= htmlspecialchars($label) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </nav>
        </div>

        <div class="block-2" data-editable="about:block-2"><p><?= nl2br(htmlspecialchars(loadBlock('about:block-2', $blocks[2]))) ?></p></div>
        <div class="block-3" data-editable="about:block-3"><p><?= nl2br(htmlspecialchars(loadBlock('about:block-3', $blocks[3]))) ?></p></div>
        <div class="block-4" data-editable="about:block-4"><p><?= nl2br(htmlspecialchars(loadBlock('about:block-4', $blocks[4]))) ?></p></div>
        <div class="block-6" data-editable="about:block-6"><p><?= nl2br(htmlspecialchars(loadBlock('about:block-6', $blocks[6]))) ?></p></div>

        <div class="block-5" data-editable="about:block-5">
            <h2>About This Project</h2>
            <p><?= nl2br(htmlspecialchars(loadBlock('about:block-5', "This website is built using PHP, HTML, and CSS. It demonstrates:\n- Dynamic content\n- Navigation\n- Multi-page site\n- CSS Grid"))) ?></p>
        </div>

        <div class="block-7" data-editable="about:block-7"><p><?= nl2br(htmlspecialchars(loadBlock('about:block-7', $blocks[7]))) ?></p></div>
        <div class="block-y" data-editable="about:block-y"><strong><?= nl2br(htmlspecialchars(loadBlock('about:block-y', $y_mark))) ?></strong></div>

    </div>
</div>

<?php $php_ms = round((microtime(true) - $php_start) * 1000); ?>
<div id="timing-info" style="font-size:14px;color:#333;margin-top:20px;padding:10px; text-align:center;">
    Server render time: <b><?= $php_ms ?> ms</b>,
    Client/processing time: <span id="client-time"></span>
</div>

</body>
</html>
