<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Feedback Form - Page 1</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="header">
        <img src="Logo_Polytech_rus_main.jpg" alt="Логотип МосПолитеха" class="logo">
        <h1 class="title">Задание: Feedback Form</h1>
    </header>

    <main class="main-content">
        <form action="https://httpbin.org/post" method="POST" class="feedback-form">
            <label>Имя пользователя: <input type="text" name="username" required></label>
            
            <label>e-mail пользователя: <input type="email" name="email" required></label>
            
            <label>Тип обращения:
                <select name="type">
                    <option value="жалоба">Жалоба</option>
                    <option value="предложение">Предложение</option>
                    <option value="благодарность">Благодарность</option>
                </select>
            </label>
            
            <label>Текст обращения:
                <textarea name="message" required></textarea>
            </label>
            
            <fieldset>
                <legend>Вариант ответа:</legend>
                <label><input type="checkbox" name="reply[]" value="sms"> смс</label>
                <label><input type="checkbox" name="reply[]" value="email"> e-mail</label>
            </fieldset>

            <button type="submit">Отправить</button>
        </form>

        <div class="navigation">
            <a href="page2.php" class="btn-nav">Перейти на 2 страницу</a>
        </div>
    </main>

    <footer class="footer">
        задание для самостоятельной работы
    </footer>
</body>
</html>