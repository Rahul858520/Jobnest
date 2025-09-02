<?php
$host = "localhost";
$username = "root";
$password = "";
$dbname = "db_jobnest";
$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection Failed " . $conn->connect_error);
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $jobTitle = $_POST['jobTitle'];
    $companyName = $_POST['companyName'];
    $jobDescription = $_POST['jobDescription'];
    $jobRequirements = $_POST['jobRequirements'];
    $email = $_POST['email'];

    // File upload handling
    $targetDir = "upload_photo/";
    $targetFile = $targetDir . basename($_FILES["companyLogo"]["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    // Check if image file is a actual image or fake image
    $check = getimagesize($_FILES["companyLogo"]["tmp_name"]);
    if ($check === false) {
        echo "File is not an image.";
        $uploadOk = 0;
    }

    // Check file size
    if ($_FILES["companyLogo"]["size"] > 500000) { // 500KB limit
        echo "Sorry, your file is too large.";
        $uploadOk = 0;
    }

    // Allow certain file formats
    if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
        echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        $uploadOk = 0;
    }
    if ($uploadOk == 0) {
        echo "Sorry, your file was not uploaded.";
    } else {
        // if everything is ok, try to upload file
        if (move_uploaded_file($_FILES["companyLogo"]["tmp_name"], $targetFile)) {
            $logoContent = $targetFile;


            $insertQuery = "INSERT INTO post_job (
        jobTitle, 
        companyName, 
        jobDescription, 
        jobRequirements, 
        email,
        logoContent
    ) VALUES (
        '$jobTitle',
        '$companyName',
        '$jobDescription',
        '$jobRequirements',
        '$email',
        '$logoContent'
    )";

            if ($conn->query($insertQuery) === TRUE) {
                echo "<script> alert('Job Posted Successfully');window.location.href='mainpost.html';</script>";
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
        } else {
            echo "Sorry, there was an error uploading your file.";
        }
    }
}

$conn->close();
?>