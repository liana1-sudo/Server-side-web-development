<?php

function solveEquation($equation) {
    // Разделяем уравнение на части по пробелам
    // Пример: "4 * X = 36" -> ['4', '*', 'X', '=', '36']
    $parts = explode(' ', $equation);
    
    if (count($parts) != 5) {
        return "Ошибка: Введите уравнение в формате 'A * X = B' или 'X * A = B'";
    }

    $left_operand = $parts[0];
    $operator = $parts[1];
    $right_operand = $parts[2];
    $equal_sign = $parts[3]; // Проверяем, что это знак равенства
    $result_val_str = $parts[4];

    if ($equal_sign !== '=') {
        return "Ошибка: Уравнение должно содержать знак '='.";
    }

    // Преобразуем результат в число, обрабатываем возможные ошибки
    if (!is_numeric($result_val_str)) {
        return "Ошибка: Результат должен быть числом.";
    }
    $result_val = (float)$result_val_str;

    echo "Уравнение: " . htmlspecialchars($equation) . "
";
    echo "Оператор: " . htmlspecialchars($operator) . "
";

    // Определяем местоположение X и решаем
    try {
        if (strtoupper($left_operand) === 'X') {
            echo "Расположение неизвестной: Слева (первый операнд)
";
            $a_str = $right_operand;
            if (!is_numeric($a_str)) {
                return "Ошибка: Операнд справа должен быть числом.";
            }
            $a = (float)$a_str;

            // X [op] A = B
            if ($operator == '+') $x = $result_val - $a;
            elseif ($operator == '-') $x = $result_val + $a;
            elseif ($operator == '*') {
                if ($a == 0) throw new ZeroDivisionError();
                $x = $result_val / $a;
            }
            elseif ($operator == '/') {
                if ($result_val == 0) throw new DivisionByZeroError(); // Или другая логика, если X = 0 / A
                $x = $a / $result_val;
            } else {
                return "Ошибка: Неизвестный оператор '$operator'.";
            }
        } elseif (strtoupper($right_operand) === 'X') {
            echo "Расположение неизвестной: Справа (второй операнд)
";
            $a_str = $left_operand;
            if (!is_numeric($a_str)) {
                return "Ошибка: Операнд слева должен быть числом.";
            }
            $a = (float)$a_str;

            // A [op] X = B
            if ($operator == '+') $x = $result_val - $a;
            elseif ($operator == '-') $x = $a - $result_val;
            elseif ($operator == '*') {
                if ($a == 0) throw new ZeroDivisionError();
                $x = $result_val / $a;
            }
            elseif ($operator == '/') {
                if ($result_val == 0) throw new DivisionByZeroError();
                $x = $a / $result_val;
            } else {
                return "Ошибка: Неизвестный оператор '$operator'.";
            }
        } else {
            return "Ошибка: Переменная X не найдена.";
        }

        return "Значение X = " . $x;

    } catch (ZeroDivisionError $e) {
        return "Ошибка: Деление на ноль.";
    } catch (Exception $e) {
        return "Произошла непредвиденная ошибка: " . $e->getMessage();
    }
}

// Пример использования
$equation_input = "4 * X = 36";
echo solveEquation($equation_input);

echo "

";

// Другой пример
$equation_input_2 = "X / 5 = 10";
echo solveEquation($equation_input_2);

echo "

";

// Пример с ошибкой
$equation_input_3 = "X + Y = 10";
echo solveEquation($equation_input_3);

?>