<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Гостевая книга</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        h1 {
            color: #333;
            text-align: center;
        }
        form {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        input, textarea {
            width: 100%;
            padding: 8px;
            margin: 5px 0;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #0056b3;
        }
        hr {
            margin: 30px 0;
        }
        a {
            display: inline-block;
            background-color: #28a745;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 4px;
        }
        a:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
    <!-- 1 задание
    <h1>Оставьте ваш отзыв</h1>
    <form action="save_message.php" method="POST">
        <p><strong>Ваше имя:</strong></p>
        <input type="text" id="name" name="name" required>
        
        <p><strong>Ваше сообщение:</strong></p>
        <textarea id="message" name="message" rows="4" cols="50" required></textarea>
        
        <br><br>
        <button type="submit">Отправить</button>
    </form>
    
    <hr>
    <a href="view_messages.php">Посмотреть все отзывы</a> -->


      <h1>Создайте ваш профиль</h1>
    
    <form action="save_profile.php" method="POST" enctype="multipart/form-data">
        <p>Имя пользователя:</p>
        <input type="text" name="username" required><br><br>

        <p>Загрузите аватар (JPG, PNG):</p>
        <input type="file" name="avatar" accept=".jpg, .jpeg, .png" required><br><br>

        <button>Создать профиль</button>
    </form>

    <a href="./view_profile.php">Посмотреть фото</a>

</body>
</html>