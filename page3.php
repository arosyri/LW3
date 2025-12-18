<?php
require 'db.php';
$php_start = microtime(true);

$page_title = "Gallery - Lab Work #1";
$x_mark = "X: Gallery Page";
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
        2 => "Mini card A\nMini card B\nMini card C",
        3 => "Block 3. Short text about gallery.",
        4 => "Right block text. Some information about the gallery content.",
        6 => "Instruction: Click on a picture to enlarge.",
        7 => "Footer text or copyright."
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

        <div class="block-x" data-editable="gallery:block-x"><h2><?= nl2br(htmlspecialchars(loadBlock('gallery:block-x', $x_mark))) ?></h2></div>

        <div class="block-1">
            <nav>
                <ul class="menu">
                    <?php foreach ($menu as $file => $label): ?>
                        <li><a class="<?= $current === $file ? 'active' : '' ?>" href="<?= $file ?>"><?= htmlspecialchars($label) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </nav>
        </div>

        <div class="block-2" data-editable="gallery:block-2"><p><?= nl2br(htmlspecialchars(loadBlock('gallery:block-2', $blocks[2]))) ?></p></div>
        <div class="block-3" data-editable="gallery:block-3"><p><?= nl2br(htmlspecialchars(loadBlock('gallery:block-3', $blocks[3]))) ?></p></div>
        <div class="block-4" data-editable="gallery:block-4"><p><?= nl2br(htmlspecialchars(loadBlock('gallery:block-4', $blocks[4]))) ?></p></div>
        <div class="block-6" data-editable="gallery:block-6"><p><?= nl2br(htmlspecialchars(loadBlock('gallery:block-6', $blocks[6]))) ?></p></div>

        <div class="block-5" data-editable="gallery:block-5">
            <h2>Photo Gallery</h2>
            <div class="gallery">
                <div class="g-item"><img src="images/photo1.jpg" alt="Japan"><p>Photo caption</p></div>
                <div class="g-item"><img src="images/photo2.jpg" alt="Tokyo"><p>Photo caption</p></div>
                <div class="g-item"><img src="images/photo3.jpg" alt="Shrine gate"><p>Photo caption</p></div>
            </div>
        </div>

        <div class="block-7" data-editable="gallery:block-7"><p><?= nl2br(htmlspecialchars(loadBlock('gallery:block-7', $blocks[7]))) ?></p></div>
        <div class="block-y" data-editable="gallery:block-y"><strong><?= nl2br(htmlspecialchars(loadBlock('gallery:block-y', $y_mark))) ?></strong></div>

    </div>
</div>

<?php $php_ms = round((microtime(true) - $php_start) * 1000); ?>
<div id="timing-info" style="font-size:14px;color:#333;margin-top:20px;padding:10px; text-align:center;">
    Server render time: <b><?= $php_ms ?> ms</b>,
    Client/processing time: <span id="client-time"></span>
</div>

</body>
</html>
