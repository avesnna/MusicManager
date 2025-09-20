<?php
require_once '../config.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    

    $sql = "DELETE FROM tracks WHERE album_id = $id";
    $conn->query($sql);
    

    $sql = "DELETE FROM albums WHERE id = $id";
    $conn->query($sql);
}

header('Location: ../index.php');
exit;
?>