<?php
// Nazim Fridjat
require_once("db.php");

$username = mysqli_real_escape_string($dbLocalhost, $_POST["username"]);
$password = $_POST["password"];

$sql = "SELECT * FROM user_account WHERE username = '$username'";
$result = mysqli_query($dbLocalhost, $sql) or die("Query failed: " . mysqli_error($dbLocalhost));

if (mysqli_num_rows($result) == 1) {
    $row = mysqli_fetch_assoc($result);

    if (password_verify($password, $row["password"])) {
        session_start();
        session_regenerate_id(true);
        $_SESSION["user_id"] = $row["user_id"];
        $_SESSION["username"] = $row["username"];
        $_SESSION["role"] = $row["role"];

        // redirect according to the role
        if ($row["role"] == "student") {
            header("Location: student.php");
            exit();
        } elseif ($row["role"] == "prof") {
            header("Location: professor.php");
            exit();
        } else {
            header("Location: admin.php");
            exit();
        }
    }
}

// wrong username or password
header("Location: login.php?error=1");
exit();
?>
