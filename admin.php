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
} elseif ($_SESSION["role"] == "prof") {
    header("Location: professor.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="form-page">
    <div class="box">
        <h1>Admin Page</h1>
        <p>Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?></p>
        <p>Here you will manage the students, the courses and the accounts.</p>
        <p><a href="logout.php">Log out</a></p>
    </div>
</body>
</html>
