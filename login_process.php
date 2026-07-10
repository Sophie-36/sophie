<?php
session_start();
include 'includes/connection.php';

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE email='$email'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 1) {

    $user = mysqli_fetch_assoc($result);

    if (password_verify($password, $user['password'])) {

      $_SESSION['user_id'] = $user['id'];
$_SESSION['fullname'] = $user['fullname'];
$_SESSION['success'] = "login";

header("Location: index.php");
exit();

    } else {

        echo "<script>
                alert('Incorrect Password!');
                window.location='login.php';
              </script>";

    }

} else {

    echo "<script>
            alert('Email not found!');
            window.location='login.php';
          </script>";

}
?>