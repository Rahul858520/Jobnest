<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title>View Jobs </title>
    <link rel="stylesheet" type="text/css" href="./css/view_jobs.css">
    
    <script>
        function deleteEmployee(jobId) {
            if (confirm('Are you sure you want to delete this job?')) {
                document.getElementById('delete-id').value = jobId;
                document.getElementById('delete-form').submit();
            }
        }
    </script>
   
</head>

<body>
    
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

// Set the selected category
$category = isset($_POST['category']) ? $_POST['category'] : 'jobs';

// Default query
$sql = "SELECT jobTitle FROM post_job";

// Query the database based on the selected category
if ($category == 'company') {
    $sql = "SELECT companyName FROM post_job";
}

$result = $conn->query($sql);
?>



<select style="float:right;height: 35px;width: 200px;border:solid 3px black;border-radius: 10px;margin-right: 20px;margin-top: 20px;">
    <?php
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
    ?>
            <option value="<?php echo htmlspecialchars($row["jobTitle"] ?? $row["companyName"]); ?>" name="val">
                <?php echo htmlspecialchars($row["jobTitle"] ?? $row["companyName"]); ?>
            </option>
    <?php
        }
    } else {
    ?>
        <option>No options found</option>
    <?php
    }

    $conn->close();
    ?>
</select>
&nbsp;
<form action="" method="post" style="float: right;margin-right:50px;">
    <label for="category" style="font-size: 17px"><b>Select category:</b></label>
    <select name="category" id="category" style="border-radius: 10px; border: solid 3px black;margin-top: 20px;height: 35px;" >
       
        <option value="jobs" <?php echo ($category == 'jobs') ? 'selected' : ''; ?>>Jobs</option>
        <option value="company" <?php echo ($category == 'company') ? 'selected' : ''; ?>>Company</option>
    </select>
    <input type="submit" value="Filter" style="border-radius: 10px;margin-left:10px;height:35px;background:black;color:white;width:70px">
</form>
    <table>
        <h2 style="margin-left:60px;font-family:bold">JOBS</h2>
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

        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete-id'])) {
            $deleteId = $_POST['delete-id'];
            $deleteSql = "DELETE FROM post_job WHERE Id = ?";
            $stmt = $conn->prepare($deleteSql);
            $stmt->bind_param("i", $deleteId);
            $stmt->execute();
            $stmt->close();
        }
         if($category=='jobs')
         {
            $sql = "SELECT Id, jobTitle, companyname, email,logoContent FROM post_job";
         }
         else if($category=='company')
         {
            $sql = "SELECT Id, jobTitle, companyname, email,logoContent FROM post_job";
         }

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
                echo "<button class='delete-btn' onclick='deleteEmployee(" . $row["Id"] . ")'>Delete</button>";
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

<div class="modal fade" id="viewModal" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content custom-modal-content">
            <div class="modal-header custom-modal-header">
                <h5 class="modal-title" id="viewModalLabel">View Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body custom-modal-body">
                <form id="viewForm">
                    <div class="mb-3 text-center">
                        <img src="" alt="Job Image" id="viewImage" class="img-thumbnail custom-img">
                    </div>
                    <div class="mb-3">
                        <label for="viewJobId" class="form-label" style="color: black;">Job ID</label>
                        <input type="text" class="form-control custom-input" id="viewJobId" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="viewJobTitle" class="form-label" style="color: black;">Job Title</label>
                        <input type="text" class="form-control custom-input" id="viewJobTitle">
                    </div>
                    <div class="mb-3">
                        <label for="viewCompanyName" class="form-label" style="color: black;">Company Name</label>
                        <input type="text" class="form-control custom-input" id="viewCompanyName">
                    </div>
                    <div class="mb-3">
                        <label for="viewEmail" class="form-label" style="color: black;">Email</label>
                        <input type="email" class="form-control custom-input" id="viewEmail">
                    </div>
                </form>
            </div>
            <div class="modal-footer custom-modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary custom-update-button" id="updateButton">Update</button>
            </div>
        </div>
    </div>
</div>



<script>
    
    function viewJob(jobId, logoContent,jobTitle, companyName, email) {

    document.getElementById('viewJobId').value = jobId;
    document.getElementById('viewImage').src = logoContent
    document.getElementById('viewJobTitle').value = jobTitle;
    document.getElementById('viewCompanyName').value = companyName;
    document.getElementById('viewEmail').value = email;

    var viewModal = new bootstrap.Modal(document.getElementById('viewModal'));
    viewModal.show();
}

</script>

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
