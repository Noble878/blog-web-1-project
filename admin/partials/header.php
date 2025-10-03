<?php

require '../partials/header.php';

// cheeck login status
if(!isset($_SESSION['user-id'])){

header('location: ' . ROOT_URL . 'signin.php');
die();


}






