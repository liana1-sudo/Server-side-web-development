const display = document.getElementById("display");

// Функция для добавления символов на дисплей
function addToDisplay(value) {
  if (value === "C") {
    display.value = ""; // Очистка дисплея
  } else if (value === "=") {
    calculate(); // Запуск вычисления
  } else {
    display.value += value; // Добавляем символ к текущему значению
  }
}

// Функция для отправки выражения на сервер и получения результата
async function calculate() {
  const expression = display.value;
  if (!expression) return; // Нечего вычислять

  try {
    // Отправляем данные на сервер (например, на ваш PHP-скрипт)
    // В задании указано POST-параметр, но потом упоминается GET.
    // Для начала, давайте отправим как POST (используя Fetch API)
    const response = await fetch("calculator.php", {
      // Укажите путь к вашему PHP-скрипту
      method: "POST",
      headers: {
        "Content-Type": "application/x-www-form-urlencoded",
      },
      // Формируем данные для POST-запроса
      body: `expression=${encodeURIComponent(expression)}`,
    });

    if (!response.ok) {
      throw new Error(`HTTP error! status: ${response.status}`);
    }

    const result = await response.text(); // Ожидаем получить результат в виде текста
    display.value = result; // Отображаем результат
  } catch (error) {
    console.error("Ошибка при вычислении:", error);
    display.value = "Error"; // Показываем ошибку пользователю
  }
}
