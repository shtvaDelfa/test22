<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Все профили</title>
</head>
<body>
    <h1>Все пользователи</h1>
    
    <?php
    if (file_exists('users.json')) {
        $users = json_decode(file_get_contents('users.json'), true);
        
        foreach ($users as $user) {
            echo "<div style='border: 1px solid #ccc; padding: 10px; margin: 10px;'>";
            echo "<h3>" . htmlspecialchars($user['username']) . "</h3>";
            echo "<img src='uploads/" . htmlspecialchars($user['avatar']) . "' width='100'>";
            echo "</div>";
        }
    } else {
        echo "<p>Пользователей пока нет</p>";
    }
    ?>
    <br>
    <a href="index.php">Создать профиль</a>
</body>
</html>