<?php

require 'config/database.php';

// get form data if the submit button was clicked
if (isset($_POST['submit'])) {

    // sanitize user input
    $firstname = filter_var($_POST['firstname'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $lastname = filter_var($_POST['lastname'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $username = filter_var($_POST['username'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $createpassword = filter_var($_POST['createpassword'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $confirmpassword = filter_var($_POST['confirmpassword'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $is_admin = filter_var($_POST['userrole'], FILTER_SANITIZE_NUMBER_INT);
    $avatar = $_FILES['avatar'];

    // validate all input values
    if (!$firstname) {
        $_SESSION['add-user'] = "please enter your first name";
    } elseif (!$lastname) {
        $_SESSION['add-user'] = "please enter your last name";
    } elseif (!$username) {
        $_SESSION['add-user'] = "please enter your user name";
    } elseif (!$email) {
        $_SESSION['add-user'] = "please enter your email";
    } elseif (strlen($createpassword) < 8 || strlen($confirmpassword) < 8) {
        $_SESSION['add-user'] = "password should be more than 8 characters";
    } else {
        // check if passwords match
        if ($createpassword !== $confirmpassword) {
            $_SESSION['add-user'] = "passwords dont match";
        } else {
            // hash the password for security
            $hashed_password = password_hash($createpassword, PASSWORD_DEFAULT);

            // check if username or email already exists in the database using prepared statement
            $stmt = $connection->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
            $stmt->bind_param("ss", $username, $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $_SESSION['add-user'] = 'username or email already exist';
            } else {
                // handle avatar upload

                // rename avatar to make it unique using current timestamp
                $time = time();
                $avatar_name = $time . $avatar['name'];
                $avatar_tmp_name = $avatar['tmp_name'];
                $avatar_destination_path = '../images/' . $avatar_name;

                // check if the uploaded file is an allowed image type
                $allowed_files = ['png', 'jpg', 'jpeg'];
                $extension = explode('.', $avatar_name);
                $extension = end($extension);

                if (in_array($extension, $allowed_files)) {
                    // check if image size is less than 1MB
                    if ($avatar['size'] < 1000000) {
                        // upload avatar to the destination folder
                        move_uploaded_file($avatar_tmp_name, $avatar_destination_path);
                    } else {
                        $_SESSION['add-user'] = 'file size too big. should be less than 1mb';
                    }
                } else {
                    $_SESSION['add-user'] = 'file should be png, jpg or jpeg';
                }
            }
            $stmt->close();
        }
    }

    // if there was any problem, redirect back with data
    if (isset($_SESSION['add-user'])) {
        header('location:' . ROOT_URL . '/admin/add-user.php');
        die();
    } else {
        // insert the new user into the database using prepared statement
        $stmt = $connection->prepare("INSERT INTO users (firstname, lastname, username, email, password, is_admin, avatar) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssis", $firstname, $lastname, $username, $email, $hashed_password, $is_admin, $avatar_name);
        $stmt->execute();

        if (!$stmt->errno) {
            // redirect to manage users page with success message
            $_SESSION['add-user-success'] = "new user $firstname $lastname added successfully";
            header('location: ' . ROOT_URL . 'admin/manage-users.php');
            die();
        }

        $stmt->close();
    }
} else {
    // if the button wasn't clicked, redirect back
    header('location: ' . ROOT_URL . 'admin/add-user.php');
    die();
}
