<?php
// Anis Galloul
session_start();

// check if the user is logged in
if (!isset($_SESSION["user_id"]) || !isset($_SESSION["role"])) {
    header("Location: login.php");
    exit();
}

// only the professor can see this page
if ($_SESSION["role"] != "prof") {
    if ($_SESSION["role"] == "student") {
        header("Location: student.php");
    } else {
        header("Location: admin.php");
    }
    exit();
}

require_once("db.php");

$sessionNumber = 1;

$students = array(
    array("20250001", "Benali", "Amine"),
    array("20250002", "Kaci", "Sara"),
    array("20250003", "Mansouri", "Yacine"),
    array("20250004", "Haddad", "Lina"),
    array("20250005", "Belkacem", "Karim")
);

// get the attendance already saved for this session
$saved = array();
$sql = "SELECT * FROM attendance_record WHERE session_number = $sessionNumber";
$result = mysqli_query($dbLocalhost, $sql) or die("Query failed: " . mysqli_error($dbLocalhost));
while ($row = mysqli_fetch_assoc($result)) {
    $saved[$row["student_id"]] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Session Page</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav>
        <a href="professor.php">Home</a>
        <a href="#">Courses</a>
        <a href="#">Add Student</a>
        <a href="#">Complaints</a>
        <a href="logout.php">Log out</a>
    </nav>

    <aside>
        <a href="#">Session 1</a>
        <a href="#">Session 2</a>
        <a href="#">Session 3</a>
        <a href="#">Session 4</a>
    </aside>

    <header>
        <h1>Advanced Web Programming<br>Session date: 2026-10-28</h1>
        <p>Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?></p>
    </header>

    <main>
        <!-- attendance table -->
        <table id="attendanceTable" data-session="<?php echo $sessionNumber; ?>">
            <tr>
                <th>Student ID</th>
                <th>Last Name</th>
                <th>First Name</th>
                <th>Present</th>
                <th>Participated</th>
            </tr>
            <?php foreach ($students as $student) { ?>
            <tr data-id="<?php echo $student[0]; ?>">
                <td><?php echo $student[0]; ?></td>
                <td><?php echo $student[1]; ?></td>
                <td><?php echo $student[2]; ?></td>
                <td><input type="checkbox" class="present" <?php if (isset($saved[$student[0]]) && $saved[$student[0]]["present"] == 1) { echo "checked"; } ?>></td>
                <td><input type="checkbox" class="participated" <?php if (isset($saved[$student[0]]) && $saved[$student[0]]["participated"] == 1) { echo "checked"; } ?>></td>
            </tr>
            <?php } ?>
        </table>
        <p id="saveMessage"></p>
    </main>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="js/attendance.js"></script>
</body>
</html>
