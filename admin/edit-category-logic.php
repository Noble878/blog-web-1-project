<?php

require 'config/database.php';

// make sure the edit form was submitted
if (isset($_POST['submit'])) {

    // clean up form data
    $id = filter_var($_POST['id'], FILTER_SANITIZE_NUMBER_INT);
    $title = filter_var($_POST['title'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $description = filter_var($_POST['description'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    // validate inputs
    if (!$title || !$description) {
        $_SESSION['edit-category'] = "invalid input";
    } 
    else {
        // update category using a prepared statement
        $stmt = $connection->prepare("UPDATE categories SET title = ?, description = ? WHERE id = ? LIMIT 1");
        $stmt->bind_param("ssi", $title, $description, $id);
        $stmt->execute();

        // check for errors
        if ($stmt->errno) {
            $_SESSION['edit-category'] = "couldn't update category";
        } else {
            $_SESSION['edit-category-success'] = "category $title updated successfully";
        }

        $stmt->close();
    }
}

// redirect back to manage categories page
header('location: ' . ROOT_URL . 'admin/manage-categories.php');
die();
