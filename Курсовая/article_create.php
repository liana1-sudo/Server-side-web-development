<?php
session_start();
require_once 'db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $author = $_POST['author'] ?: 'Admin';
    $stmt = $pdo->prepare("INSERT INTO articles (title, content, author) VALUES (?, ?, ?)");
    $stmt->execute([$title, $content, $author]);
    $_SESSION['flash'] = 'Статья создана!';
    $_SESSION['flash_type'] = 'success';
    header('Location: articles.php');
    exit;
}
$page_title = 'Новая статья';
include 'header.php';
?>
<h1>Новая статья</h1>
<form method="post">
    <div class="mb-3">
        <label>Заголовок</label>
        <input type="text" name="title" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Содержание</label>
        <textarea name="content" rows="8" class="form-control" required></textarea>
    </div>
    <div class="mb-3">
        <label>Автор (необязательно)</label>
        <input type="text" name="author" class="form-control">
    </div>
    <button type="submit" class="btn btn-primary">Сохранить</button>
    <a href="articles.php" class="btn btn-secondary">Отмена</a>
</form>
<?php include 'footer.php'; ?>