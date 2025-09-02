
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

    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="./css/admmin_index.css">
    <style>
      table {
    border-collapse: collapse;
    width: 92%; /* Adjust this value as needed */
    margin: 0 auto;
   /* Centers the table */
}
       

        th,
        td {
            border: 1px solid black;
background-color:lightgrey;
 padding: 8px; text-align: center;


        }

        th {
            background: grey;
            text-align: center;
            color: white;
        }

        .actions {
            text-align: center;
        }

        .view-btn,
        .delete-btn {
            padding: 5px 10px;
            margin: 2px;
            cursor: pointer;
        }

        .view-btn {
            background-color: #4CAF50;
            color: white;
            border: none;
        }

        .delete-btn {
            background-color: #f44336;
            color: white;
            border: none;
        }
    </style>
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
    <div class="main">
        <div class="wrapper">
            <div class="sidebar">
                <div class="logo-container">
                    <img src="./images/jobnest.png" alt="Logo">
                </div>

                <ul>
                    <h2 style="color:white;text-align: center;">Dashboard</h2>

                    <li><a href="#" id="showCandidateTableButton">Candidates</a></li>
                    <li><a href="#" id="showCompanyTableButton">Company</a></li>
                    <li><a href="#" id="showJobTableButton">Jobs</a></li>

                </ul>
                <center><button id="logoutButton">Logout</button></center>
            </div>

            <div class="clr"></div>
        </div>
        <div class="clr"></div>


        <div class="wrapper">
            <div class="content">
                <h2 style="margin-left:15px">Admin Dashboard</h2>
                <!-- Content Goes Here -->
                <div class="container-card">
                    <div class="row" id="counterRow">
                        <div class="column">
                            <div class="card">
                                <p><i class="fa fa-user" style="margin-top:20px"></i></p>
                                <h3><span id="partnersCount">0</span>+</h3>
                                <p>Partners</p>
                            </div>
                        </div>

                        <div class="column">
                            <div class="card">
                                <p><i class="fa fa-check"  style="margin-top:20px"></i></p>
                                <h3><span id="projectsCount">0</span>+</h3>
                                <p>Projects</p>
                            </div>
                        </div>

                        <div class="column">
                            <div class="card">
                                <p><i class="fa fa-smile-o"  style="margin-top:20px"></i></p>
                                <h3><span id="jobsCount">0</span>+</h3>
                                <p>jobs</p>
                            </div>
                        </div>

                        <div class="column">
                            <div class="card">
                                <p><i class="fa fa-coffee"  style="margin-top:20px"></i></p>
                                <h3><span id="meetingsCount">0</span>+</h3>
                                <p>Meetings</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="clr"></div>
        </div>
        <div class="clr"></div>

        <!-- table  -->
        <div class="wrapper">
            <div class="leftbody" id="candidateTableContainer" class="hidden">

                <table>
                    <h2 style="margin-left:50px">Candidate Details</h2>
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

                    $sql = "SELECT Id, candidatename, Contact, email FROM candidate_profile";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $row["Id"] . "</td>";
                            echo "<td>" . $row["candidatename"] . "</td>";
                            echo "<td>" . $row["Contact"] . "</td>";
                            echo "<td>" . $row["email"] . "</td>";
                            echo "<td class='actions'>";
                            echo "<button class='view-btn' onclick='viewEmployee(" . $row["Id"] . ")'>View</button>";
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

            <div class="clr"></div>

        </div>
        <div class="clr"></div>

        <div class="wrapper">
            <div class="leftbody" id="companyTableContainer" class="hidden">

                <table>
                    <h2 style="margin-left:50px">Company Details</h2>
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


                    $sql = "SELECT Id, companyName,industry, contact, companyEmail FROM company_profile";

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
                            echo "<button class='view-btn' onclick='viewEmployee(" . $row["Id"] . ")'>View</button>";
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
            </div>

            <div class="clr"></div>

        </div>
        <div class="clr"></div>
    </div>

    <div class="wrapper">
            <div class="leftbody" id="jobTableContainer" class="hidden">

                <table>
        <h2 style="margin-left:40px">JOBS</h2>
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

        $sql = "SELECT Id, jobTitle, companyname, email FROM post_job";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row["Id"] . "</td>";
                echo "<td>" . $row["jobTitle"] . "</td>";
                echo "<td>" . $row["companyname"] . "</td>";
                echo "<td>" . $row["email"] . "</td>";
                echo "<td class='actions'>";
                 echo "<button class='view-btn' onclick='viewJob(" . $row["Id"] . ", \"" . addslashes($row["jobTitle"]) . "\", \"" . addslashes($row["companyname"]) . "\", \"" . addslashes($row["email"]) . "\")'>View</button>";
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
                <form id="delete-form2" method="post">
                    <input type="hidden" name="delete-id2" id="delete-id2">
                </form>
            </div>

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
        let intervalId = setInterval(updateCounters, 50);


    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
    var companyTableContainer = document.getElementById('companyTableContainer');
    var candidateTableContainer = document.getElementById('candidateTableContainer');
    var jobTableContainer = document.getElementById('jobTableContainer');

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

function viewJob(jobId, jobTitle, companyName, email) {
    document.getElementById('viewJobId').value = jobId;
    document.getElementById('viewJobTitle').value = jobTitle;
    document.getElementById('viewCompanyName').value = companyName;
    document.getElementById('viewEmail').value = email;

    var viewModal = new bootstrap.Modal(document.getElementById('viewModal'));
    viewModal.show();
}


    </script>
    <script>
        document.getElementById('logoutButton').addEventListener('click', function () {
            // Clear user session data from local storage or session storage
            localStorage.removeItem('userSession');
            sessionStorage.removeItem('userSession');

            // Redirect to login page
            window.location.href = 'index.html';
        });
    </script>

    <!-- Modal Structure for job -->
<div class="modal fade" id="viewModal" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewModalLabel">View Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="viewForm">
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
    <button type="button" class="btn btn-primary" id="updateButton">Update</button>
</div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.getElementById('updateButton').addEventListener('click', function () {
            var jobId = document.getElementById('viewJobId').value;
            var jobTitle = document.getElementById('viewJobTitle').value;
            var companyName = document.getElementById('viewCompanyName').value;
            var email = document.getElementById('viewEmail').value;

            var xhr = new XMLHttpRequest();
            xhr.open('POST', 'update.php', true);
            xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
            xhr.onreadystatechange = function () {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    alert('Job updated successfully');
                    location.reload(); // Reload the page to reflect the changes
                }
            };
            xhr.send('jobId=' + jobId + '&jobTitle=' + jobTitle + '&companyName=' + companyName + '&email=' + email);
        });
    });
</script>

</body>

</html>