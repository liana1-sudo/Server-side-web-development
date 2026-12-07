<?php
if (!defined('ACCESS')) die('Direct access not allowed');

function buildMenu($currentAction, $currentSort = 'id') {
    $items = [
        'view'   => 'Просмотр',
        'add'    => 'Добавление записи',
        'edit'   => 'Редактирование записи',
        'delete' => 'Удаление записи'
    ];
    
    $html = '<div class="main-menu">';
    foreach ($items as $action => $title) {
        $active = ($currentAction == $action) ? 'class="select"' : '';
        $html .= "<a href='?action=$action' $active>$title</a>";
    }
    $html .= '</div>';
    
    // Дополнительное подменю для сортировки (только в режиме просмотра)
    if ($currentAction == 'view') {
        $sortItems = [
            'id'       => 'по порядку добавления',
            'surname'  => 'по фамилии',
            'birth_date' => 'по дате рождения'
        ];
        $html .= '<div class="submenu">';
        foreach ($sortItems as $sortKey => $sortTitle) {
            $active = ($currentSort == $sortKey) ? 'class="select"' : '';
            $html .= "<a href='?action=view&sort=$sortKey&page=1' $active>$sortTitle</a>";
        }
        $html .= '</div>';
    }
    return $html;
}
?>