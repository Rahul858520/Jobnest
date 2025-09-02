<table border="1">
  <tr>
    <th>Id</th>
    <th>Job Title</th>
    <th>Company Name</th>
    <th>Email</th>
  </tr>
  <?php
  if (isset($_POST['category']) && isset($_POST['selectedValue'])) {
      $category = $_POST['category'];
      $selectedValue = $_POST['selectedValue'];

      $servername = "localhost";
$username = "root";
$password = "";
$dbname = "db_jobnest";

      $conn = new mysqli($servername, $username, $password, $dbname);

      if ($conn->connect_error) {
          die("Connection failed: " . $conn->connect_error);
      }

      $sql = "SELECT Id, jobTitle, companyname, email FROM post_job WHERE ";

      if ($category == 'jobs') {
          $sql .= "jobTitle = ?";
      } else if ($category == 'company') {
          $sql .= "companyname = ?";
      }

      $stmt = $conn->prepare($sql);
      $stmt->bind_param("s", $selectedValue);
      $stmt->execute();

      $result = $stmt->get_result();

      if ($result->num_rows > 0) {
          while($row = $result->fetch_assoc()) {
              echo "<tr>";
              echo "<td>" . $row["Id"] . "</td>";
              echo "<td>" . $row["jobTitle"] . "</td>";
              echo "<td>" . $row["companyname"] . "</td>";
              echo "<td>" . $row["email"] . "</td>";
              echo "</tr>";
          }
      } else {
          echo "<tr><td colspan='4'>No records found</td></tr>";
      }

      $stmt->close();
      $conn->close();
  } else {
      echo "<tr><td colspan='4'>Invalid request</td></tr>";
  }
  ?>
</table>