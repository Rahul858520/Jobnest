<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "db_jobnest";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
else
{
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Define variables and initialize with empty values
        $companyName = $industry = $companyDescription = $companyWebsite = $contact = $companyEmail = $username = $password = $logoPath = "";
    
        // Process form data when form is submitted
        $companyName = $_POST['companyName'];
        $industry = $_POST['industry'];
        $companyDescription = $_POST['companyDescription'];
        $companyWebsite = $_POST['companyWebsite'];
        $contact = $_POST['contact'];
        $companyEmail = $_POST['companyEmail'];
        $username = $_POST['username'];
        $password = $_POST['password'];
    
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
    
        // Check if $uploadOk is set to 0 by an error
        if ($uploadOk == 0) {
            echo "Sorry, your file was not uploaded.";
        } else {
            // if everything is ok, try to upload file
            if (move_uploaded_file($_FILES["companyLogo"]["tmp_name"], $targetFile)) {
                $logoPath = $targetFile;
    
                // Insert data into database
                $sql = "INSERT INTO company_profile (companyName, industry, companyDescription, companyWebsite, contact, companyEmail, username, password, logoPath)
                VALUES ('$companyName', '$industry', '$companyDescription', '$companyWebsite', '$contact', '$companyEmail', '$username', '$password', '$logoPath')";
    
                if ($conn->query($sql) === TRUE) {
                    echo "<script> alert('Data Inserted Successfully');window.location.href='index.html';</script>";
                } else {
                    echo "Error: " . $sql . "<br>" . $conn->error;
                }
            } else {
                echo "Sorry, there was an error uploading your file.";
            }
        }
    }
}


// Close connection
$conn->close();
?>
