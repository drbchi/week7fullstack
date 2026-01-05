<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = $_POST["student_id"];
    $password = $_POST["password"];

    $stmt = $conn->prepare("SELECT password FROM students WHERE student_id = ?");
    $stmt->bind_param("s", $student_id);
    $stmt->execute();
    $stmt->bind_result($hashed);
    $stmt->fetch();

    if ($hashed && password_verify($password, $hashed)) {
        $_SESSION["logged_in"] = true;
        $_SESSION["student_id"] = $student_id;
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Invalid login";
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
<h2>Login</h2>

<form method="post">
    Student ID
    <input type="text" name="student_id" required>

    Password
    <input type="password" name="password" required>

    <button type="submit">Login</button>
</form>

<a href="register.php">Create account</a>
</div>
</body>
</html>
