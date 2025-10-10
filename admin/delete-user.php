<?php

require 'config/database.php';

// check if a user ID is passed in the URL
if (isset($_GET['id'])) {

    // clean the user ID from the URL
    $id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);

    // 1️⃣ Fetch user data from database
    $select_user_stmt = $connection->prepare("SELECT * FROM users WHERE id = ?");
    $select_user_stmt->bind_param("i", $id);
    $select_user_stmt->execute();
    $user_result = $select_user_stmt->get_result();

    // make sure exactly one user is found
    if ($user_result->num_rows === 1) {
        $user = $user_result->fetch_assoc();

        // handle avatar (for future feature)
        $avatar_name = $user['avatar'];
        $avatar_path = '../images/' . $avatar_name;

        // delete avatar file if it exists
        if ($avatar_path && file_exists($avatar_path)) {
            unlink($avatar_path);
        }
    }

    $select_user_stmt->close();

    // 2️⃣ Fetch and delete all post thumbnails that belong to this user
    $select_thumbnails_stmt = $connection->prepare("SELECT thumbnail FROM posts WHERE author_id = ?");
    $select_thumbnails_stmt->bind_param("i", $id);
    $select_thumbnails_stmt->execute();
    $thumbnails_result = $select_thumbnails_stmt->get_result();

    // loop through all thumbnails and remove them from the images folder
    if ($thumbnails_result->num_rows > 0) {
        while ($thumbnail = $thumbnails_result->fetch_assoc()) {
            $thumbnail_path = '../images/' . $thumbnail['thumbnail'];
            if ($thumbnail_path && file_exists($thumbnail_path)) {
                unlink($thumbnail_path);
            }
        }
    }

    $select_thumbnails_stmt->close();

    // 3️⃣ Delete the user from the database
    $delete_user_stmt = $connection->prepare("DELETE FROM users WHERE id = ?");
    $delete_user_stmt->bind_param("i", $id);
    $delete_user_stmt->execute();

    // check if deletion succeeded
    if ($delete_user_stmt->errno) {
        $_SESSION['delete-user'] = "couldn't delete {$user['firstname']} {$user['lastname']}";
    } else {
        $_SESSION['delete-user-success'] = "{$user['firstname']} {$user['lastname']} deleted";
    }

    $delete_user_stmt->close();
}

// 4️⃣ Redirect back to the manage users page
header('location: ' . ROOT_URL . 'admin/manage-users.php');
die();
