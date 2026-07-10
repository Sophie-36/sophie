<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

include 'includes/header.php';
?>

<div class="container py-5">

    <h2>My Profile</h2>

    <hr>

    <h4>Welcome,
        <?php echo $_SESSION['fullname']; ?>
    </h4>

    <p>You are successfully logged in.</p>

</div>

<?php include 'includes/footer.php'; ?>