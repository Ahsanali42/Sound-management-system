<?php
include '../includes/db.php';

$videoId = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($videoId > 0) {

    $videoDetails = $conn->query("SELECT image, file FROM videos WHERE id = $videoId");

    if ($videoDetails->num_rows > 0) {
        $video = $videoDetails->fetch_assoc();


        $thumbnailPath = '../uploads/' . $video['image'];
        if (!empty($video['image']) && file_exists($thumbnailPath)){
            unlink($thumbnailPath);
        }


        $videoPath = '../uploads/videos/' . $video['file'];
        if (!empty($video['file']) && file_exists($videoPath)){
            unlink($videoPath);
        }

        $conn->query("DELETE FROM videos WHERE id = $videoId");
    }
}

header("Location: video_manage.php");
exit;
?>
