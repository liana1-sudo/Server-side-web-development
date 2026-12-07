<?php
session_start();
require_once 'db.php';
$page_title = 'Калькулятор ремонта';
$result = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $area = (float)$_POST['area'];
    $wall_height = (float)$_POST['wall_height'];
    $material_price = (float)$_POST['material_price'];
    $labor_price = (float)$_POST['labor_price'];
    
    $side = sqrt($area);
    $perimeter = 4 * $side;
    $wall_area = $perimeter * $wall_height;
    
    $material_cost = $wall_area * $material_price;
    $labor_cost = $wall_area * $labor_price;
    $total = $material_cost + $labor_cost;
    
    $result = [
        'wall_area' => round($wall_area, 2),
        'material_cost' => round($material_cost, 2),
        'labor_cost' => round($labor_cost, 2),
        'total' => round($total, 2)
    ];
}
include 'header.php';
?>
<h1>Калькулятор стоимости ремонта стен</h1>
<form method="post" class="row g-3">
    <div class="col-md-6">
        <label>Площадь комнаты (м²)</label>
        <input type="number" step="any" name="area" class="form-control" required>
    </div>
    <div class="col-md-6">
        <label>Высота стен (м)</label>
        <input type="number" step="any" name="wall_height" class="form-control" required>
    </div>
    <div class="col-md-6">
        <label>Цена материала (руб/м²)</label>
        <div class="input-group">
            <input type="number" step="any" name="material_price" id="material_price" class="form-control" value="300">
            <button type="button" id="dynamicPriceBtn" class="btn btn-outline-secondary">🔥 Актуальная цена</button>
        </div>
    </div>
    <div class="col-md-6">
        <label>Цена работы (руб/м²)</label>
        <input type="number" step="any" name="labor_price" class="form-control" required>
    </div>
    <div class="col-12">
        <button type="submit" class="btn btn-primary">Рассчитать</button>
    </div>
</form>

<?php if ($result): ?>
<div class="alert alert-success mt-4">
    <h4>Результат расчёта</h4>
    <p>Площадь стен: <?= $result['wall_area'] ?> м²</p>
    <p>Материалы: <?= $result['material_cost'] ?> руб.</p>
    <p>Работа: <?= $result['labor_cost'] ?> руб.</p>
    <h5>Общая стоимость: <?= $result['total'] ?> руб.</h5>
</div>
<?php endif; ?>

<script>
document.getElementById('dynamicPriceBtn').addEventListener('click', function() {
    fetch('api_price.php')
        .then(response => response.json())
        .then(data => {
            document.getElementById('material_price').value = data.price;
            alert(`Цена обновлена: ${data.price} ${data.currency}`);
        });
});
</script>
<?php include 'footer.php'; ?>