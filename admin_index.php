<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="./css/admmin_index.css">
    <!-- javscript code for delete values in database  -->
    <script>
        function deletecompany(comId) {
            if (confirm('Are you sure you want to delete this company?')) {
                document.getElementById('delete-id').value = comId;
                document.getElementById('delete-form').submit();
            }
        }
    </script>

    <script>
        function deletecandidate(cadId) {
            if (confirm('Are you sure you want to delete this candidate?')) {
                document.getElementById('delete-id1').value = cadId;
                document.getElementById('delete-form1').submit();
            }
        }
    </script>

    <script>
        function deletejob(jobId) {
            if (confirm('Are you sure you want to delete this candidate?')) {
                document.getElementById('delete-id2').value = jobId;
                document.getElementById('delete-form2').submit();
            }
        }
    </script>
</head>

<body>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
    integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
    crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"
    integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy"
    crossorigin="anonymous"></script>
    <div class="main">
        <div class="wrapper">


    <!-- main code  -->
     <nav class="navbar navbar-expand-lg +" style="height: 50px;">
      <div class="container-fluid">
        <div class="collapse navbar-collapse" id="navbarSupportedContent"> 
        </div>
       
       <!-- website logo code  -->
       <div style="position: relative; display: inline-block;">
    <img src="./images/jobnest.png" style="height: 140px;width:130px;margin-top:50px;">
    <div style="position: absolute; top: 72%; left: 45%; transform: translate(-50%, -50%); color: white; font-size: 20px; font-weight: bold;">
        JobNest
    </div>
</div>

    </nav>

    <!-- sidebar code  -->
            <div class="sidebar">
                <h2 style="color:orange;margin-left: 60px;margin-top: 15px;font-family: bold;">JobNest</h2>
                <ul style="font-family:bold">
                 <li><a href="#" id="showCandidateTableButton">Candidates </a></li>&nbsp;
                    <li><a href="#" id="showCompanyTableButton">Company</a></li>&nbsp;
                    <li><a href="#" id="showJobTableButton">Jobs</a></li>
                </ul>
                <center><button id="logoutButton">Logout</button></center>
            </div>
            <div class="clr"></div>
        </div>
        <div class="clr"></div>

<!-- Admin dashboard code for main body -->

        <div class="wrapper">
            <div class="content">
                <h2 style="margin-left:15px;color: whitesmoke;font-family: bold;">Admin Dashboard</h2>
                <!--Dynamic Cards code  -->
                <div class="container-card">
                    <div class="row" id="counterRow">
                        <div class="column">
                            <div class="card">
                                <p><i class="fa fa-user" style="margin-top:20px"></i></p>
                                <h3><span id="partnersCount">0</span>+</h3>
                                <p style="font-family: bold;">Partners</p>
                            </div>
                        </div>

                        <div class="column">
                            <div class="card">
                                <p><i class="fa fa-check"  style="margin-top:20px"></i></p>
                                <h3><span id="projectsCount">0</span>+</h3>
                                <p style="font-family: bold;">Projects</p>
                            </div>
                        </div>

                        <div class="column">
                            <div class="card">
                                <p><i class="fa fa-smile-o"  style="margin-top:20px"></i></p>
                                <h3><span id="jobsCount">0</span>+</h3>
                                <p style="font-family: bold;">Jobs</p>
                            </div>
                        </div>

                        <div class="column">
                            <div class="card">
                                <p><i class="fa fa-coffee"  style="margin-top:20px"></i></p>
                                <h3><span id="meetingsCount">0</span>+</h3>
                                <p style="font-family: bold;">Meetings</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="clr"></div>
        </div>
        <div class="clr"></div>

        <!-- dynamic code for database candidate table  -->
        <div class="wrapper">
            <div class="leftbody" id="candidateTableContainer" class="hidden">

                <table>
                    <h2>Candidate Details</h2>
                    <tr>

                        <th>Candidate ID</th>
                        <th>Candidate Name</th>
                        <th>Contact</th>
                        <th>Email</th>
                        <th>Actions</th>
                    </tr>
                    <?php
                    $servername = "localhost";
                    $username = "root";
                    $password = "";
                    $dbname = "db_jobnest";

                    $conn = new mysqli($servername, $username, $password, $dbname);
                    if ($conn->connect_error) {
                        die("Connection failed: " . $conn->connect_error);
                    }

                    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete-id1'])) {
                        $deleteId = $_POST['delete-id1'];
                        $deleteSql = "DELETE FROM candidate_profile WHERE Id = ?";
                        $stmt = $conn->prepare($deleteSql);
                        $stmt->bind_param("i", $deleteId);
                        $stmt->execute();
                        $stmt->close();
                    }

                    $sql = "SELECT Id, candidatename, Contact, email,photo FROM candidate_profile";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $row["Id"] . "</td>";
                            echo "<td>" . $row["candidatename"] . "</td>";
                            echo "<td>" . $row["Contact"] . "</td>";
                            echo "<td>" . $row["email"] . "</td>";
                            echo "<td class='actions'>";
                            echo "<button class='view-btn' onclick='viewCan(" . $row["Id"] . ", \"" . addslashes($row["photo"]) . "\", \"" . addslashes($row["candidatename"]) . "\", \"" . addslashes($row["Contact"]) . "\", \"" . addslashes($row["email"]) . "\")'>View</button>";
                            echo "<button class='delete-btn' onclick='deletecandidate(" . $row["Id"] . ")'>Delete</button>";
                            echo "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5'>0 results</td></tr>";
                    }

                    $conn->close();
                    ?>
                </table>
                <form id="delete-form1" method="post">
                    <input type="hidden" name="delete-id1" id="delete-id1">
                </form>
            </div>
        </div>
