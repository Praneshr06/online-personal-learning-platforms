<?php
$servername = "localhost";  // Change if necessary
$username = "root";         // Change if necessary
$password = "";             // Change if necessary
$dbname = "dbcaiwl";        // Your database name

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed: " . $conn->connect_error]));
}

$data = json_decode(file_get_contents("php://input"), true);

if (isset($data["link"])) {
    $link = $conn->real_escape_string($data["link"]);
    $user_id = 1; // Change this dynamically based on logged-in user

    $sql = "INSERT INTO calls (user_id, description, created_at) VALUES ('$user_id', '$link', NOW())";

    if ($conn->query($sql) === TRUE) {
        echo json_encode(["message" => "Call link saved successfully!"]);
    } else {
        echo json_encode(["error" => "Error: " . $conn->error]);
    }
} else {
    echo json_encode(["error" => "Invalid input"]);
}

$conn->close();
?>