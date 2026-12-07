<?php
if (!defined('ACCESS')) die('Direct access not allowed');

$message = '';
$messageClass = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['button']) && $_POST['button'] === 'Добавить') {
    $surname    = $_POST['surname'] ?? '';
    $name       = $_POST['name'] ?? '';
    $lastname   = $_POST['lastname'] ?? '';
    $gender     = $_POST['gender'] ?? '';
    $birth_date = $_POST['date'] ?? '';
    $phone      = $_POST['phone'] ?? '';
    $address    = $_POST['location'] ?? '';
    $email      = $_POST['email'] ?? '';
    $comment    = $_POST['comment'] ?? '';
    
    try {
        $sql = "INSERT INTO contacts (surname, name, lastname, gender, birth_date, phone, address, email, comment) 
                VALUES (:surname, :name, :lastname, :gender, :birth_date, :phone, :address, :email, :comment)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':surname'    => $surname,
            ':name'       => $name,
            ':lastname'   => $lastname,
            ':gender'     => $gender,
            ':birth_date' => $birth_date,
            ':phone'      => $phone,
            ':address'    => $address,
            ':email'      => $email,
            ':comment'    => $comment
        ]);
        $message = 'Запись добавлена';
        $messageClass = 'success';
    } catch (Exception $e) {
        $message = 'Ошибка: запись не добавлена';
        $messageClass = 'error';
    }
}
?>
<div class="form-container">
    <?php if ($message): ?>
        <div class="<?php echo $messageClass; ?>"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>
    <form name="form_add" method="post">
        <div class="column">
            <div class="add">
                <label>Фамилия</label> <input type="text" name="surname" placeholder="Фамилия" value="">
            </div>
            <div class="add">
                <label>Имя</label> <input type="text" name="name" placeholder="Имя" value="">
            </div>
            <div class="add">
                <label>Отчество</label> <input type="text" name="lastname" placeholder="Отчество" value="">
            </div>
            <div class="add">
                <label>Пол</label> 
                <select name="gender">
                    <option value="мужской">мужской</option>
                    <option value="женский">женский</option>
                </select>
            </div>
            <div class="add">
                <label>Дата рождения</label> <input type="date" name="date" value="">
            </div>
            <div class="add">
                <label>Телефон</label> <input type="text" name="phone" placeholder="Телефон" value="">
            </div>
            <div class="add">
                <label>Адрес</label> <input type="text" name="location" placeholder="Адрес" value="">
            </div>
            <div class="add">
                <label>Email</label> <input type="email" name="email" placeholder="Email" value="">
            </div>
            <div class="add">
                <label>Комментарий</label> <textarea name="comment" placeholder="Краткий комментарий"></textarea>
            </div>
            <button type="submit" value="Добавить" name="button" class="form-btn">Добавить</button>
        </div>
    </form>
</div>