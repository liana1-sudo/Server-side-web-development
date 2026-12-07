<?php

// Базовый класс Lesson
class Lesson
{
    protected string $title;
    protected string $text;
    protected string $homeTask;

    public function __construct(string $title, string $text, string $homeTask)
    {
        $this->title = $title;
        $this->text = $text;
        $this->homeTask = $homeTask;
    }

    // Геттеры и сеттеры (необязательны для задания, но добавим для полноты)
    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function getText(): string
    {
        return $this->text;
    }

    public function setText(string $text): void
    {
        $this->text = $text;
    }

    public function getHomeTask(): string
    {
        return $this->homeTask;
    }

    public function setHomeTask(string $homeTask): void
    {
        $this->homeTask = $homeTask;
    }
}

// Класс-наследник PaidLesson
class PaidLesson extends Lesson
{
    private float $price;

    public function __construct(string $title, string $text, string $homeTask, float $price)
    {
        parent::__construct($title, $text, $homeTask);
        $this->price = $price;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function setPrice(float $price): void
    {
        $this->price = $price;
    }
}

// Создание объекта
$paidLesson = new PaidLesson(
    'Урок о наследовании в PHP',
    'Лол, кек, чебурек',
    'Ложитесь спать, утро вечера мудренее',
    99.90
);

// Вывод объекта
var_dump($paidLesson);