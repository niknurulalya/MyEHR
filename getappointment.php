<?php
include 'db.php';

$query = "SELECT a.appointmentID, p.patientFullname, d.docName, a.appDate, a.appTime 
          FROM appointment a 
          JOIN patient p ON a.patientID = p.patientID 
          JOIN doctor d ON a.docID = d.docID";

$result = mysqli_query($conn, $query);

$events = [];

while ($row = mysqli_fetch_assoc($result)) {
    $events[] = [
        'title' => $row['patientFullname'] . " with Dr. " . $row['docName'],
        'start' => $row['appDate'] . 'T' . $row['appTime'],
        'id' => $row['appointmentID']
    ];
}

header('Content-Type: application/json');
echo json_encode($events);
?>