<?php
require 'config/database.php';

// check if the delete request has an id
if (isset($_GET['id'])) {
    // sanitize id
    $id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);

    // fetch post from database to delete its thumbnail
    $stmt = $connection->prepare("SELECT thumbnail FROM posts WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    // make sure we got back only one record
    if ($result->num_rows === 1) {
        $post = $result->fetch_assoc();
        $thumbnail_name = $post['thumbnail'];
        $thumbnail_path = '../images/' . $thumbnail_name;

        // delete image if it exists
        if ($thumbnail_path && file_exists($thumbnail_path)) {
            unlink($thumbnail_path);
        }

        // delete post from database using prepared statement
        $delete_stmt = $connection->prepare("DELETE FROM posts WHERE id = ? LIMIT 1");
        $delete_stmt->bind_param("i", $id);
        $delete_stmt->execute();

        // check if delete was successful
        if (!$delete_stmt->errno) {
            $_SESSION['delete-post-success'] = "Post deleted successfully";
        } else {
            $_SESSION['delete-post-error'] = "Couldn't delete post";
        }

        $delete_stmt->close();
    }

    $stmt->close();
}

// redirect back to admin page
header('location: ' . ROOT_URL . 'admin/');
die();
