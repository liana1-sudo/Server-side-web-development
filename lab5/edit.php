<?php
if (!defined('ACCESS')) die('Direct access not allowed');

$message = '';
$messageClass = '';
$editId = isset($_GET['edit_id']) ? (int)$_GET['edit_id'] : 0;
$row = null;

// Сохранение изменений
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['button']) && $_POST['button'] === 'Сохранить') {
    $id = (int)$_POST['id'];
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
        $sql = "UPDATE contacts SET surname=:surname, name=:name, lastname=:lastname, gender=:gender, 
                birth_date=:birth_date, phone=:phone, address=:address, email=:email, comment=:comment 
                WHERE id=:id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':id'         => $id,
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
        $message = 'Запись сохранена';
        $messageClass = 'success';
        $editId = $id;
    } catch (Exception $e) {
        $message = 'Ошибка: запись не сохранена';
        $messageClass = 'error';
    }
}

// Список всех записей (сортировка по фамилии, имени)
$listStmt = $pdo->query("SELECT id, surname, name, lastname FROM contacts ORDER BY surname, name");
$allContacts = $listStmt->fetchAll();

// Если ID не задан или не существует – берём первый из списка
if ($editId == 0 && count($allContacts) > 0) {
    $editId = $allContacts[0]['id'];
}

// Загрузка данных выбранной записи
if ($editId > 0) {
    $stmt = $pdo->prepare("SELECT * FROM contacts WHERE id = ?");
    $stmt->execute([$editId]);
    $row = $stmt->fetch();
    if (!$row) {
        $row = null;
        $editId = 0;
    }
}

// Вывод списка ссылок
echo '<div class="contact-list">';
echo '<h3>Выберите запись для редактирования:</h3>';
foreach ($allContacts as $contact) {
    $fullName = htmlspecialchars($contact['surname'] . ' ' . $contact['name']);
    $activeClass = ($contact['id'] == $editId) ? 'currentRow' : '';
    echo "<div class='div-edit'><a href='?action=edit&edit_id={$contact['id']}' class='$activeClass'>$fullName</a></div>";
}
echo '</div>';

// Форма редактирования
if ($row):
?>
<div class="form-container">
    <?php if ($message): ?>
        <div class="<?php echo $messageClass; ?>"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>
    <form name="form_edit" method="post">
        <div class="column">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            <div class="add">
                <label>Фамилия</label> <input type="text" name="surname" placeholder="Фамилия" value="<?php echo htmlspecialchars($row['surname']); ?>">
            </div>
            <div class="add">
                <label>Имя</label> <input type="text" name="name" placeholder="Имя" value="<?php echo htmlspecialchars($row['name']); ?>">
            </div>
            <div class="add">
                <label>Отчество</label> <input type="text" name="lastname" placeholder="Отчество" value="<?php echo htmlspecialchars($row['lastname']); ?>">
            </div>
            <div class="add">
                <label>Пол</label> 
                <select name="gender">
                    <option value="мужской" <?php echo ($row['gender'] == 'мужской') ? 'selected' : ''; ?>>мужской</option>
                    <option value="женский" <?php echo ($row['gender'] == 'женский') ? 'selected' : ''; ?>>женский</option>
                </select>
            </div>
            <div class="add">
                <label>Дата рождения</label> <input type="date" name="date" value="<?php echo htmlspecialchars($row['birth_date']); ?>">
            </div>
            <div class="add">
                <label>Телефон</label> <input type="text" name="phone" placeholder="Телефон" value="<?php echo htmlspecialchars($row['phone']); ?>">
            </div>
            <div class="add">
                <label>Адрес</label> <input type="text" name="location" placeholder="Адрес" value="<?php echo htmlspecialchars($row['address']); ?>">
            </div>
            <div class="add">
                <label>Email</label> <input type="email" name="email" placeholder="Email" value="<?php echo htmlspecialchars($row['email']); ?>">
            </div>
            <div class="add">
                <label>Комментарий</label> <textarea name="comment" placeholder="Краткий комментарий"><?php echo htmlspecialchars($row['comment']); ?></textarea>
            </div>
            <button type="submit" value="Сохранить" name="button" class="form-btn">Сохранить</button>
        </div>
    </form>
</div>
<?php else: ?>
    <p>Нет записей для редактирования.</p>
<?php endif; ?>