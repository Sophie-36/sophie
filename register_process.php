<?php
include 'includes/connection.php';

// Get form data
$fullname = $_POST['fullname'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];

// Check if passwords match
if ($password != $confirm_password) {
    die("Passwords do not match!");
}

// Check if email already exists
$check = "SELECT * FROM users WHERE email='$email'";
$result = mysqli_query($conn, $check);

if (mysqli_num_rows($result) > 0) {
    die("This email is already registered.");
}

// Encrypt password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Insert user into database
$sql = "INSERT INTO users (fullname, email, phone, password)
VALUES ('$fullname', '$email', '$phone', '$hashed_password')";

if (mysqli_query($conn, $sql)) {

    echo "<script>
            alert('Registration Successful!');
            window.location='login.php';
          </script>";

} else {

    echo "Error: " . mysqli_error($conn);

}
?>