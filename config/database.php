<?php
    $conn = mysqli_connect("localhost", "root", "", "kasir");

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
?>