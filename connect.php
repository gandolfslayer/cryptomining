<?php
$conn = new mysqli($host, $dbUsername, $dbPassword, $dbname);
$conn->set_charset("utf8mb4");
if ($conn->connect_error){
    echo "Server Currently Offline";
    //die("Connection Failed" .  $conn->connect_error);
    //header('Location: page_not_found.html');
    exit;
}
?>