<!-- view candidate -->

<div class="modal fade" id="viewModal" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content custom-modal-content">
            <div class="modal-header custom-modal-header">
                <h5 class="modal-title" id="viewModalLabel">View Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="viewForm">
                    
                   <div class="mb-3">
            <center>
                <img src="" alt="Job Image" id="viewCanImage" style="width: 100px; height: 150px;">
            </center>
        </div>
                    <div class="mb-3">
                        <label for="viewCanId" class="form-label">ID</label>
                        <input type="text" class="form-control" id="viewCanId" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="viewCanName" class="form-label">Candidate Name</label>
                        <input type="text" class="form-control" id="viewCanName"readonly>
                    </div>
                    <div class="mb-3">
                        <label for="viewCanContact" class="form-label">Contact</label>
                        <input type="text" class="form-control" id="viewCanContact" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="viewCanEmail" class="form-label">Email</label>
                        <input type="email" class="form-control" id="viewCanEmail" readonly>
                    </div>
                </form>
            </div>
            <div class="modal-footer custom-modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
    </div>
</div>

<script>
    
    function viewCan(Id, photo,candidatename, Contact, email) {

    document.getElementById('viewCanId').value = Id;
      document.getElementById('viewCanImage').src = photo;
    document.getElementById('viewCanName').value = candidatename;
    document.getElementById('viewCanContact').value = Contact;
    document.getElementById('viewCanEmail').value = email;

    var viewModal = new bootstrap.Modal(document.getElementById('viewModal'));
    viewModal.show();
}

