<?php
// Nazim Fridjat
session_start();

// check if the user is logged in
if (!isset($_SESSION["user_id"]) || !isset($_SESSION["role"])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION["role"] == "student") {
    header("Location: student.php");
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
    <title>Professor</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="form-page">
    <div class="box">
        <h1>Professor Page</h1>
        <p>Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?></p>
        <p><a href="professor_session.php">Go to the session page</a></p>
        <p><a href="logout.php">Log out</a></p>
    </div>
</body>
</html>
