<?php
session_start();
require_once 'db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $stmt = $pdo->prepare("DELETE FROM articles WHERE id = ?");
    $stmt->execute([$id]);
    $_SESSION['flash'] = 'Статья удалена';
    $_SESSION['flash_type'] = 'danger';
}
header('Location: articles.php');