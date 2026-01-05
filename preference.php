<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $theme = $_POST["theme"];
    setcookie("theme", $theme, time() + (86400 * 30));
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="card">
<h2>Theme Preference</h2>

<form method="post">
    Select Theme
    <select name="theme">
        <option value="light">Light</option>
        <option value="dark">Dark</option>
    </select>

    <button type="submit">Save</button>
</form>

<a href="dashboard.php">Back</a>
</div>
</body>
</html>