</script>


            <div class="clr"></div>

        </div>
        <div class="clr"></div>

        <!-- dynamic code for database company table  -->
        <div class="wrapper">
            <div class="leftbody" id="companyTableContainer" class="hidden">

                <table>
                    <h2>Company Details</h2>
                    <tr>
                        <th>Company ID</th>
                        <th>Company Name</th>
                        <th>Industry</th>
                        <th>Contact</th>
                        <th>Email</th>
                        <th>Actions</th>
                    </tr>
                    <?php
                    $servername = "localhost";
                    $username = "root";
                    $password = "";
                    $dbname = "db_jobnest";

                    $conn = new mysqli($servername, $username, $password, $dbname);
                    if ($conn->connect_error) {
                        die("Connection failed: " . $conn->connect_error);
                    }

                    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete-id'])) {
                        $deleteId = $_POST['delete-id'];
                        $deleteSql = "DELETE FROM company_profile WHERE Id = ?";
                        $stmt = $conn->prepare($deleteSql);
                        $stmt->bind_param("i", $deleteId);
                        $stmt->execute();
                        $stmt->close();
                    }


                    $sql = "SELECT Id, companyName,industry, contact, companyEmail,logoPath FROM company_profile";

                    $result = $conn->query($sql);
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $row["Id"] . "</td>";
                            echo "<td>" . $row["companyName"] . "</td>";
                            echo "<td>" . $row["industry"] . "</td>";
                            echo "<td>" . $row["contact"] . "</td>";
                            echo "<td>" . $row["companyEmail"] . "</td>";
                            echo "<td class='actions'>";
                            echo "<button class='view-btn' onclick='viewCom(" . $row["Id"] . ", \"" . addslashes($row["logoPath"]) . "\", \"" . addslashes($row["companyName"]) . "\", \"" . addslashes($row["industry"]) . "\", \"" . addslashes($row["contact"]) . "\", \"" . addslashes($row["companyEmail"]) . "\")'>View</button>";
                            echo "<button class='delete-btn' onclick='deletecompany(" . $row["Id"] . ")'>Delete</button>";
                            echo "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5'>0 results</td></tr>";
                    }

                    $conn->close();
                    ?>
                </table>
                <form id="delete-form" method="post">
                    <input type="hidden" name="delete-id" id="delete-id">
                </form>

<!-- ****** -->
                <div class="modal fade" id="viewModal1" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="viewModalLabel">View Details</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form id="viewForm">
                                    
                                   <div class="mb-3">
                            <center>
                                <img src="" alt="Job Image" id="viewLogo" style="width: 100px; height: 150px;">
                            </center>
                        </div>
                                    <div class="mb-3">
                                        <label for="viewId" class="form-label">ID</label>
                                        <input type="text" class="form-control" id="viewId" readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label for="viewName" class="form-label">Company Name</label>
                                        <input type="text" class="form-control" id="viewName"readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label for="viewIndustry" class="form-label">Industry</label>
                                        <input type="text" class="form-control" id="viewIndustry" readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label for="viewContact" class="form-label">Contact</label>
                                        <input type="text" class="form-control" id="viewContact" readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label for="viewEmail" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="viewComEmail" readonly>
                                    </div>
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>
                <!-- *** -->


<script>
    
    function viewCom(Id, logoPath,companyName, industry, contact,companyEmail) {

    document.getElementById('viewId').value = Id;
      document.getElementById('viewLogo').src = logoPath;
    document.getElementById('viewName').value = companyName;
    document.getElementById('viewIndustry').value = industry;
    document.getElementById('viewContact').value = contact;
    document.getElementById('viewComEmail').value = companyEmail;

    var viewModal = new bootstrap.Modal(document.getElementById('viewModal1'));
    viewModal.show();
}

</script>


            </div>

            <div class="clr"></div>

        </div>
        <div class="clr"></div>
    </div>

         <!-- dynamic code for database jobs table  -->
    <div class="wrapper">
            <div class="leftbody" id="jobTableContainer" class="hidden">

                <table>
                        <h2>Jobs</h2>
                        <tr>
                            <th>Job Id</th>
                            <th>Job Title</th>
                            <th>Company Name</th>
                            <th>Email</th>
                            <th>Actions</th>
                        </tr>
                        <?php
                        $servername = "localhost";
                        $username = "root";
                        $password = "";
                        $dbname = "db_jobnest";

                        $conn = new mysqli($servername, $username, $password, $dbname);
                        if ($conn->connect_error) {
                            die("Connection failed: " . $conn->connect_error);
                        }

                        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete-id2'])) {
                            $deleteId = $_POST['delete-id2'];
                            $deleteSql = "DELETE FROM post_job WHERE Id = ?";
                            $stmt = $conn->prepare($deleteSql);
                            $stmt->bind_param("i", $deleteId);
                            $stmt->execute();
                            $stmt->close();
                        }

                        $sql = "SELECT Id, jobTitle, companyname, email,logoContent FROM post_job";
                        $result = $conn->query($sql);

                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . $row["Id"] . "</td>";
                                echo "<td>" . $row["jobTitle"] . "</td>";
                                echo "<td>" . $row["companyname"] . "</td>";
                                echo "<td>" . $row["email"] . "</td>";
                                echo "<td class='actions'>";
                                echo "<button class='view-btn' onclick='viewJob(" . $row["Id"] . ", \"" . addslashes($row["logoContent"]) . "\", \"" . addslashes($row["jobTitle"]) . "\", \"" . addslashes($row["companyname"]) . "\", \"" . addslashes($row["email"]) . "\")'>View</button>";
                                echo "<button class='delete-btn' onclick='deletejob(" . $row["Id"] . ")'>Delete</button>";
                                echo "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5'>0 results</td></tr>";
                        }

                        $conn->close();
                        ?>
                </table>
     <!-- delete button code  -->
                <form id="delete-form2" method="post">
                    <input type="hidden" name="delete-id2" id="delete-id2">
                </form>
        </div>
    </div>

