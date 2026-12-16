<?php
session_start();
include 'db.php';

$docID = $_SESSION['doctorID'];
$appointmentID = $_POST['appointmentID'];
$patientID = $_POST['patientID'];
$roomID = $_POST['roomID'];
$startTime = $_POST['startTime'];

// Elakkan duplicate room
$check = $conn->prepare("SELECT telehealthID FROM telehealth WHERE roomID = ?");
$check->bind_param("s", $roomID);
$check->execute();
$check->store_result();

if ($check->num_rows == 0) {
    $stmt = $conn->prepare("INSERT INTO telehealth (appointmentID, docID, patientID, roomID, startTime) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $appointmentID, $docID, $patientID, $roomID, $startTime);
    if ($stmt->execute()) {
        echo "Meeting saved.";
    } else {
        echo "Database error.";
    }
    $stmt->close();
} else {
    echo "Meeting already exists.";
}

$check->close();
$conn->close();
?>
