<?php
require_once '../config.php';

if (!isset($_GET['album_id'])) {
    header('Location: ../index.php');
    exit;
}

$album_id = intval($_GET['album_id']);


$album_sql = "SELECT * FROM albums WHERE id = $album_id";
$album_result = $conn->query($album_sql);
$album = $album_result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($conn->real_escape_string($_POST['title']));
    
    if (!empty($title)) {
        $sql = "INSERT INTO tracks (album_id, title) VALUES ($album_id, '$title')";
        
        if ($conn->query($sql) === TRUE) {
            
            updateAlbumStatus($conn, $album_id);
            
            header("Location: list.php?album_id=$album_id");
            exit;
        } else {
            $error = "Ошибка: " . $conn->error;
        }
    } else {
        $error = "Введите название трека";
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Добавить трек - <?= htmlspecialchars($album['title']) ?></title>
    <link rel="stylesheet" href="../styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1><i class="fa-solid fa-play"style="color: #ff6b6b;
            margin-right: 0.2em; "></i>Добавить трек</h1>
                <p class="album-info">
                    <i class="fas fa-compact-disc" style="color: #ff6b6b"></i> Альбом: <?= htmlspecialchars($album['title']) ?>
                </p>
            </div>
            <a href="list.php?album_id=<?= $album_id ?>" class="btn-cancel">
                <i class="fas fa-arrow-left"></i> Назад к трекам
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
                        <i class="fas fa-music"></i> Название трека
                    </label>
                    <input type="text" name="title" class="form-input" 
                           placeholder="Введите название трека" required>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-plus"></i> Добавить трек
                    </button>
                    <a href="list.php?album_id=<?= $album_id ?>" class="btn-cancel">
                        <i class="fas fa-times"></i> Отмена
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>

<?php $conn->close(); ?>