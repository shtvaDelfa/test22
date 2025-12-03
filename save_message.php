<?php
// Устанавливаем часовой пояс Екатеринбурга ПЕРВЫМ ДЕЛОМ
date_default_timezone_set('Asia/Yekaterinburg');

// Проверяем, были ли отправлены данные методом POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Получаем данные из формы
    $name = trim($_POST['name']);
    $message = trim($_POST['message']);
    
    // Проверяем, что оба поля заполнены
    if (!empty($name) && !empty($message)) {
        
        $filename = 'messages.csv';
        
        // Проверяем, существует ли файл и пустой ли он
        $fileExists = file_exists($filename);
        $fileSize = $fileExists ? filesize($filename) : 0;
        
        // Создаем или открываем файл для записи (режим 'a' - добавление в конец)
        $file = fopen($filename, 'a');
        
        // Если файл новый или пустой, добавляем BOM и заголовки
        if ($fileSize == 0) {
            fwrite($file, "\xEF\xBB\xBF"); // BOM для UTF-8
            fputcsv($file, ['Имя', 'Сообщение', 'Дата добавления'], ";");
        }
        
        // Подготавливаем данные для записи (теперь дата будет в правильном часовом поясе)
        $date = date('Y-m-d H:i:s');
        
        // Записываем данные в CSV
        fputcsv($file, [$name, $message, $date], ";");
        
        // Закрываем файл
        fclose($file);
        
        // Перенаправляем на страницу просмотра сообщений
        header('Location: view_messages.php');
        exit();
        
    } else {
        // Если данные не заполнены, выводим ошибку
        echo "Пожалуйста, заполните все поля!";
        echo "<br><a href='index.html'>Вернуться назад</a>";
    }
    
} else {
    // Если запрос не POST, перенаправляем на главную
    header('Location: index.html');
    exit();
}
?>