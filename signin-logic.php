<?php

require 'config/database.php';

if (isset($_POST['submit'])) {
    // Get form data
    $username_email = filter_var($_POST['username_email'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $password = filter_var($_POST['password'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    // Validate input
    if (!$username_email) {
        $_SESSION['signin'] = "username or email required";
    } elseif (!$password) {
        $_SESSION['signin'] = "password required";
    } else {
        // Fetch user from database using prepared statement
        $stmt = $connection->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username_email, $username_email);
        $stmt->execute();
        $fetch_user_result = $stmt->get_result();

        if ($fetch_user_result->num_rows == 1) {
            // Convert the record into assoc array
            $user_record = $fetch_user_result->fetch_assoc();
            $db_password = $user_record['password'];

            // Compare form password with database password
            if (password_verify($password, $db_password)) {
                // Set session for access control
                $_SESSION['user-id'] = $user_record['id'];

                // Set session if user is an admin
                if ($user_record['is_admin'] == 1) {
                    $_SESSION['user_is_admin'] = true;
                }

                // Log user in
                header('location: ' . ROOT_URL . 'admin/');
                die();
            } else {
                $_SESSION['signin'] = "incorrect username or password";
            }
        } else {
            $_SESSION['signin'] = "user not found";
        }
    }

    // If any problem, redirect back to signin page
    if (isset($_SESSION['signin'])) {
        $_SESSION['signin-data'] = $_POST;
        header('location: ' . ROOT_URL . 'signin.php');
        die();
    }
} else {
    // If button wasn’t clicked, back to signin page
    header('location: ' . ROOT_URL . 'signin.php');
    die();
}