<!-- code for view jobs  -->
            <div class="modal fade" id="viewModal2" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="viewModalLabel">View Details</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                                <form id="viewForm">
                                    
                                    <div class="mb-3">
                                        <center>
                                            <img src="" alt="Job Image" id="viewImage" style="width: 100px; height: 150px;">
                                        </center>
                                    </div>
                                    <div class="mb-3">
                                        <label for="viewJobId" class="form-label">Job ID</label>
                                        <input type="text" class="form-control" id="viewJobId" readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label for="viewJobTitle" class="form-label">Job Title</label>
                                        <input type="text" class="form-control" id="viewJobTitle" >
                                    </div>
                                    <div class="mb-3">
                                        <label for="viewCompanyName" class="form-label">Company Name</label>
                                        <input type="text" class="form-control" id="viewCompanyName" >
                                    </div>
                                    <div class="mb-3">
                                        <label for="viewEmail" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="viewEmail" >
                                    </div>
                                </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
    
                        </div>
                    </div>
                </div>
            </div>



<!-- javscript code for view job profiles -->
<script>
    
    function viewJob(jobId, logoContent,jobTitle, companyName, email) {

    document.getElementById('viewJobId').value = jobId;
      document.getElementById('viewImage').src = logoContent;
    document.getElementById('viewJobTitle').value = jobTitle;
    document.getElementById('viewCompanyName').value = companyName;
    document.getElementById('viewEmail').value = email;

    var viewModal = new bootstrap.Modal(document.getElementById('viewModal2'));
    viewModal.show();
}
</script>

            <div class="clr"></div>

        </div>
        <div class="clr"></div>
    </div>



    <!-- <-------javascript Code for counter ------->
    <script>
        // Define initial counter values
        let partnersCounter = 11;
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

    <!-- javascript code for data fetch through database on admin dashboard -->

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var companyTableContainer = document.getElementById('companyTableContainer');
            var candidateTableContainer = document.getElementById('candidateTableContainer');
            var jobTableContainer = document.getElementById('jobTableContainer');

            // Ensure both tables are hidden on page load
            companyTableContainer.classList.add('hidden');
            candidateTableContainer.classList.add('hidden');
            jobTableContainer.classList.add('hidden');

            document.getElementById('showCompanyTableButton').addEventListener('click', function () {
                companyTableContainer.classList.remove('hidden');
                candidateTableContainer.classList.add('hidden');
                jobTableContainer.classList.add('hidden');
            });

            document.getElementById('showCandidateTableButton').addEventListener('click', function () {
                candidateTableContainer.classList.remove('hidden');
                companyTableContainer.classList.add('hidden');
                jobTableContainer.classList.add('hidden');
            });

            document.getElementById('showJobTableButton').addEventListener('click', function () {
                candidateTableContainer.classList.add('hidden');
                companyTableContainer.classList.add('hidden');
                jobTableContainer.classList.remove('hidden');
            });
        });

    </script>
    <!-- logout code  -->
    <script>
        document.getElementById('logoutButton').addEventListener('click', function () {
            // Clear user session data from local storage or session storage
            localStorage.removeItem('userSession');
            sessionStorage.removeItem('userSession');

            // Redirect to login page
            window.location.href = 'index.html';
        });
    </script>
</body>

</html>