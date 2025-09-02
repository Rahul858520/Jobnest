<?php
$host="localhost";
$username= "root";
$password= "";
$dbname= "db_jobnest";
$conn = new mysqli($host,$username,$password,$dbname);
if ($conn->connect_error) {
    die("Connection Failed ". $conn->connect_error);
}
if ($_SERVER["REQUEST_METHOD"] == "POST") 
{
    $candidatename=$_POST['candidatename'];
    $Contact=$_POST['Contact'];
    $email=$_POST['email'];
    $Qualification=$_POST['Qualification'];
    $username=$_POST['username'];
    $password=$_POST['password'];
    // $photo=$_POST['photo'];

    $targetDir = "candidate/";
    $targetFile = $targetDir . basename($_FILES["photo"]["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    // Check if image file is a actual image or fake image
    $check = getimagesize($_FILES["photo"]["tmp_name"]);
    if ($check === false) {
        echo "File is not an image.";
        $uploadOk = 0;
    }

    // Check file size
    if ($_FILES["photo"]["size"] > 5000000000000) { // 500KB limit
        echo "<script>alert('Sorry, your file is too large.')</script>";
        $uploadOk = 0;
    }

    // Allow certain file formats
    if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
        echo "<script>alert('Sorry, only JPG, JPEG, PNG & GIF files are allowed.')</script>";        
        $uploadOk = 0;
    }
    if ($uploadOk == 0) {
        echo "<script>alert('Sorry, your file was not uploaded.')</script>";
    } else {
        // if everything is ok, try to upload file
        if (move_uploaded_file($_FILES["photo"]["tmp_name"], $targetFile)) {
            $logoContent = $targetFile;


    $insertQuery = "INSERT INTO candidate_profile (
        candidatename, 
        Contact, 
        email, 
        Qualification, 
        username,
        password,
        photo
    ) VALUES (
        '$candidatename',
        '$Contact',
        '$email',
        '$Qualification',
        '$username',
        '$password',
        '$logoContent'
    )";
    
    if ($conn->query($insertQuery) === TRUE) 
    {
        echo "<script> alert('Data Inserted Successfully');window.location.href='index.html';</script>";
    } 
    else 
    {
    echo "Error: " . $conn->error;
    }
}
}
}

$conn->close();
?>
