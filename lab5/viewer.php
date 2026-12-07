<?php
if (!defined('ACCESS')) die('Direct access not allowed');

function showTable($sort, $page) {
    global $pdo;
    $perPage = 10;
    $offset  = ($page - 1) * $perPage;
    
    $allowedSort = ['id', 'surname', 'birth_date'];
    if (!in_array($sort, $allowedSort)) $sort = 'id';
    
    $sql = "SELECT * FROM contacts ORDER BY $sort ASC LIMIT :limit OFFSET :offset";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $rows = $stmt->fetchAll();
    
    $totalStmt = $pdo->query("SELECT COUNT(*) FROM contacts");
    $total = $totalStmt->fetchColumn();
    $totalPages = ceil($total / $perPage);
    
    // Таблица
    $html = '<table border="1" cellpadding="5" cellspacing="0">';
    $html .= '<tr><th>ID</th><th>Фамилия</th><th>Имя</th><th>Отчество</th><th>Пол</th><th>Дата рождения</th><th>Телефон</th><th>Адрес</th><th>Email</th><th>Комментарий</th></tr>';
    foreach ($rows as $row) {
        $html .= '<tr>';
        $html .= '<td>' . htmlspecialchars($row['id']) . '</td>';
        $html .= '<td>' . htmlspecialchars($row['surname']) . '</td>';
        $html .= '<td>' . htmlspecialchars($row['name']) . '</td>';
        $html .= '<td>' . htmlspecialchars($row['lastname']) . '</td>';
        $html .= '<td>' . htmlspecialchars($row['gender']) . '</td>';
        $html .= '<td>' . htmlspecialchars($row['birth_date']) . '</td>';
        $html .= '<td>' . htmlspecialchars($row['phone']) . '</td>';
        $html .= '<td>' . htmlspecialchars($row['address']) . '</td>';
        $html .= '<td>' . htmlspecialchars($row['email']) . '</td>';
        $html .= '<td>' . htmlspecialchars($row['comment']) . '</td>';
        $html .= '</tr>';
    }
    $html .= '</table>';
    
    // Пагинация
    if ($totalPages > 1) {
        $html .= '<div class="pagination">';
        for ($i = 1; $i <= $totalPages; $i++) {
            $activeClass = ($i == $page) ? 'class="select"' : '';
            $html .= "<a href='?action=view&sort=$sort&page=$i' $activeClass>$i</a> ";
        }
        $html .= '</div>';
    }
    return $html;
}
?>