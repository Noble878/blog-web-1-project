<?php

require 'config/database.php';


if (isset($_POST['submit'])) {
    $author_id = $_SESSION['user-id'] ?? null; // fallback if not set
    $title = filter_var($_POST['title'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $body = filter_var($_POST['body'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $category_id = filter_var($_POST['category'], FILTER_SANITIZE_NUMBER_INT);
    $is_featured = filter_var($_POST['is_featured'] ?? 0, FILTER_SANITIZE_NUMBER_INT);
    $thumbnail = $_FILES['thumbnail'] ?? null;
    $thumbnail_name = ''; // initialize

    // Ensure is_featured is 1 or 0
    $is_featured = ($is_featured == 1) ? 1 : 0;

    // Validate form inputs
    if (!$title) {
        $_SESSION['add-post'] = "Please enter a post title.";
    } elseif (!$category_id) {
        $_SESSION['add-post'] = "Please select a category.";
    } elseif (!$body) {
        $_SESSION['add-post'] = "Please enter the post body.";
    } elseif (!isset($thumbnail['name']) || empty($thumbnail['name'])) {
        $_SESSION['add-post'] = "Please choose a thumbnail image.";
    }

    // Thumbnail upload handling
    if (!isset($_SESSION['add-post']) && $thumbnail) {
        $time = time();
        $thumbnail_name = $time . '_' . basename($thumbnail['name']);
        $thumbnail_tmp_name = $thumbnail['tmp_name'];
        $thumbnail_destination_path = '../images/' . $thumbnail_name;

        $allowed_extensions = ['png', 'jpg', 'jpeg'];
        $extension = strtolower(pathinfo($thumbnail_name, PATHINFO_EXTENSION));

        if (!in_array($extension, $allowed_extensions)) {
            $_SESSION['add-post'] = "File must be PNG, JPG, or JPEG.";
        } elseif ($thumbnail['size'] > 2_000_000) {
            $_SESSION['add-post'] = "File size must be under 2MB.";
        } else {
            move_uploaded_file($thumbnail_tmp_name, $thumbnail_destination_path);
        }
    }

    // If validation failed, preserve form data and redirect
    if (isset($_SESSION['add-post'])) {
        $_SESSION['add-post-data'] = $_POST;
        header('Location: ' . ROOT_URL . 'admin/add-post.php');
        exit();
    }

    // Set all existing posts' is_featured to 0 if current one is featured
    if ($is_featured == 1) {
        $zero_all_is_featured_query = "UPDATE posts SET is_featured = 0";
        mysqli_query($connection, $zero_all_is_featured_query);
    }

    // Insert new post
    $stmt = $connection->prepare("INSERT INTO posts (title, body, thumbnail, category_id, author_id, is_featured) VALUES (?, ?, ?, ?, ?, ?)");
    if (!$stmt) {
        die("Prepare failed: " . $connection->error);
    }
    $stmt->bind_param("sssiii", $title, $body, $thumbnail_name, $category_id, $author_id, $is_featured);

    if ($stmt->execute()) {
        $_SESSION['add-post-success'] = "New post added successfully.";
        header('Location: ' . ROOT_URL . 'admin/');
        exit();
    } else {
        $_SESSION['add-post'] = "Something went wrong while adding the post: " . $stmt->error;
        $_SESSION['add-post-data'] = $_POST;
        header('Location: ' . ROOT_URL . 'admin/add-post.php');
        exit();
    }
}

// Fallback redirect
header('Location: ' . ROOT_URL . 'admin/add-post.php');
exit();