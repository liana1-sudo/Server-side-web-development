<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Headers - Page 2</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="header">
        <img src="Logo_Polytech_rus_main.jpg" alt="Логотип МосПолитеха" class="logo">
        <h1 class="title">Результат get_headers</h1>
    </header>

    <main class="main-content">
        <h2>Заголовки ответа (get_headers):</h2>
        <textarea readonly class="headers-area">
<?php
    // Получаем заголовки любого сайта, например, httpbin.org
    $url = 'https://httpbin.org/get';
    $headers = get_headers($url);
    
    if ($headers) {
        foreach ($headers as $header) {
            echo $header . "\n";
        }
    } else {
        echo "Не удалось получить заголовки.";
    }
?>
        </textarea>
        

        <a href="index.php">Вернуться на главную</a>
    </main>

    <footer class="footer">
        задание для самостоятельной работы
    </footer>
</body>
</html>