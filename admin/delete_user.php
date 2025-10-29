<?php
include '../includes/db.php'; 


$userId = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($userId > 0) {
    
    $checkUser = $conn->query("SELECT * FROM users WHERE id = $userId");

    if ($checkUser->num_rows > 0) {
        
        $conn->query("DELETE FROM reviews WHERE user_id = $userId");

        
        $deleteUser = $conn->query("DELETE FROM users WHERE id = $userId");

        if ($deleteUser) {
            header("Location: user_manage.php?msg=deleted");
            exit;
        } else {
            echo "Error: User delete nahi ho raha.";
        }
    } else {
        echo "User not found.";
    }
} else {
    echo "Invalid User ID.";
}
?>
