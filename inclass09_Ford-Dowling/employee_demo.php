<?php
// Include the database connection
require "db.php";

// Variable to store success or error message
$message = "";

// Only run this code after the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get values from the HTML form
    $name = $_POST["emp_name"];
    $job = $_POST["job_name"];
    $salary = $_POST["salary"];
    $hire = $_POST["hire_date"];
    $deptId = $_POST["department_id"];
    $dept = $_POST["department_name"];

    // Prepare the SQL statement
    $stmt = $conn->prepare(
        "INSERT INTO employees
        (emp_name, job_name, salary, hire_date, department_id, department_name)
        VALUES (?, ?, ?, ?, ?, ?)"
    );

    // Bind the values to the placeholders
    $stmt->bind_param(
        "ssdsis",
        $name,
        $job,
        $salary,
        $hire,
        $deptId,
        $dept
    );

    // Execute the query
    if ($stmt->execute()) {
        $message = "Employee added successfully!";
    } else {
        $message = "Error: " . $stmt->error;
    }

    // Close the statement
    $stmt->close();
}

// Close the database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Demo</title>

    <!-- External CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="demo-page">

<div class="demo-shell">

    <div class="demo-card">

        <h1 class="demo-title">Employee Database Demo</h1>

        <p class="demo-subtitle">
            Enter employee information below.
        </p>
        
        <div class="demo-actions">
            <a class="demo-link" href="employee_demo.php">Create</a>
            <a class="demo-link" href="read_employees.php">Read</a>
            <a class="demo-link" href="update_employee.php">Update</a>
            <a class="demo-link" href="delete_employee.php">Delete</a>
        </div>

        <form method="POST">

            <div class="demo-grid">

                <div class="demo-field">
                    <label>Employee Name</label>
                    <input class="demo-input" type="text"
                           name="emp_name" required>
                </div>

                <div class="demo-field">
                    <label>Job Name</label>
                    <input class="demo-input" type="text"
                           name="job_name" required>
                </div>

                <div class="demo-field">
                    <label>Salary</label>
                    <input class="demo-input" type="number"
                           step="0.01"
                           name="salary"
                           required>
                </div>

                <div class="demo-field">
                    <label>Hire Date</label>
                    <input class="demo-input" type="date"
                           name="hire_date"
                           required>
                </div>

                <div class="demo-field">
                    <label>Department ID</label>
                    <input class="demo-input" type="number"
                           name="department_id"
                           required>
                </div>

                <div class="demo-field">
                    <label>Department Name</label>
                    <input class="demo-input" type="text"
                           name="department_name"
                           required>
                </div>

            </div>

            <div class="demo-actions">

                <button class="demo-btn" type="submit">
                    Add Employee
                </button>

                <a class="demo-link" href="read_employees.php">
                    View Employees
                </a>

            </div>

        </form>

        <?php if (!empty($message)): ?>

            <div class="demo-msg success">
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php endif; ?>

    </div>

</div>

</body>
</html>