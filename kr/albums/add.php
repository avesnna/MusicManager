<?php
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($conn->real_escape_string($_POST['title']));
    $artist = trim($conn->real_escape_string($_POST['artist']));
    $year = intval($_POST['year']);

    
    if (!empty($title) && !empty($artist)) {
        $sql = "INSERT INTO albums (title, artist, year) VALUES ('$title', '$artist', $year)";
        
        if ($conn->query($sql) === TRUE) {
            header('Location: ../index.php');
            exit;
        } else {
            $error = "Ошибка: " . $conn->error;
        }
    } else {
        $error = "Заполните все обязательные поля";
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Добавить альбом</title>
    <link rel="stylesheet" href="../styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fa-solid fa-play"style="color: #ff6b6b;
            margin-right: 0.2em; "> </i>Добавить альбом</h1>
            <a href="../index.php" class="btn-cancel">
                <i class="fas fa-arrow-left"></i> Назад
            </a>
        </div>
        
        <div class="form-container">
            <?php if (isset($error)): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i> <?= $error ?>
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label class="form-label">
                    <i class="fa-solid fa-record-vinyl" ></i> Название альбома
                    </label>
                    <input type="text" name="title" class="form-input" placeholder="Введите название альбома" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-user" ></i> Исполнитель
                    </label>
                    <input type="text" name="artist" class="form-input" placeholder="Введите имя исполнителя" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-calendar" ></i> Год выпуска
                    </label>
                    <input type="number" name="year" class="form-input" placeholder="2023" min="1900" max="2100">
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn-submit">
                    <i class="fas fa-plus"></i>Добавить альбом
                    </button>
                    <a href="../index.php" class="btn-cancel">
                        <i class="fas fa-times"></i> Отмена
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>

<?php $conn->close(); ?>