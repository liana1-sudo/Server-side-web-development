<?php
session_start();
require_once 'db.php';
$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
$stmt->execute([$id]);
$article = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$article) { $_SESSION['flash'] = 'Статья не найдена'; $_SESSION['flash_type'] = 'danger'; header('Location: articles.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $author = $_POST['author'];
    $stmt = $pdo->prepare("UPDATE articles SET title=?, content=?, author=? WHERE id=?");
    $stmt->execute([$title, $content, $author, $id]);
    $_SESSION['flash'] = 'Статья обновлена';
    $_SESSION['flash_type'] = 'success';
    header("Location: article_detail.php?id=$id");
    exit;
}
$page_title = 'Редактирование';
include 'header.php';
?>
<h1>Редактирование статьи</h1>
<form method="post">
    <div class="mb-3">
        <label>Заголовок</label>
        <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($article['title']) ?>" required>
    </div>
    <div class="mb-3">
        <label>Содержание</label>
        <textarea name="content" rows="8" class="form-control" required><?= htmlspecialchars($article['content']) ?></textarea>
    </div>
    <div class="mb-3">
        <label>Автор</label>
        <input type="text" name="author" class="form-control" value="<?= htmlspecialchars($article['author']) ?>">
    </div>
    <button type="submit" class="btn btn-primary">Сохранить</button>
    <a href="article_detail.php?id=<?= $id ?>" class="btn btn-secondary">Отмена</a>
</form>
<?php include 'footer.php'; ?>