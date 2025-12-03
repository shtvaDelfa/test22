<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Просмотр отзывов</title>
    <style>
        /* Стили для всей страницы */
        body { font-family: Arial; max-width: 800px; margin: 20px auto; padding: 20px; }
        /* Стили для карточки сообщения */
        .message { background: white; padding: 15px; margin: 10px 0; border: 1px solid #ddd; }
        /* Стили для имени автора */
        .author { font-weight: bold; color: #007bff; }
        /* Стили для даты сообщения */
        .date { color: #666; font-size: 12px; }
        /* Стили для кнопки возврата */
        .back { display: block; margin-top: 20px; text-align: center; }
    </style>
</head>
<body>
    <h1>Все отзывы</h1>

    <?php
    // Проверяем существование файла с сообщениями
    if (file_exists('messages.csv')) {
        // Открываем файл для чтения
        $file = fopen('messages.csv', 'r');
        
        // Пропускаем первую строку (заголовок)
        $header = fgetcsv($file, 0, ";");
        
        // Создаем массив для хранения сообщений
        $messages = array();
        
        // Читаем файл построчно до конца
        while (($row = fgetcsv($file, 0, ";")) !== false) {
            // Проверяем, что строка содержит все необходимые данные
            if (count($row) >= 3 && !empty(trim($row[0]))) {
                // Добавляем строку в массив сообщений
                $messages[] = $row;
            }
        }
        
        // Закрываем файл
        fclose($file);
        
        // Проверяем, есть ли сообщения
        if (!empty($messages)) {
            // Переворачиваем массив, чтобы новые сообщения были сверху
            $messages = array_reverse($messages);
            
            // Проходим по каждому сообщению
            foreach ($messages as $message) {
                // Начало карточки сообщения
                echo "<div class='message'>";
                // Вывод имени автора с защитой от XSS (индекс 0 - имя)
                echo "<div class='author'>" . htmlspecialchars($message[0]) . "</div>";
                // Вывод даты сообщения с защитой от XSS (индекс 2 - дата)
                echo "<div class='date'>" . htmlspecialchars($message[2]) . " (Екб)</div>";
                // Вывод текста сообщения с защитой от XSS и преобразованием переносов строк в <br> (индекс 1 - сообщение)
                echo "<div>" . nl2br(htmlspecialchars($message[1])) . "</div>";
                // Конец карточки сообщения
                echo "</div>";
            }
        } else {
            // Сообщение если нет данных (только заголовок)
            echo "<p>Отзывов пока нет.</p>";
        }
    } else {
        // Сообщение если файл не существует
        echo "<p>Отзывов пока нет.</p>";
    }
    ?>

    <!-- Ссылка для возврата на главную страницу -->
    <a href="index.php" class="back">Вернуться на главную</a>
</body>
</html>