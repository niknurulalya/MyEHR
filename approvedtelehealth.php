<?php
include 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $appointmentID = $_POST['appointmentID'];
    $action = $_POST['action'];

    if ($action === 'approve') {
        // Just update appointment, no insert into telehealth
        $sql1 = "UPDATE appointment 
                 SET telehealth_status = 'Approved', mode = 'Online', telehealth_requested = NULL
                 WHERE appointmentID = ?";
        $stmt1 = $conn->prepare($sql1);
        $stmt1->bind_param("i", $appointmentID);
        $stmt1->execute();

        // 🚫 Removed the part that inserts into telehealth
    } elseif ($action === 'reject') {
        // Reject the request and clear telehealth_requested
        $sql = "UPDATE appointment 
                SET telehealth_status = 'Rejected', telehealth_requested = NULL 
                WHERE appointmentID = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $appointmentID);
        $stmt->execute();
    }

    // Redirect back to the telehealth request page
    header("Location: specialisttelehealth.php");
    exit();
}
?>
