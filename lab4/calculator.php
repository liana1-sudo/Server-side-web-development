<?php
header('Content-Type: text/plain; charset=utf-8');

/**
 * Безопасный рекурсивный парсер арифметических выражений
 * Поддерживает: + - * / ^ ( ) sqrt pow ln log ! унарный минус
 */

class MathParser {
    private $tokens;
    private $pos;

    public function parse($expression) {
        $this->tokens = $this->tokenize($expression);
        $this->pos = 0;
        if (count($this->tokens) === 0) {
            throw new Exception("Пустое выражение");
        }
        $result = $this->parseExpression();
        if ($this->pos < count($this->tokens)) {
            throw new Exception("Неожиданный символ: " . $this->tokens[$this->pos]);
        }
        return $result;
    }

    private function tokenize($expr) {
        $expr = str_replace(' ', '', $expr);
        if ($expr === '') return [];
        
        // Добавили поддержку чисел вида .5
        $pattern = '/(\d+(?:\.\d+)?|\.\d+|sqrt|pow|ln|log|[\+\-\*\/\^\(\)\!])/i';
        preg_match_all($pattern, $expr, $matches);
        $tokens = $matches[1];
        
        // Проверка на неразобранные символы
        $reconstructed = implode('', $tokens);
        if ($reconstructed !== $expr) {
            $len = 0;
            foreach ($tokens as $t) {
                if (strpos($expr, $t, $len) === $len) {
                    $len += strlen($t);
                } else {
                    break;
                }
            }
            $bad = substr($expr, $len, 1);
            throw new Exception("Некорректный символ: " . $bad);
        }
        
        // Нормализуем унарные операторы
        $newTokens = [];
        $prev = '';
        foreach ($tokens as $token) {
            if ($token === '-' && ($prev === '' || $prev === '(' || $this->isOperator($prev))) {
                $newTokens[] = 'u';
            } elseif ($token === '+' && ($prev === '' || $prev === '(' || $this->isOperator($prev))) {
                // унарный плюс игнорируем
            } else {
                $newTokens[] = $token;
            }
            $prev = $token;
        }
        return $newTokens;
    }

    private function isOperator($token) {
        return in_array($token, ['+', '-', '*', '/', '^', 'u']);
    }

    private function parseExpression() {
        $value = $this->parseTerm();
        while ($this->pos < count($this->tokens)) {
            $token = $this->tokens[$this->pos];
            if ($token === '+') {
                $this->pos++;
                $value += $this->parseTerm();
            } elseif ($token === '-') {
                $this->pos++;
                $value -= $this->parseTerm();
            } else {
                break;
            }
        }
        return $value;
    }

    private function parseTerm() {
        $value = $this->parsePower();
        while ($this->pos < count($this->tokens)) {
            $token = $this->tokens[$this->pos];
            if ($token === '*') {
                $this->pos++;
                $value *= $this->parsePower();
            } elseif ($token === '/') {
                $this->pos++;
                $denom = $this->parsePower();
                if ($denom == 0) throw new Exception("Деление на ноль");
                $value /= $denom;
            } else {
                break;
            }
        }
        return $value;
    }

    private function parsePower() {
        $base = $this->parseFactor();
        if ($this->pos < count($this->tokens) && $this->tokens[$this->pos] === '^') {
            $this->pos++;
            $exponent = $this->parsePower(); // правоассоциативность: 2^3^2 = 2^(3^2)
            if ($base == 0 && $exponent <= 0) throw new Exception("0 в неположительной степени");
            return pow($base, $exponent);
        }
        return $base;
    }

    private function parseFactor() {
        if ($this->pos >= count($this->tokens)) {
            throw new Exception("Неполное выражение");
        }
        
        $token = $this->tokens[$this->pos];
        if ($token === '(') {
            $this->pos++;
            $value = $this->parseExpression();
            if ($this->pos >= count($this->tokens) || $this->tokens[$this->pos] !== ')') {
                throw new Exception("Ожидалась ')'");
            }
            $this->pos++;
        } elseif ($token === 'u') {
            $this->pos++;
            $value = -$this->parseFactor();
        } elseif (is_numeric($token)) {
            $this->pos++;
            $value = (float)$token;
        } elseif ($this->isFunction($token)) {
            $value = $this->parseFunction($token);
        } else {
            throw new Exception("Неизвестный токен: $token");
        }
        
        // Проверка факториала после числа, скобки или функции
        if ($this->pos < count($this->tokens) && $this->tokens[$this->pos] === '!') {
            $this->pos++;
            $value = $this->factorial($value);
        }
        return $value;
    }

    private function isFunction($token) {
        return in_array(strtolower($token), ['sqrt', 'pow', 'ln', 'log']);
    }

    private function parseFunction($func) {
        $this->pos++;
        if ($this->pos >= count($this->tokens) || $this->tokens[$this->pos] !== '(') {
            throw new Exception("Ожидалась '(' после функции $func");
        }
        $this->pos++;
        $arg1 = $this->parseExpression();
        $arg2 = null;
        if (strtolower($func) === 'pow') {
            if ($this->pos >= count($this->tokens) || $this->tokens[$this->pos] !== ',') {
                throw new Exception("Ожидалась ',' в функции pow");
            }
            $this->pos++;
            $arg2 = $this->parseExpression();
        }
        if ($this->pos >= count($this->tokens) || $this->tokens[$this->pos] !== ')') {
            throw new Exception("Ожидалась ')' после аргументов функции $func");
        }
        $this->pos++;

        switch (strtolower($func)) {
            case 'sqrt':
                if ($arg1 < 0) throw new Exception("Отрицательный аргумент sqrt");
                return sqrt($arg1);
            case 'ln':
                if ($arg1 <= 0) throw new Exception("ln от неположительного числа");
                return log($arg1);
            case 'log':
                if ($arg1 <= 0) throw new Exception("log от неположительного числа");
                return log10($arg1);
            case 'pow':
                if ($arg1 == 0 && $arg2 <= 0) throw new Exception("0 в неположительной степени");
                return pow($arg1, $arg2);
            default:
                throw new Exception("Неизвестная функция");
        }
    }

    private function factorial($n) {
        if (!is_numeric($n) || $n < 0 || floor($n) != $n) {
            throw new Exception("Факториал только для неотрицательных целых чисел");
        }
        $result = 1;
        for ($i = 2; $i <= $n; $i++) $result *= $i;
        return $result;
    }
}

// ---------- Обработка POST-запроса ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['expression'])) {
    $expression = trim($_POST['expression']);
    if ($expression === '') {
        echo "Error: пустое выражение";
        exit;
    }
    try {
        $parser = new MathParser();
        $result = $parser->parse($expression);
        // Форматируем вывод: если целое число, показываем без .0
        if (floor($result) == $result) {
            echo (int)$result;
        } else {
            echo round($result, 10); // убираем излишнюю точность
        }
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    echo "Error: отправьте выражение методом POST с параметром 'expression'";
}
