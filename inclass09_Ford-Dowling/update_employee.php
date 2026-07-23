<?php
require "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_POST["emp_id"];
    $job = $_POST["job_name"];
    $salary = $_POST["salary"];

    $stmt = $conn->prepare(
        "UPDATE employees
         SET job_name = ?, salary = ?
         WHERE emp_id = ?"
    );

    $stmt->bind_param("sdi", $job, $salary, $id);

    if ($stmt->execute()) {

        if ($stmt->affected_rows > 0) {
            $message = "Employee updated successfully!";
        } else {
            $message = "No employee found with that ID.";
        }

    } else {
        $message = "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Employee</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="demo-page">

<div class="demo-shell">

<div class="demo-card">

<h1 class="demo-title">Update Employee</h1>

<p class="demo-subtitle">
Update an employee's job title and salary.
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
<label>Employee ID</label>
<input class="demo-input"
type="number"
name="emp_id"
required>
</div>

<div class="demo-field">
<label>New Job Title</label>
<input class="demo-input"
type="text"
name="job_name"
required>
</div>

<div class="demo-field">
<label>New Salary</label>
<input class="demo-input"
type="number"
step="0.01"
name="salary"
required>
</div>

</div>

<div class="demo-actions">

<button class="demo-btn" type="submit">
Update Employee
</button>

<a class="demo-link" href="read_employees.php">
View Employees
</a>

</div>

</form>

<?php if (!empty($message)) { ?>

<div class="demo-msg success">

<?php echo htmlspecialchars($message); ?>

</div>

<?php } ?>

</div>

</div>

</body>
</html>