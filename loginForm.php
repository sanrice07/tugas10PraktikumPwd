<?php
session_start();
require 'database.php';

$username = $_POST['username'];
$password = md5($_POST['password']);

$query = mysqli_query($conn,
    "SELECT * FROM users
     WHERE username='$username' AND password='$password'"
);

if (mysqli_num_rows($query) > 0) {
    $_SESSION['username'] = $username;
    header("Location: dashboard.php");
} else {
    echo "<script>
        alert('Username atau password salah');
        window.location='login.php';
    </script>";
}
