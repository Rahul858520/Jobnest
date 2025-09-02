<?php session_start();?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

  <title>Job Seeker</title>
  <link rel="stylesheet" href="./css/main.css">

</head>

<body>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
    integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
    crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"
    integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy"
    crossorigin="anonymous"></script>
  <div class="main">
    <!-- navigation bar -->
    <nav class="navbar navbar-expand-lg +" style="height: 50px;">
      <div class="container-fluid">
        <a class="navbar-brand" href="index.html"><img src="./images/jobnest.png"
            style="height: 100px;width:100px;"></a>
    
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="index.html">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="browsejob.php">Browse Job</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" href="#ab">About Us</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" href="https://resume-builder-sm.netlify.app/">Build Resume</a>
            </li>

          </ul>

        </div>

        
              <button type="button" class="btn btn-primary" style="margin-right:20px;">
                Notifications <span class="badge text-bg-secondary">4</span>
              </button>
        <div class="Logo">
        <img src="./images/login.png" style="height: 45px;width: 45px;margin-right:-20px;">
        </div>
        
      </div>
    </nav>
<!-- backgrounf video code  -->
    <div>
      <video width="400" autoplay loop muted>
        <source src="./images/vid4.mp4" type="video/mp4">

      </video>
      <div class="overlay">
        <h1>Welcome to JobNest</h1>
        <p><b>Discover your dream job today!</b></p>
        <a href="browsejob.php"><button style="background:linear-gradient(red,orange);">browsejob</button></a>
      </div>
    </div>

    <!-- cards container -->
    <div class="container-card">
      <div class="row" id="counterRow">
        <div class="column">
          <div class="card">
            <p><i class="fa fa-user"></i></p>
            <h3><span id="partnersCount">0</span>+</h3>
            <p>Partners</p>
          </div>
        </div>

        <div class="column">
          <div class="card">
            <p><i class="fa fa-check"></i></p>
            <h3><span id="projectsCount">0</span>+</h3>
            <p>Projects</p>
          </div>
        </div>

        <div class="column">
          <div class="card">
            <p><i class="fa fa-smile-o"></i></p>
            <h3><span id="jobsCount">0</span>+</h3>
            <p>Jobs</p>
          </div>
        </div>

        <div class="column">
          <div class="card">
            <p><i class="fa fa-coffee"></i></p>
            <h3><span id="meetingsCount">0</span>+</h3>
            <p>Meetings</p>
          </div>
        </div>
      </div>
    </div>

    <!-- marquee tag code for company -->
    <div class="marquee" id="mr">
      <div class="logos">

        <div class="logo1"><img src="./images/com1.jpg" alt="Logo 1"></div>
        <div class="logo1"><img src="./images/com2.jpg" alt="Logo 2"></div>
        <div class="logo1"><img src="./images/com3.jpg" alt="Logo 3"></div>
        <div class="logo1"><img src="./images/com4.jpg" alt="Logo 4"></div>
        <div class="logo1"><img src="./images/com5.jpg" alt="Logo 5"></div>
        <div class="logo1"><img src="./images/com6.jpg" alt="Logo 6"></div>
        <div class="logo1"><img src="./images/com7.jpg" alt="Logo 7"></div>
        <div class="logo1"><img src="./images/com8.jpg" alt="Logo 8"></div>
        <div class="logo1"><img src="./images/delloite.jpg" alt="Logo 9"></div>
        <div class="logo1"><img src="./images/infosys.png" alt="Logo 10"></div>
        <div class="logo1"><img src="./images/tcs.png" alt="Logo 11"></div>
      </div>
    </div>
    <div class="clr"></div>

    <!-- about us code -->
    <div class="abt" id="ab">

    </div>
    <div class="container text-center" style="margin-top: 70px;margin-bottom: 70px;color:grey;">
      <div class="row align-items-start">
        <div class="col">
          <h5 style="color: red;"><b>About Jobnest</h5><br></b>
          <p style="color: black;">where the perfect job is just a click away. We're passionate about
            connecting talented individuals with rewarding career opportunities, while simplifying the hiring process
            for
            employers.</p>
        </div>
        <div class="col">
          <h5 style="color: red;"><b>Our Mission</b></h5><br>
          <p style="color: black;">At <strong style="color: red;">Jobnest</strong>, we're committed to revolutionizing
            the job-seeking experience. Our mission is to
            empower individuals to find fulfilling careers that align with their skills, passions, and aspirations. We
            strive to make the hiring process efficient, transparent, and tailored to the unique needs of both
            candidates
            and employers.</p>
        </div>
        <div class="col">
          <h5 style="color: red;"><b>Our Commitment</h5><br></b>
          <p style="color: black;">At <strong style="color: red;">Jobnest</strong>, we're committed to promoting
            diversity, equity, and inclusion in the workplace. We believe that every individual deserves a fair
            opportunity to showcase their talents and contribute to the success of their chosen field. We partner with
            companies that share our values and are dedicated to creating inclusive work environments.</p>
        </div>
         <p style="color:black;margin-top: 40px;"><b> Thank you for choosing <strong>Jobnest</strong> for your job search
            or hiring needs. Together, let's shape the future of work.</b> </p>
      </div>
      </div>
    </div>
    <!-- footer     -->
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


<!-- javascript codes  -->
  <script>
    // Define initial counter values
    let partnersCounter = 5;
    let projectsCounter = 55;
    let jobsCounter = 100;
    let meetingsCounter = 100;

    // Function to update counter values
    function updateCounters() {
      if (partnersCounter <= 20) { // Example stopping condition for partnersCounter
        document.getElementById('partnersCount').textContent = partnersCounter++;
      }
      if (projectsCounter <= 70) { // Example stopping condition for projectsCounter
        document.getElementById('projectsCount').textContent = projectsCounter++;
      }
      if (jobsCounter <= 150) { // Example stopping condition for jobsCounter
        document.getElementById('jobsCount').textContent = jobsCounter++;
      }
      if (meetingsCounter <= 150) { // Example stopping condition for meetingsCounter
        document.getElementById('meetingsCount').textContent = meetingsCounter++;
      }

      // Check if all counters have reached their stopping conditions
      if (partnersCounter > 20 && projectsCounter > 70 && jobsCounter > 100 && meetingsCounter > 100) {
        clearInterval(intervalId); // Stop the setInterval loop
      }
    }

    // Update counters every second (for demonstration)
    let intervalId = setInterval(updateCounters, 300);
  </script>

</body>

</html>