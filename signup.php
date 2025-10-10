
<?php
session_start();
require 'config/constants.php';

?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog</title>

    

    <link rel="stylesheet" href="css/index.css">

<!-- icons-->

    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css">
    
    <!-- googlefonts-->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500&family=Poppins:wght@600&display=swap" rel="stylesheet">

</head>
<body>


<section class="form_section">

<div class="container form_section_container">
<h2>Sign Up</h2>
<?php if (isset($_SESSION['signup'])) : ?>

<div class="alert_message error">

    <p>

<?= $_SESSION['signup'];
unset($_SESSION['signup']); 
?>


    </p>


</div>



    <?php endif ?>



<form action="<?= ROOT_URL ?>signup-logic.php" enctype="multipart/form-data" method="POST">

<input type="text" name="firstname" placeholder="First Name">
<input type="text" name="lastname" placeholder="Last Name">
<input type="text" name="username" placeholder="Username">
<input type="email" name="email" placeholder="Email">
<input type="password" name="createpassword" placeholder="Create Password">
<input type="password" name="confirmpassword" placeholder="confirm Password">
<div class="form_control">

<label for="avatar"> User Avatar</label>
<input type="file" id="avatar" name="avatar">
</div>

<button type="submit" class="btn" name="submit">Sign Up</button>
<small>Already have an account? <a href="signin.php">Sign In</a></small>


</form>

</div>

</section>

</body>
</html>








