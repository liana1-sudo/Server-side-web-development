<?php

class Cat
{
    private string $name;
    private string $color;   // приватное свойство

    public function __construct(string $name, string $color)
    {
        $this->name = $name;
        $this->color = $color;
    }

    // Геттер для цвета
    public function getColor(): string
    {
        return $this->color;
    }

    // Дополненный метод sayHello()
    public function sayHello(): string
    {
        return "Привет! Меня зовут {$this->name}. Я {$this->color} цвета.";
    }
}

// Пример использования
$cat = new Cat('Мурка', 'чёрного');
echo $cat->sayHello(); // Привет! Меня зовут Мурка. Я чёрного цвета.

// Доступ к цвету через геттер
echo "\nЦвет кошки: " . $cat->getColor();