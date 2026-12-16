<?php
session_start();
include('db.php'); // fail sambungan DB

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $appointmentID = $_POST['appointmentID'];

    // Update appointment - telehealth requested by patient
    $sql = "UPDATE appointment 
            SET telehealth_requested = 'Yes', telehealth_status = 'Pending' 
            WHERE appointmentID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $appointmentID);

    if ($stmt->execute()) {
        $_SESSION['message'] = "Telehealth request sent successfully.";
    } else {
        $_SESSION['error'] = "Failed to request telehealth.";
    }

    header("Location: patienttelehealth.php");
    exit();
}
?>
