<?php
// Start session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}


// Database connection
$servername = "localhost"; // Change if needed
$username = "root"; // Change if needed
$password = ""; // Change if needed
$dbname = "dbcaiwl"; // Your database name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check for connection errors
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ensure the session is set before accessing
if (!isset($_SESSION['USERID'])) {
    header("Location: admin/index.php"); // Redirect properly
    exit();
}



$view = (isset($_GET['view']) && $_GET['view'] != '') ? $_GET['view'] : '';
 $header=$view; 
// SQL query to get cumulative scores per Student & Lesson
$sql = "SELECT 
            tblscore.StudentID,
            tblscore.LessonID, 
            tblstudent.Fname, 
            tblstudent.Lname, 
            tbllesson.LessonTitle, 
            SUM(tblscore.Score) AS CumulativeScore
        FROM tblscore 
        INNER JOIN tblstudent ON tblscore.StudentID = tblstudent.StudentID
        INNER JOIN tbllesson ON tblscore.LessonID = tbllesson.LessonID
        GROUP BY tblscore.StudentID, tblscore.LessonID
        ORDER BY tblscore.StudentID, tblscore.LessonID";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cumulative Score Table</title>
    <style>
        table {
            width: 80%;
            border-collapse: collapse;
            margin: 20px 0;
            font-size: 18px;
            text-align: left;
        }
        th, td {
            padding: 8px;
            border: 1px solid black;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

<h2>Cumulative Score Table</h2>
<table>
    <tr>
        <th>Student Name</th>
        <th>Lesson</th>
        <th>Total Cumulative Score</th>
    </tr>
    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['Fname']} {$row['Lname']}</td>
                    <td>{$row['LessonTitle']}</td>
                    <td>{$row['CumulativeScore']}</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='3'>No records found</td></tr>";
    }
    $conn->close();
    ?>
</table>

</body>
</html>
