<?php
include '../includes/db.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    $query = $conn->query("SELECT image, file FROM music WHERE id = $id");
    if ($query->num_rows > 0) {
        $row = $query->fetch_assoc();
        if (file_exists('../uploads/' . $row['image'])) unlink('../uploads/' . $row['image']);
        if (file_exists('../uploads/' . $row['file'])) unlink('../uploads/' . $row['file']);
        $conn->query("DELETE FROM music WHERE id = $id");
    }
}

header("Location: music_manage.php");
exit;
?>
