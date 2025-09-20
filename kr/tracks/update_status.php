<?php
require_once '../config.php';

if (isset($_GET['id']) && isset($_GET['status']) && isset($_GET['album_id'])) {
    $id = intval($_GET['id']);
    $status = $conn->real_escape_string($_GET['status']);
    $album_id = intval($_GET['album_id']);
    

    $sql = "UPDATE tracks SET status = '$status' WHERE id = $id";
    $conn->query($sql);
    

    updateAlbumStatus($conn, $album_id);
}

header("Location: list.php?album_id=$album_id");
exit;
?>