<?php
include 'partials/header.php';

if(isset($_GET['id'])){
    $id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);

    if(!$id) {
        // redirect if ID is missing or invalid
        header('location: ' . ROOT_URL . 'blog.php');
        die();
    }

    $query = "SELECT * FROM posts WHERE id=$id";
    $result = mysqli_query($connection, $query);
    $post = mysqli_fetch_assoc($result);

    if(!$post) {
        header('location: ' . ROOT_URL . 'blog.php');
        die();
    }
} else {
    header('location: ' . ROOT_URL . 'blog.php');
    die();
}




?>


<section class="singlepost">

<div class="container singlepost_container">


<h2><?=$post['title'] ?></h2>

<div class="post_author">

<?php //fetch author from users table using author_id 
$author_id = $post['author_id'];  
$author_query = "SELECT * FROM users WHERE id=$author_id";
$author_result = mysqli_query($connection, $author_query);
$author = mysqli_fetch_assoc($author_result);


?> 

<div class="post_author_avatar">
<img src="./images/<?= $author['avatar'] ?>" class="avatarImg" alt="">

</div>
<div class="post_author_info">

<h5>by: <?= "{$author['firstname']} {$author['lastname']}" ?> </h5>
<small>
            
<?= date("M d, Y - H:i", strtotime($post['date_time'])) ?>
</small>


</div>

</div>

<div class="singlepost_thumbnail">

<img src="./images/<?= $post['thumbnail'] ?>" >


</div>

<p>

<?= $post['body'] ?>


</p>


</div>




</section>



<!--======================END OF SINGLEPOST=======================-->








    


<?php
include 'partials/footer.php';
?>