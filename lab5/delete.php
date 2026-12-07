<?php
if (!defined('ACCESS')) die('Direct access not allowed');

$message = '';
$messageClass = '';
$deleteId = isset($_GET['delete_id']) ? (int)$_GET['delete_id'] : 0;
$deletedSurname = '';

if ($deleteId > 0) {
    $stmt = $pdo->prepare("SELECT surname FROM contacts WHERE id = ?");
    $stmt->execute([$deleteId]);
    $contact = $stmt->fetch();
    if ($contact) {
        $deletedSurname = $contact['surname'];
        try {
            $delStmt = $pdo->prepare("DELETE FROM contacts WHERE id = ?");
            $delStmt->execute([$deleteId]);
            $message = "Запись с фамилией " . htmlspecialchars($deletedSurname) . " удалена";
            $messageClass = 'success';
        } catch (Exception $e) {
            $message = "Ошибка при удалении записи";
            $messageClass = 'error';
        }
    } else {
        $message = "Запись не найдена";
        $messageClass = 'error';
    }
}

$listStmt = $pdo->query("SELECT id, surname, name, lastname FROM contacts ORDER BY surname, name");
$allContacts = $listStmt->fetchAll();

if ($message) {
    echo '<div class="' . $messageClass . '">' . htmlspecialchars($message) . '</div>';
}

echo '<div class="contact-list">';
echo '<h3>Выберите запись для удаления:</h3>';
foreach ($allContacts as $contact) {
    $initials = htmlspecialchars($contact['surname'] . ' ' . mb_substr($contact['name'], 0, 1) . '.' . mb_substr($contact['lastname'], 0, 1) . '.');
    echo "<div><a href='?action=delete&delete_id={$contact['id']}'>$initials</a></div>";
}
echo '</div>';
?>