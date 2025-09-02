<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="css/browsejob.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

  <title>Browse jobs</title>
</head>

<body>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
    integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
    crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"
    integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy"
    crossorigin="anonymous"></script>
  <div class="main">
    <!-- main tag -->
    <!-- menu  -->

    <nav class="navbar navbar-expand-lg " style="height: 50px;">
      <div class="container-fluid">
        <a class="navbar-brand" href="main.php"><img src="./images/jobnest.png"
            style="height: 100px;width:100px;"></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
          aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="index.html">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="browsejob.html">Browse Job</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" href="">Build Resume</a>
            </li>
          </ul>

           <button type="button" class="btn btn-primary" style="margin-right:20px;">
                Notifications <span class="badge text-bg-secondary">4</span>
              </button>
          <div class="Logo">
            <img src="./images/login.png" style="height: 45px;width: 45px;margin-right: -20px;">
          </div>
        </div>
      </div>
    </nav>

    <!-- header image and text code  -->
    <div class="hero">
      <div class="hero-text">
        <h1>Welcome to JobNest</h1>
        <p><b>Search your dream job today</b></p>
      </div>
    </div>
    <div class="clr"></div>

    <div class="clr"></div>

    <!-- cards code for jobs -->
    <div class="card-container">
      <?php
      $host = "localhost";
      $username = "root";
      $password = "";
      $dbname = "db_jobnest";
      $conn = new mysqli($host, $username, $password, $dbname);
      if ($conn->connect_error) {
        die("Connection Failed " . $conn->connect_error);
      }
      $sql = "SELECT * FROM post_job";
      $query_run = mysqli_query($conn, $sql);
      $check = mysqli_num_rows($query_run) > 0;
      if ($check) {
        while ($row = mysqli_fetch_array($query_run)) {
          ?>
          <div class="card">
            <div class="card-content">
              
              <!-- Display the image using the get_image.php script -->
              <!-- <img src="get_image.php?id=<?php echo $row['Id']; ?>" alt="Job Image" class="card-img"> -->
             <img src="<?php echo $row['logoContent']; ?>" alt="Job Image" class="card-img" style="width: 200px;"> 
              <h2><?php echo $row['jobTitle']; ?></h2>
              <h5><?php echo $row['companyName']; ?></h5>
              <p><?php echo $row['jobDescription']; ?></p>
              <p style="display:none;"><?php echo $row['email']; ?></p>
              <a href="applyform.php?email=<?php echo urlencode($row['email']); ?>" class="apply-btn">Apply</a>
            </div>
          </div>
          <?php
        }
      }
      ?>
    </div>

    <!-- Footer code  -->

    <footer>
      <div class="social-icons">
        <a href="https://www.facebook.com/" class="animated-icon"><i class="fab fa-facebook-f"></i></a>
        <a href="#" class="animated-icon"><i class="fab fa-twitter"></i></a>
        <a href="#" class="animated-icon"><i class="fab fa-linkedin-in"></i></a>
        <a href="https://www.instagram.com/" class="animated-icon"><i class="fab fa-instagram"></i></a>
      </div>
      <p>&copy; 2024 Jobnest Website. All rights reserved.</p>
          <p style="font-size:15px;color:whitesmoke;">Developed By Rahul Ekadi & Dnyanda Nagare</p>
    </footer>

  </div>
</body>
</html>
