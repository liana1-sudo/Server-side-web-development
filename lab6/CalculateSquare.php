<?php

// Интерфейс
interface CalculateSquare
{
    public function calculateSquare(): float;
}

// Классы, реализующие интерфейс
class Rectangle implements CalculateSquare
{
    private float $width;
    private float $height;

    public function __construct(float $width, float $height)
    {
        $this->width = $width;
        $this->height = $height;
    }

    public function calculateSquare(): float
    {
        return $this->width * $this->height;
    }
}

class Circle implements CalculateSquare
{
    private float $radius;

    public function __construct(float $radius)
    {
        $this->radius = $radius;
    }

    public function calculateSquare(): float
    {
        return pi() * $this->radius ** 2;
    }
}

// Класс, не реализующий интерфейс
class Triangle
{
    private float $base;
    private float $height;

    public function __construct(float $base, float $height)
    {
        $this->base = $base;
        $this->height = $height;
    }
}

// Функция для вывода информации о площади
function printSquare($object)
{
    if ($object instanceof CalculateSquare) {
        $square = $object->calculateSquare();
        echo "Объект класса " . get_class($object) . " имеет площадь: $square" . PHP_EOL;
    } else {
        echo "Объект класса " . get_class($object) . " не реализует интерфейс CalculateSquare." . PHP_EOL;
    }
}

// Тестирование
$rect = new Rectangle(5, 10);
$circle = new Circle(7);
$triangle = new Triangle(4, 6);

printSquare($rect);      // Объект класса Rectangle имеет площадь: 50
printSquare($circle);    // Объект класса Circle имеет площадь: 153.9380400259
printSquare($triangle);  // Объект класса Triangle не реализует интерфейс CalculateSquare.