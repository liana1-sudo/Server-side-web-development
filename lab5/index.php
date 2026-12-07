<?php
require_once 'config.php';
require_once 'menu.php';
require_once 'viewer.php';

$action = $_GET['action'] ?? 'view';
$sort   = $_GET['sort'] ?? 'id';
$page   = isset($_GET['page']) ? (int)$_GET['page'] : 1;

ob_start();
switch ($action) {
    case 'add':
        require 'add.php';
        break;
    case 'edit':
        require 'edit.php';
        break;
    case 'delete':
        require 'delete.php';
        break;
    default:
        echo showTable($sort, $page);
        break;
}
$content = ob_get_clean();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Записная книжка</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Lemonada&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <?php echo buildMenu($action, $sort); ?>
    </header>
    <main>
        <?php echo $content; ?>
    </main>
    <footer></footer>
</body>
</html>