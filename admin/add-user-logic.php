<?php



require 'config/database.php';



//get  form data if submit button was clicked
if(isset($_POST['submit'])){
$firstname=filter_var($_POST['firstname'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$lastname=filter_var($_POST['lastname'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$username=filter_var($_POST['username'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$email=filter_var($_POST['email'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$createpassword=filter_var($_POST['createpassword'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$confirmpassword=filter_var($_POST['confirmpassword'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$is_admin= filter_var($_POST['userrole'], FILTER_SANITIZE_NUMBER_INT );


// validate input values

if(!$firstname){
    $_SESSION['add-user'] = "please enter your first name";
}

elseif(!$lastname){
    $_SESSION['add-user'] = "please enter your last name";
}
elseif(!$username){
    $_SESSION['add-user'] = "please enter your user name";
}
elseif(!$email){
    $_SESSION['add-user'] = "please enter your email";

} //elseif(!$is_admin){
    //$_SESSION['add-user'] = "please select user role";}
elseif(strlen($createpassword) < 8 || strlen($confirmpassword) < 8){
    $_SESSION['add-user'] = "password should be more than 8 characters";
}

else{

//if passwords dont match

if($createpassword !== $confirmpassword){

    $_SESSION['add-user'] = "passwords dont match";
}

else{
// hash password

$hashed_password = password_hash($createpassword, PASSWORD_DEFAULT);

//check if username or email already exist in the database

$user_check_query = "SELECT * FROM users WHERE username = '$username' OR email = '$email'";

$user_check_result = mysqli_query($connection, $user_check_query);

if(mysqli_num_rows($user_check_result) > 0){
$_SESSION['add-user'] = 'username or email already exist';

}

else{

//work on avatar


}



}


}


//redirect back to add user page if theres any problem

if(isset($_SESSION['add-user'])){
//pass form data back to signup page
header('location:' . ROOT_URL . '/admin/add-user.php');
die();


}

else{

//insert new user to the users table

$insert_user_query = "INSERT INTO users SET firstname ='$firstname', lastname='$lastname', username='$username', email='$email', password='$hashed_password', is_admin=$is_admin, avatar = null";

$insert_user_results = mysqli_query($connection, $insert_user_query);


if(!mysqli_errno($connection)){

    //redirect to the login page
    $_SESSION['add-user-success']= "new user $firstname $lastname added successfully";
    header('location: ' . ROOT_URL . 'admin/manage-users.php');
    die();
}


}


}


else{

// if button wasnt clicked, back to add-user page

header('location: ' . ROOT_URL . 'admin/add-user.php');
die();


}