<?php
require 'database.php';

$username = $_POST['username'];
$password = md5($_POST['password']);

mysqli_query($conn,
    "INSERT INTO users (username, password)
     VALUES ('$username', '$password')"
);

header("Location: login.php");
