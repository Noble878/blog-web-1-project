<?php

require 'config/database.php';

// make sure the form was submitted
if (isset($_POST['submit'])) {

    // get and sanitize form inputs
    $id = filter_var($_POST['id'], FILTER_SANITIZE_NUMBER_INT);
    $firstname = filter_var($_POST['firstname'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $lastname = filter_var($_POST['lastname'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $is_admin = filter_var($_POST['userrole'], FILTER_SANITIZE_NUMBER_INT);

    // validate input
    if (!$firstname || !$lastname) {
        $_SESSION['edit-user'] = 'invalid form input on edit page';
    } 
    else {
        // prepare SQL update statement
        $stmt = $connection->prepare("UPDATE users SET firstname = ?, lastname = ?, is_admin = ? WHERE id = ? LIMIT 1");
        $stmt->bind_param("ssii", $firstname, $lastname, $is_admin, $id);
        $stmt->execute();

        // check for errors
        if ($stmt->errno) {
            $_SESSION['edit-user'] = 'Failed to update user';
        } else {
            $_SESSION['edit-user-success'] = "user $firstname $lastname updated successfully";
        }

        $stmt->close();
    }
}

// redirect to manage users page
header('location: ' . ROOT_URL . 'admin/manage-users.php');
die();
