<?php
include '../includes/db.php'; 

if (isset($_GET['delete'])) {
    $categoryId = intval($_GET['delete']);  

    if ($categoryId > 0) {
        $query = $conn->query("DELETE FROM categories WHERE id = $categoryId");
        if ($query) {
            header("Location: catogeries_manage.php");
            exit;
        } else {
            echo "Error deleting category.";
        }
    } else {
        echo "Invalid Category ID.";
    }
} else {
    echo "No category selected.";
}
?>
