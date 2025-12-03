<?php
// Проверяем отправку формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Получаем данные из формы
    $username = trim($_POST['username']);
    $avatar = $_FILES['avatar'];
    
    // Проверяем загруженный файл
    if ($avatar['error'] === UPLOAD_ERR_OK) {
        
        // Проверяем тип файла
        $allowed_types = ['image/jpeg', 'image/png'];
        if (!in_array($avatar['type'], $allowed_types)) {
            die("Ошибка: разрешены только JPG и PNG файлы");
        }
        
        // Проверяем размер файла (2 МБ)
        if ($avatar['size'] > 2 * 1024 * 1024) {
            die("Ошибка: файл слишком большой (макс. 2 МБ)");
        }
        
        // Создаем папку uploads если нет
        if (!is_dir('uploads')) {
            mkdir('uploads');
        }
        
        // Генерируем уникальное имя файла
        $file_extension = pathinfo($avatar['name'], PATHINFO_EXTENSION);
        $new_filename = uniqid() . '.' . $file_extension;
        $destination = 'uploads/' . $new_filename;
        
        // Сохраняем файл
        if (move_uploaded_file($avatar['tmp_name'], $destination)) {
            
            // Читаем существующих пользователей
            $users = [];
            if (file_exists('users.json')) {
                $users = json_decode(file_get_contents('users.json'), true);
            }
            
            // Добавляем нового пользователя
            $users[] = [
                'username' => $username,
                'avatar' => $new_filename
            ];
            
            // Сохраняем в JSON
            file_put_contents('users.json', json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            
            // Выводим результат
            echo "<h1>Профиль создан!</h1>";
            echo "<p>Имя пользователя: $username</p>";
            echo "<p>Аватар:</p>";
            echo "<img src='$destination' width='200'><br><br>";
            echo "<a href='index.php'>Назад</a>";
            
        } else {
            echo "Ошибка при загрузке файла";
        }
        
    } else {
        echo "Ошибка загрузки файла";
    }
    
} else {
    header('Location: index.php');
}
?>