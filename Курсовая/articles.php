<?php
session_start();
require_once 'db.php';
$page_title = 'Статьи о ремонте';

$stmt = $pdo->query("SELECT * FROM articles ORDER BY created_at DESC");
$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
include 'header.php';
?>
<div class="d-flex justify-content-between">
    <h1>📚 Статьи</h1>
    <a href="article_create.php" class="btn btn-success">➕ Новая статья</a>
</div>
<hr>
<?php foreach($articles as $art): ?>
<div class="card mb-3">
    <div class="card-body">
        <h5 class="card-title"><?= htmlspecialchars($art['title']) ?></h5>
        <p class="card-text"><?= htmlspecialchars(substr($art['content'], 0, 200)) ?>...</p>
        <p class="text-muted">Автор: <?= htmlspecialchars($art['author']) ?> | <?= $art['created_at'] ?></p>
        <a href="article_detail.php?id=<?= $art['id'] ?>" class="btn btn-primary">Читать</a>
    </div>
</div>
<?php endforeach; ?>
<?php include 'footer.php'; ?>