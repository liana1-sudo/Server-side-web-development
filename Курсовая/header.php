<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?php echo $page_title ?? 'Ремонтный помощник'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding-top: 20px; }
        .footer { margin-top: 40px; padding: 20px; background: #f8f9fa; text-align: center; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">🏠 Ремонтный калькулятор</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Калькулятор</a></li>
                <li class="nav-item"><a class="nav-link" href="articles.php">Статьи</a></li>
            </ul>
        </div>
    </div>
</nav>
<div class="container my-4">
    <?php if(isset($_SESSION['flash'])): ?>
        <div class="alert alert-<?= $_SESSION['flash_type'] ?>"><?= $_SESSION['flash'] ?></div>
        <?php unset($_SESSION['flash']); unset($_SESSION['flash_type']); ?>
    <?php endif; ?>