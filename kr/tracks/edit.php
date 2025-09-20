<?php
require_once '../config.php';

if (!isset($_GET['id'])) {
    header('Location: ../index.php');
    exit;
}

$id = intval($_GET['id']);


$track_sql = "SELECT * FROM tracks WHERE id = $id";
$track_result = $conn->query($track_sql);
$track = $track_result->fetch_assoc();

$album_sql = "SELECT * FROM albums WHERE id = {$track['album_id']}";
$album_result = $conn->query($album_sql);
$album = $album_result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($conn->real_escape_string($_POST['title']));
    
    if (!empty($title)) {
        $sql = "UPDATE tracks SET title = '$title' WHERE id = $id";
        
        if ($conn->query($sql) === TRUE) {
            header("Location: list.php?album_id={$track['album_id']}");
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
    <title>Редактировать трек - <?= htmlspecialchars($track['title']) ?></title>
    <link rel="stylesheet" href="../styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1><i class="fa-solid fa-play"style="color: #ff6b6b;
            margin-right: 0.2em; "></i> Редактировать трек</h1>
                <p class="album-info">
                    <i class="fas fa-compact-disc" style="color: #ff6b6b"></i> Альбом: <?= htmlspecialchars($album['title']) ?>
                </p>
            </div>
            <a href="list.php?album_id=<?= $track['album_id'] ?>" class="btn-cancel">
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
                           value="<?= htmlspecialchars($track['title']) ?>" 
                           placeholder="Введите название трека" required>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-save"></i> Сохранить изменения
                    </button>
                    <a href="list.php?album_id=<?= $track['album_id'] ?>" class="btn-cancel">
                        <i class="fas fa-times"></i> Отмена
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>

<?php $conn->close(); ?>