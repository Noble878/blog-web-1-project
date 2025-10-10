<?php

require 'config/database.php';

// Get signup form data if signup button was clicked
if (isset($_POST['submit'])) {
    $firstname = filter_var($_POST['firstname'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $lastname = filter_var($_POST['lastname'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $username = filter_var($_POST['username'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $createpassword = filter_var($_POST['createpassword'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $confirmpassword = filter_var($_POST['confirmpassword'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $avatar = $_FILES['avatar'];

    // Validate input values
    if (!$firstname) {
        $_SESSION['signup'] = "please enter your first name";
    } elseif (!$lastname) {
        $_SESSION['signup'] = "please enter your last name";
    } elseif (!$username) {
        $_SESSION['signup'] = "please enter your user name";
    } elseif (!$email) {
        $_SESSION['signup'] = "please enter your email";
    } elseif (strlen($createpassword) < 8 || strlen($confirmpassword) < 8) {
        $_SESSION['signup'] = "password should be more than 8 characters";
    } elseif (!$avatar['name']) {
        $_SESSION['signup'] = "please add an avatar";
    } else {

        // Check if passwords match
        if ($createpassword !== $confirmpassword) {
            $_SESSION['signup'] = "passwords dont match";
        } else {
            // Hash password
            $hashed_password = password_hash($createpassword, PASSWORD_DEFAULT);

            // Check if username or email already exists using prepared statement
            $stmt = $connection->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
            $stmt->bind_param("ss", $username, $email);
            $stmt->execute();
            $user_check_result = $stmt->get_result();

            if ($user_check_result->num_rows > 0) {
                $_SESSION['signup'] = 'username or email already exist';
            } else {
                // Work on avatar
                $time = time(); // make each image name unique
                $avatar_name = $time . $avatar['name'];
                $avatar_tmp_name = $avatar['tmp_name'];
                $avatar_destination_path = 'images/' . $avatar_name;

                // Make sure file is an image
                $allowed_files = ['png', 'jpg', 'jpeg'];
                $extension = explode('.', $avatar_name);
                $extension = strtolower(end($extension));

                if (in_array($extension, $allowed_files)) {
                    // Make sure image is not too large (1MB)
                    if ($avatar['size'] < 1000000) {
                        // Upload avatar
                        move_uploaded_file($avatar_tmp_name, $avatar_destination_path);
                    } else {
                        $_SESSION['signup'] = "file size too big. should be less than 1mb";
                    }
                } else {
                    $_SESSION['signup'] = "file should be png, jpg or jpeg";
                }
            }
        }
    }

    // Redirect back to signup page if there’s any problem
    if (isset($_SESSION['signup'])) {
        header('location:' . ROOT_URL . 'signup.php');
        die();
    } else {
        // Insert new user using prepared statement
        $stmt = $connection->prepare("INSERT INTO users (firstname, lastname, username, email, password, is_admin, avatar) VALUES (?, ?, ?, ?, ?, 0, ?)");
        $stmt->bind_param("ssssss", $firstname, $lastname, $username, $email, $hashed_password, $avatar_name);

        if ($stmt->execute()) {
            // Redirect to the login page
            $_SESSION['signup-success'] = "registration successful. please log in";
            header('location: ' . ROOT_URL . 'signin.php');
            die();
        }
    }
} else {
    // If button wasn’t clicked, back to signup page
    header('location: ' . ROOT_URL . 'signup.php');
    die();
}
