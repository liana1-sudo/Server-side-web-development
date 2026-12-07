// Controller.php
class Controller {
    public function sayBye($name) {
        echo "Пока, {$name}";
    }
}

// В точке входа:
$controller = new Controller();
$controller->sayBye($_GET['name'] ?? '');