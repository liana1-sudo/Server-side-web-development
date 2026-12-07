<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Домашняя работа: Hello, World!</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header class="header">
            <!-- Логотип МосПолитеха (ссылка на официальный лого) -->
            <img src="Logo_Polytech_rus_main.jpg" alt="Логотип МосПолитеха" width="150">
            <h1>2.1. Домашняя работа: Hello, World!</h1>
    </header>

    <main>
        <?php
            $greeting = "Hello, World!";
            $current_time = date("H:i:s");
            $current_date = date("d.m.Y");

            echo "<h2>$greeting</h2>";
            echo "<p>Вы зашли на страницу: <strong>$current_date</strong></p>";
            echo "<p>Точное серверное время: <span class='time'>$current_time</span></p>";
        ?>
        <p>Этот текст был сгенерирован при помощи PHP.</p>
    </main>

    <footer>
        <p>задание для самостоятельной работы</p>
    </footer>

</body>
</html>