<?php
require "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_POST["emp_id"];

    $stmt = $conn->prepare(
        "DELETE FROM employees
         WHERE emp_id = ?"
    );

    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {

        if ($stmt->affected_rows > 0) {
            $message = "Employee deleted successfully!";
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
    <title>Delete Employee</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="demo-page">

<div class="demo-shell">

<div class="demo-card">

<h1 class="demo-title">Delete Employee</h1>

<p class="demo-subtitle">
Delete an employee by entering their Employee ID.
</p>
<div class="demo-actions">
    <a class="demo-link" href="employee_demo.php">Create</a>
    <a class="demo-link" href="read_employees.php">Read</a>
    <a class="demo-link" href="update_employee.php">Update</a>
    <a class="demo-link" href="delete_employee.php">Delete</a>
</div>

<form method="POST">

<div class="demo-field">

<label>Employee ID</label>

<input
class="demo-input"
type="number"
name="emp_id"
required>

</div>

<div class="demo-actions">

<button class="demo-btn" type="submit">
Delete Employee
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