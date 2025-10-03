<?php



require 'config/database.php';



//get signup form data if signup button was clicked
if(isset($_POST['submit'])){
$firstname=filter_var($_POST['firstname'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$lastname=filter_var($_POST['lastname'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$username=filter_var($_POST['username'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$email=filter_var($_POST['email'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$createpassword=filter_var($_POST['createpassword'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$confirmpassword=filter_var($_POST['confirmpassword'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);



// validate input values

if(!$firstname){
    $_SESSION['signup'] = "please enter your first name";
}

elseif(!$lastname){
    $_SESSION['signup'] = "please enter your last name";
}
elseif(!$username){
    $_SESSION['signup'] = "please enter your user name";
}
elseif(!$email){
    $_SESSION['signup'] = "please enter your email";
}
elseif(strlen($createpassword) < 8 || strlen($confirmpassword) < 8){
    $_SESSION['signup'] = "password should be more than 8 characters";
}

else{

//if passwords dont match

if($createpassword !== $confirmpassword){

    $_SESSION['signup'] = "passwords dont match";
}

else{
// hash password

$hashed_password = password_hash($createpassword, PASSWORD_DEFAULT);

//check if username or email already exist in the database

$user_check_query = "SELECT * FROM users WHERE username = '$username' OR email = '$email'";

$user_check_result = mysqli_query($connection, $user_check_query);

if(mysqli_num_rows($user_check_result) > 0){
$_SESSION['signup'] = 'username or email already exist';

}

else{

//work on avatar


}



}


}


//redirect back to signup page if theres any problem

if(isset($_SESSION['signup'])){
//pass form data back to signup page
header('location:' . ROOT_URL . 'signup.php');
die();


}

else{

//insert new user to the users table

$insert_user_query = "INSERT INTO users SET firstname ='$firstname', lastname='$lastname', username='$username', email='$email', password='$hashed_password', is_admin=0, avatar = null";

$insert_user_results = mysqli_query($connection, $insert_user_query);


if(!mysqli_errno($connection)){

    //redirect to the login page
    $_SESSION['signup-success']= "registration successful. please log in";
    header('location: ' . ROOT_URL . 'signin.php');
    die();
}


}


}


else{

// if button wasnt clicked, back to signup page

header('location: ' . ROOT_URL . 'signup.php');
die();


}