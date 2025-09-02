<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "db_jobnest";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $jobId = $_POST['jobId'];
    $jobTitle = $_POST['jobTitle'];
    $companyName = $_POST['companyName'];
    $email = $_POST['email'];

    $updateSql = "UPDATE post_job SET jobTitle = ?, companyname = ?, email = ? WHERE Id = ?";
    $stmt = $conn->prepare($updateSql);
    $stmt->bind_param("sssi", $jobTitle, $companyName, $email, $jobId);

    if ($stmt->execute()) {
        echo "Job updated successfully";
    } else {
        echo "Error updating job: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>
