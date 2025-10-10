<?php

require 'config/database.php';

// check if the category ID is passed through the URL
if (isset($_GET['id'])) {

    // clean the category ID from the URL
    $id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);

    // 1️⃣ Update all posts that belong to this category
    // change their category to the "Uncategorized" category (ID = 6)
    $update_stmt = $connection->prepare("UPDATE posts SET category_id = 6 WHERE category_id = ?");
    $update_stmt->bind_param("i", $id);
    $update_stmt->execute();

    // check if the update query ran successfully
    if (!$update_stmt->errno) {

        // 2️⃣ Delete the category itself
        $delete_stmt = $connection->prepare("DELETE FROM categories WHERE id = ? LIMIT 1");
        $delete_stmt->bind_param("i", $id);
        $delete_stmt->execute();

        // if deletion works, set success message
        if (!$delete_stmt->errno) {
            $_SESSION['delete-category-success'] = "category deleted successfully";
        }

        $delete_stmt->close();
    }

    $update_stmt->close();
}

// redirect back to manage categories page
header('location: ' . ROOT_URL . 'admin/manage-categories.php');
die();
