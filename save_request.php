<?php
include("db.php");

$name = $_POST['requester_name'];
$group = $_POST['blood_group'];
$city = $_POST['city'];

$sql = "INSERT INTO blood_requests (requester_name, blood_group, city)
        VALUES ('$name', '$group', '$city')";

if ($conn->query($sql) === TRUE) {
    echo "Blood request submitted.";
} else {
    echo "Error: " . $conn->error;
}
?>
