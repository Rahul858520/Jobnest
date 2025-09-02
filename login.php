<?php
$servername = "localhost";
$uname = "root";
$pass = "";
$dbname = "db_jobnest";
$conn = new mysqli($servername, $uname, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed" . $conn->connect_error);
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];
    $select = $_POST["select"];
    $username = mysqli_real_escape_string($conn, $username);
    $password = mysqli_real_escape_string($conn, $password);
    if ($select == "company") {
        $sql = "select * from company_profile where username='$username' and password='$password'";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            echo "<script> alert('Welcome, $username');window.location.href='mainpost.html';</script>";
            $select = "";
        } else {
            echo "<script>alert('Invalid username or password');window.location.href='index.html';</script>";
        }
    } else if ($select == "candidate") {
        $sql = "select * from candidate_profile where username='$username' and password='$password'";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            echo "<script> alert('Welcome, $username');window.location.href='main.php';</script>";

        } else {
            echo "<script>alert('Invalid username or password');window.location.href='index.html';</script>";
        }
    }
    else if ($select == "admin") {
        $sql = "select * from Admin_Details where username='$username' and password='$password'";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            echo "<script> alert('Welcome, $username');window.location.href='admin_index.php';</script>";

        } else {
            echo "<script>alert('Invalid username or password');window.location.href='index.html';</script>";
        }
    }
}
$conn->close();
?>