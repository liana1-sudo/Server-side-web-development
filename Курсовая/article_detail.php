<?php
session_start();
require_once 'db.php';
$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
$stmt->execute([$id]);
$article = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$article) { $_SESSION['flash'] = 'Статья не найдена'; $_SESSION['flash_type'] = 'danger'; header('Location: articles.php'); exit; }
$page_title = $article['title'];
include 'header.php';
?>
<h1><?= htmlspecialchars($article['title']) ?></h1>
<p class="text-muted">Автор: <?= htmlspecialchars($article['author']) ?> | <?= $article['created_at'] ?></p>
<div><?= nl2br(htmlspecialchars($article['content'])) ?></div>
<a href="articles.php" class="btn btn-secondary mt-3">← Назад</a>
<a href="article_edit.php?id=<?= $article['id'] ?>" class="btn btn-warning mt-3">✏ Редактировать</a>
<form method="post" action="article_delete.php" style="display:inline;">
    <input type="hidden" name="id" value="<?= $article['id'] ?>">
    <button type="submit" class="btn btn-danger mt-3" onclick="return confirm('Удалить?')">🗑 Удалить</button>
</form>
<?php include 'footer.php'; ?>