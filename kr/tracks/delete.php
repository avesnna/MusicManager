<?php
require_once '../config.php';

if (isset($_GET['id']) && isset($_GET['album_id'])) {
    $id = intval($_GET['id']);
    $album_id = intval($_GET['album_id']);
    

    $sql = "DELETE FROM tracks WHERE id = $id";
    $conn->query($sql);
    

    updateAlbumStatus($conn, $album_id);
}

header("Location: list.php?album_id=$album_id");
exit;
?>