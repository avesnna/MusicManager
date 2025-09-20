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


$tracks_sql = "SELECT * FROM tracks WHERE album_id = $album_id ORDER BY created_at DESC";
$tracks_result = $conn->query($tracks_sql);
$tracks = [];

if ($tracks_result->num_rows > 0) {
    while($row = $tracks_result->fetch_assoc()) {
        $tracks[] = $row;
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
    <title>Треки альбома - <?= htmlspecialchars($album['title']) ?></title>
    <link rel="stylesheet" href="../styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1><i class="fas fa-compact-disc" style="color: #ff6b6b"></i> <?= htmlspecialchars($album['title']) ?></h1>
                <p class="album-artist"><i class="fas fa-user"></i> <?= htmlspecialchars($album['artist']) ?></p>
                <span class=" album-year">
                                <i class="fas fa-calendar"></i> <?= htmlspecialchars($album['year']) ?>
                            </span>
            </div>
            
            <div class="header-actions">
                <a href="add.php?album_id=<?= $album_id ?>" class="btn-add">
                    <i class="fas fa-plus"></i> Добавить трек
                </a>
                <a href="../index.php" class="btn-cancel">
                    <i class="fas fa-arrow-left"></i> К альбомам
                </a>
            </div>
        </div>

        <div class="tracks-list">
            <?php if (count($tracks) > 0): ?>
                <?php foreach ($tracks as $track): ?>
                <div class="track-card">
                    <div class="track-icon">
                        <i class="fas fa-music"></i>
                    </div>
                    
                    <div class="track-content">
                        <div class="track-title"><?= htmlspecialchars($track['title']) ?></div>
                        
                        <div class="track-meta">
                            <span class="track-status status-<?= $track['status'] === 'прослушан' ? 'listened' : 'unlistened' ?>">
                                <i class="fas fa-<?= $track['status'] === 'прослушан' ? 'check-circle' : 'clock' ?>"></i>
                                <?= htmlspecialchars($track['status']) ?>
                            </span>
                            <span class="track-date">
                                <i class="fas fa-calendar"></i> <?= formatDate($track['created_at']) ?>
                            </span>
                        </div>
                    </div>
                    
                    <div class="track-actions">
                        <a href="update_status.php?id=<?= $track['id'] ?>&status=<?= $track['status'] === 'прослушан' ? 'непрослушан' : 'прослушан' ?>&album_id=<?= $album_id ?>" 
                           class="btn-action <?= $track['status'] === 'прослушан' ? 'btn-unlisten' : 'btn-listen' ?>">
                            <i class="fas fa-<?= $track['status'] === 'прослушан' ? 'undo' : 'check' ?>"></i>
                        </a>
                        <a href="edit.php?id=<?= $track['id'] ?>" class="btn-action btn-edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="delete.php?id=<?= $track['id'] ?>&album_id=<?= $album_id ?>" 
                           class="btn-action btn-delete" onclick="return confirm('Удалить трек?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-music"></i>
                    <h2>Нет треков в этом альбоме</h2>
                    <p>Добавьте первый трек</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>

<?php $conn->close(); ?>