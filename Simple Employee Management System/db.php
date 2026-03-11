<?php
    $server = "localhost";
    $user = "root";
    $password = "shawnmarlogaldo@1122";
    $database = "employeedb";

    $conn = mysqli_connect($server, $user, $password, $database);

    if(!$conn){
        die("Server Error");
    }
?>