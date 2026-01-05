<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = $_POST["student_id"];
    $name = $_POST["name"];
    $password = password_hash($_POST["password"], PASSWORD_BCRYPT);

    $stmt = $conn->prepare("INSERT INTO students (student_id, name, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $student_id, $name, $password);

    if ($stmt->execute()) {
        header("Location: login.php");
        exit();
    } else {
        echo "Registration failed";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="card">
<h2>Register</h2>

<form method="post">
    Student ID
    <input type="text" name="student_id" required>

    Name
    <input type="text" name="name" required>

    Password
    <input type="password" name="password" required>

    <button type="submit">Register</button>
</form>

<a href="login.php">Already have an account?</a>
</div>
</body>
</html>
