<?php
$host="localhost";
$username= "root";
$password= "";
$dbname= "db_jobnest";
$conn = new mysqli($host,$username,$password,$dbname);
if ($conn->connect_error) {
    die("Connection Failed ". $conn->connect_error);
}
?>