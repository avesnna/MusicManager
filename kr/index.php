<?php
require_once 'config.php';


$sql = "SELECT * FROM albums ORDER BY created_at DESC";
$result = $conn->query($sql);
$albums = [];

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        
        $album_id = $row['id'];
        $tracks_sql = "SELECT COUNT(*) as total_tracks, 
                      SUM(CASE WHEN status = 'прослушан' THEN 1 ELSE 0 END) as listened_tracks 
                      FROM tracks WHERE album_id = $album_id";
        $tracks_result = $conn->query($tracks_sql);
        $tracks_info = $tracks_result->fetch_assoc();
        
        $row['total_tracks'] = $tracks_info['total_tracks'];
        $row['listened_tracks'] = $tracks_info['listened_tracks'];
        $albums[] = $row;
    }
}


function formatDate($date) {
    $months = [
        'января', 'февраля', 'марта', 'апреля', 'мая', 'июня',
        'июля', 'августа', 'сентября', 'октября', 'ноября', 'декабря'
    ];
    $timestamp = strtotime($date);
    return date('j', $timestamp) . ' ' . $months[date('n', $timestamp) - 1] . ' ' . date('Y', $timestamp);
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Менеджер музыкальных альбомов</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <div class="header">
        
            <h1><i class="fa-solid fa-play"style="color: #ff6b6b;
            margin-right: 0.2em; "></i>МЕНЕДЖЕР АЛЬБОМОВ</h1>
            <a href="albums/add.php" class="btn-add">
                <i class="fas fa-plus"></i> Добавить альбом
            </a>
        </div>
        
        <div class="albums-list">
            <?php if (count($albums) > 0): ?>
                <?php foreach ($albums as $album): ?>
                <div class="album-card">
                    <div class="vinyl-icon">
                        <i class="fas fa-compact-disc"></i>
                    </div>
                    
                    <div class="album-content">
                        
                        <div class="album-title"><?= htmlspecialchars($album['title']) ?></div>
                        <div class="album-artist">
                            <i class="fas fa-user"></i> <?= htmlspecialchars($album['artist']) ?>
                        </div>
                        
                        <div class="album-meta">
                            <span class="meta-item album-year">
                                <i class="fas fa-calendar"></i> <?= htmlspecialchars($album['year']) ?>
                            </span>
                            <span class="meta-item">
                                <i class="fas fa-music"></i> <?= $album['total_tracks'] ?> треков
                            </span>
                            <span class="meta-item">
                                <i class="fas fa-headphones"></i> <?= $album['listened_tracks'] ?> прослушано
                            </span>
                        </div>
                        
                        <span class="album-status status-<?= str_replace(' ', '-', $album['status']) ?>">
                            <i class="fas fa-<?= $album['status'] === 'прослушан' ? 'check-circle' : ($album['status'] === 'прослушан частично' ? 'pause-circle' : 'clock') ?>"></i>
                            <?= htmlspecialchars($album['status']) ?>
                        </span>
                        
                        <div class="album-actions">
                            <a href="tracks/list.php?album_id=<?= $album['id'] ?>" class="btn-action btn-tracks">
                                <i class="fas fa-list"></i> Треки
                            </a>
                            <a href="albums/edit.php?id=<?= $album['id'] ?>" class="btn-action btn-edit">
                                <i class="fas fa-edit"></i> Редактировать
                            </a>
                            <a href="albums/delete.php?id=<?= $album['id'] ?>" class="btn-action btn-delete" 
                               onclick="return confirm('Удалить альбом?')">
                                <i class="fas fa-trash"></i> Удалить
                            </a>
                        </div>
                    </div>
                    
                    <div class="more-menu">
                        <button class="more-btn">
                            <i class="fas fa-ellipsis-h"></i>
                        </button>
                        <div class="created-date">
                            <i class="fas fa-calendar-plus"></i> Альбом добавлен <?= formatDate($album['created_at']) ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-music"></i>
                    <h2>Нет альбомов</h2>
                    <p>Добавьте свой первый альбом в коллекцию</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>

<?php $conn->close(); ?>