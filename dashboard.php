<?php
session_start();

if (!isset($_SESSION["logged_in"])) {
    header("Location: login.php");
    exit();
}

$theme = $_COOKIE["theme"] ?? "light";
?>

<?php
session_start();

if (!isset($_SESSION["logged_in"])) {
    header("Location: login.php");
    exit();
}

$theme = $_COOKIE["theme"] ?? "light";
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>

<body class="<?php echo $theme; ?>">
<div class="card">
<h2>Welcome</h2>
<p style="text-align:center;">
Student ID: <strong><?php echo $_SESSION["student_id"]; ?></strong>
</p>

<a href="preference.php">Change Theme</a>
<a href="logout.php">Logout</a>
</div>
</body>
</html>
