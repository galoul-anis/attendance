<?php
// Nazim Fridjat
session_start();

// check if the user is logged in
if (!isset($_SESSION["user_id"]) || !isset($_SESSION["role"])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION["role"] == "prof") {
    header("Location: professor.php");
    exit();
} elseif ($_SESSION["role"] == "admin") {
    header("Location: admin.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="form-page">
    <div class="box">
        <h1>Student Page</h1>
        <p>Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?></p>
        <p>Here you will see your attendance and participation.</p>
        <p><a href="logout.php">Log out</a></p>
    </div>
</body>
</html>
