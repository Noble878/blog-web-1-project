<?php

require 'config/database.php';

// make sure edit-post button was clicked
if (isset($_POST['submit'])) {
    // get and sanitize form data
    $id = filter_var($_POST['id'], FILTER_SANITIZE_NUMBER_INT);
    $title = filter_var($_POST['title'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $body = filter_var($_POST['body'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $category_id = filter_var($_POST['category'], FILTER_SANITIZE_NUMBER_INT);
    $is_featured = filter_var($_POST['is_featured'], FILTER_SANITIZE_NUMBER_INT);
    $thumbnail = $_FILES['thumbnail'];
    $previous_thumbnail_name = filter_var($_POST['previous_thumbnail_name'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    // set is_featured to 0 if unchecked
    $is_featured = $is_featured == 1 ? 1 : 0;

    // validate input values
    if (!$title || !$category_id || !$body) {
        $_SESSION['edit-post'] = "Couldn't update post. Invalid form data on edit post page";
    } else {
        // delete existing thumbnail if new thumbnail is provided
        if ($thumbnail['name']) {
            $previous_thumbnail_path = '../images/' . $previous_thumbnail_name;

            // delete old thumbnail if exists
            if ($previous_thumbnail_path) {
                unlink($previous_thumbnail_path);
            }

            // rename image
            $time = time(); // make each image name unique using current timestamp
            $thumbnail_name = $time . $thumbnail['name'];
            $thumbnail_tmp_name = $thumbnail['tmp_name'];
            $thumbnail_destination_path = '../images/' . $thumbnail_name;

            // allowed image extensions
            $allowed_files = ['png', 'jpg', 'jpeg'];
            $extension = strtolower(pathinfo($thumbnail_name, PATHINFO_EXTENSION));

            // make sure file is valid and not too large
            if (in_array($extension, $allowed_files)) {
                if ($thumbnail['size'] < 2_000_000) {
                    move_uploaded_file($thumbnail_tmp_name, $thumbnail_destination_path);
                } else {
                    $_SESSION['edit-post'] = "Couldn't update post. Thumbnail size too big. Should be less than 2mb";
                }
            } else {
                $_SESSION['edit-post'] = "Couldn't update post. Thumbnail should be png, jpg, or jpeg";
            }
        }
    }

    // if there was a problem, redirect back
    if (isset($_SESSION['edit-post'])) {
        header('location: ' . ROOT_URL . 'admin/manage-posts.php');
        die();
    } else {
        // set thumbnail name if a new one was uploaded, else keep old one
        $thumbnail_to_insert = $thumbnail_name ?? $previous_thumbnail_name;

        // if this post is featured, set all other posts' is_featured to 0
        if ($is_featured == 1) {
            $stmt = $connection->prepare("UPDATE posts SET is_featured = 0");
            $stmt->execute();
        }

        // update post in database using prepared statement
        $stmt = $connection->prepare("UPDATE posts SET title = ?, body = ?, thumbnail = ?, category_id = ?, is_featured = ? WHERE id = ? LIMIT 1");
        $stmt->bind_param("sssiii", $title, $body, $thumbnail_to_insert, $category_id, $is_featured, $id);
        $stmt->execute();

        // check for errors
        if (!$stmt->errno) {
            $_SESSION['edit-post-success'] = "Post updated successfully";
        }

        $stmt->close();
    }
}

// redirect back to manage posts page
header('location: ' . ROOT_URL . 'admin/manage-posts.php');
die();
