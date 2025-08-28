<?php
$servername = "localhost";
$username = "root"; // your DB username
$password = "";     // your DB password
$dbname = "crud_app";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die(json_encode(["status"=>"error","message"=>"Database Connection Failed: ".$conn->connect_error]));
}
// echo "Database Connected Successfully!";
?>
