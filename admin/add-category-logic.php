<?php

require 'config/database.php';

// check if the add category form was submitted
if (isset($_POST['submit'])) {

    // get and sanitize form data
    $title = filter_var($_POST['title'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $description = filter_var($_POST['description'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    // basic validation
    if (!$title) {
        $_SESSION['add-category'] = 'enter title';
    } elseif (!$description) {
        $_SESSION['add-category'] = 'enter description';
    }

    // if there was a validation problem, redirect back with data
    if (isset($_SESSION['add-category'])) {
        $_SESSION['add-category-data'] = $_POST;
        header('location: ' . ROOT_URL . 'admin/add-category.php');
        die();
    } else {
        // insert category into database using prepared statement
        $stmt = $connection->prepare("INSERT INTO categories (title, description) VALUES (?, ?)");
        $stmt->bind_param("ss", $title, $description);
        $stmt->execute();

        // check for errors
        if ($stmt->errno) {
            $_SESSION['add-category'] = "failed to add category";
            header('location: ' . ROOT_URL . 'admin/add-category.php');
            die();
        } else {
            $_SESSION['add-category-success'] = "category $title added successfully";
            header('location: ' . ROOT_URL . 'admin/manage-categories.php');
            die();
        }

        // close the statement
        $stmt->close();
    }
}
