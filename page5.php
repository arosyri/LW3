<?php
require 'db.php';
$php_start = microtime(true);

$page_title = "Contacts - Lab Work #1";
$x_mark = "X: Contacts Page";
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
        2 => "Address:\nTokyo, Japan",
        3 => "Contact details:",
        4 => "Phone:\n+81 90 1234 5678",
        6 => "Email:\nkarina.korchova@gmail.com",
        7 => "Feel free to contact us"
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

        <div class="block-x" data-editable="contacts:block-x"><h2><?= nl2br(htmlspecialchars(loadBlock('contacts:block-x', $x_mark))) ?></h2></div>
        <div class="block-1">
            <nav>
                <ul class="menu">
                    <?php foreach ($menu as $file => $label): ?>
                        <li><a class="<?= $current === $file ? 'active' : '' ?>" href="<?= $file ?>"><?= htmlspecialchars($label) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </nav>
        </div>

        <div class="block-2" data-editable="contacts:block-2"><p><?= nl2br(htmlspecialchars(loadBlock('contacts:block-2', $blocks[2]))) ?></p></div>
        <div class="block-3" data-editable="contacts:block-3"><p><?= nl2br(htmlspecialchars(loadBlock('contacts:block-3', $blocks[3]))) ?></p></div>
        <div class="block-4" data-editable="contacts:block-4"><p><?= nl2br(htmlspecialchars(loadBlock('contacts:block-4', $blocks[4]))) ?></p></div>
        <div class="block-6" data-editable="contacts:block-6"><p><?= nl2br(htmlspecialchars(loadBlock('contacts:block-6', $blocks[6]))) ?></p></div>

        <div class="block-5" data-editable="contacts:block-5">
            <h2>Send us a message</h2>
            <form>
                <input type="text" placeholder="Your Name" required><br><br>
                <input type="email" placeholder="Your Email" required><br><br>
                <textarea placeholder="Your Message" rows="4"></textarea><br><br>
                <button type="submit">Send</button>
            </form>
        </div>

        <div class="block-7" data-editable="contacts:block-7"><p><?= nl2br(htmlspecialchars(loadBlock('contacts:block-7', $blocks[7]))) ?></p></div>
        <div class="block-y" data-editable="contacts:block-y"><strong><?= nl2br(htmlspecialchars(loadBlock('contacts:block-y', $y_mark))) ?></strong></div>

    </div>
</div>

<?php $php_ms = round((microtime(true) - $php_start) * 1000); ?>
<div id="timing-info" style="font-size:14px;color:#333;margin-top:20px;padding:10px; text-align:center;">
    Server render time: <b><?= $php_ms ?> ms</b>,
    Client/processing time: <span id="client-time"></span>
</div>

</body>
</html>
