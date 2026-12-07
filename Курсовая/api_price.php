<?php
header('Content-Type: application/json');
// Имитация динамической цены
$price = rand(200, 500) + round(rand(0, 99) / 100, 2);
echo json_encode(['price' => $price, 'currency' => 'руб./м²']);