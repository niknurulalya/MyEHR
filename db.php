<?php
$servername = "localhost";
$username = "root";
$password = ""; 
$dbname = "ehr"; 


$conn = new mysqli($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>