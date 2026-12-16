<?php 
include 'header/specialistheader.php';
include 'db.php';

$docID = $_SESSION['docID'];
$role = $_SESSION['role'];
$docName = $_SESSION['docName']; 

$today = date('Y-m-d');

$sql = "SELECT a.*, p.patientFullname 
        FROM appointment a 
        JOIN patient p ON a.patientID = p.patientID 
        JOIN doctor d ON a.docID = d.docID 
        WHERE d.docID = ? AND d.roles = ? AND a.appDate >= ? 
        ORDER BY a.appDate ASC, a.appTime ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $docID, $role, $today);
$stmt->execute();
$result = $stmt->get_result();


$today = date("Y-m-d");

// Query upcoming appointments for this doctor
$sql = "SELECT a.*, p.patientFullname 
        FROM appointment a
        JOIN patient p ON a.patientID = p.patientID
        JOIN doctor d ON a.docID = d.docID
        WHERE a.docID = ? AND a.appDate >= ? AND d.roles = 'Specialist'
        ORDER BY a.appDate ASC, a.appTime ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $docID, $today);
$stmt->execute();
$result = $stmt->get_result();

// Update status jika ada parameter status & appointmentID
if (isset($_GET['update']) && isset($_GET['id'])) {
    $newStatus = $_GET['update'];
    $appointmentID = $_GET['id'];

    if (in_array($newStatus, ['Completed', 'No Show'])) {
        $stmt = $conn->prepare("UPDATE appointment SET status = ? WHERE appointmentID = ?");
        $stmt->bind_param("si", $newStatus, $appointmentID);
        $stmt->execute();
        $stmt->close();
        echo "<script>alert('Appointment marked as $newStatus'); window.location='specialistappointment.php';</script>";
        exit();
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Doctor Appointments</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f2f2f2;
    }

    .main-content {
      margin-left: 250px;
      margin-top: 70px;
      padding: 30px;
    }

    .content-container {
      background-color: #fff;
      border-radius: 8px;
      padding: 30px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .header {
      display: flex;
      align-items: center;
      margin-bottom: 25px;
    }

    .header .icon {
      background-color: #00bfa6;
      color: white;
      font-size: 20px;
      padding: 12px;
      border-radius: 50%;
      margin-right: 15px;
    }

    .header h1 {
      margin: 0;
      font-size: 26px;
      color: #333;
      font-weight: bold;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background-color: white;
      border-radius: 6px;
      overflow: hidden;
    }

    thead {
      background-color: #00bfa6;
      color: white;
    }

    th, td {
      padding: 14px 18px;
      text-align: left;
    }

    tbody tr {
      border-bottom: 1px solid #e0e0e0;
    }

    tbody tr:hover {
      background-color: #f9f9f9;
    }

    td {
      color: #444;
      background-color:rgb(242, 255, 253);
    }

    .status {
      font-weight: bold;
      padding: 6px 12px;
      border-radius: 20px;
      display: inline-block;
      text-align: center;
    }

    .status.Pending {
      background-color: #fff3cd;
      color: #856404;
    }

    .status.Completed {
      background-color: #d4edda;
      color: #155724;
    }

    .status.Cancelled {
      background-color: #f8d7da;
      color: #721c24;
    }

    .btn-complete,
.btn-noshow {
  padding: 6px 12px;
  border-radius: 20px;
  text-decoration: none;
  color: white;
  font-weight: bold;
  font-size: 12px;
}

.btn-complete {
  background-color: #16a34a;
}

.btn-noshow {
  background-color: #dc2626;
}

.btn-complete:hover {
  background-color: #15803d;
}

.btn-noshow:hover {
  background-color: #b91c1c;
}

  </style>
</head>

<body>
  <main class="main-content">
    <div class="content-container">
      <div class="header">
        <div class="icon">📅</div>
        <h1>Upcoming Appointments for Dr. <?= htmlspecialchars($docName) ?></h1>
      </div>

      <?php if ($result->num_rows === 0): ?>
        <p>No upcoming appointments found.</p>
      <?php else: ?>
        <table>
          <thead>
            <tr>
              <th>Date</th>
              <th>Time</th>
              <th>Patient</th>
              <th>Mode</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
  <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?= htmlspecialchars($row['appDate']) ?></td>
      <td><?= htmlspecialchars($row['appTime']) ?></td>
      <td><?= htmlspecialchars($row['patientFullname']) ?></td>
      <td><?= htmlspecialchars($row['mode']) ?></td>
      <td>
        <span class="status <?= htmlspecialchars($row['status']) ?>">
          <?= htmlspecialchars($row['status']) ?>
        </span>
      </td>
      <td>
        <?php if ($row['status'] === 'Scheduled'): ?>
          <a href="?update=Completed&id=<?= $row['appointmentID'] ?>" class="btn-complete">✔️ Complete</a> |
          <a href="?update=No Show&id=<?= $row['appointmentID'] ?>" class="btn-noshow">❌ No Show</a>
        <?php else: ?>
          <em>No action</em>
        <?php endif; ?>
      </td>
    </tr>
  <?php endwhile; ?>
</tbody>

        </table>
      <?php endif; ?>
    </div>
  </main>
</body>
</html>
