<?php
// Include the database connection
require "db.php";

// Get all employees
$sql = "SELECT * FROM employees ORDER BY emp_id ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Records</title>

    <!-- External CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="demo-page">

<div class="demo-shell">

    <div class="demo-card">

        <h1 class="demo-title">Employee Records</h1>

        <p class="demo-subtitle">
            Current employees stored in the database.
        </p>

        <table border="1" cellpadding="10" cellspacing="0" width="100%">

            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Job</th>
                <th>Salary</th>
                <th>Hire Date</th>
                <th>Department ID</th>
                <th>Department Name</th>
            </tr>

            <?php
            if ($result->num_rows > 0) {

                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row["emp_id"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["emp_name"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["job_name"]) . "</td>";
                    echo "<td>$" . htmlspecialchars($row["salary"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["hire_date"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["department_id"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["department_name"]) . "</td>";
                    echo "</tr>";
                }

            } else {

                echo "<tr>";
                echo "<td colspan='7'>No employees found.</td>";
                echo "</tr>";

            }
            ?>

        </table>

        <div class="demo-actions">

            <a class="demo-link" href="employee_demo.php">
                ← Back to Employee Form
            </a>

        </div>

    </div>

</div>

</body>
</html>

<?php
$conn->close();
?>