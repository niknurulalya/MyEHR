<?php
session_start();
include 'db.php';

if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}

$allowed_roles = ['Doctor', 'Specialist', 'Patient'];
if (!in_array($_SESSION['role'], $allowed_roles)) {
    echo "Invalid role.";
    exit();
}

$role = $_SESSION['role'];

if ($role === 'Doctor' || $role === 'Specialist') {
    $docID = $_SESSION['docID'];
    $docName = $_SESSION['docName'];
} elseif ($role === 'Patient') {
    $patientID = $_SESSION['patientID'];
    $patientName = $_SESSION['patientFullname'];
}

if (!isset($_GET['patientID'])) {
    echo "No patient selected.";
    exit();
}
$patientID = $_GET['patientID'];

$patientQuery = "SELECT * FROM patient WHERE patientID = ?";
$stmt = $conn->prepare($patientQuery);
$stmt->bind_param("s", $patientID);
$stmt->execute();
$patient = $stmt->get_result()->fetch_assoc();

$vitalQuery = "SELECT * FROM vital WHERE patientID = ? ORDER BY dateRecorded DESC LIMIT 5";
$stmt = $conn->prepare($vitalQuery);
$stmt->bind_param("s", $patientID);
$stmt->execute();
$vitals = $stmt->get_result();

$recordQuery = "SELECT * FROM record WHERE patientID = ? ORDER BY dateCreated DESC";
$stmt = $conn->prepare($recordQuery);
$stmt->bind_param("s", $patientID);
$stmt->execute();
$records = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Patient Record</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f3f4f6;
      color: #333;
      padding: 20px;
    }
    .container {
      max-width: 1000px;
      margin: 0 auto;
    }
    .card {
      background-color: #fff;
      padding: 20px;
      margin-bottom: 20px;
      border-radius: 10px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .card-header {
      display: flex;
      align-items: center;
      gap: 20px;
    }
    .avatar {
      width: 64px;
      height: 64px;
      background-color: #dc2626;
      color: white;
      font-size: 24px;
      font-weight: bold;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
    }
    .info p {
      margin: 4px 0;
    }
    .section-title {
      font-weight: bold;
      font-size: 18px;
      margin-bottom: 10px;
    }
    .vitals-grid {
      display: flex;
      gap: 10px;
    }
    .vital-box {
      flex: 1;
      background-color: #f0f0f0;
      padding: 10px;
      border-radius: 8px;
      text-align: center;
    }
    .highlight-red {
      background-color: #fee2e2;
      color: #b91c1c;
    }
    .highlight-yellow {
      background-color: #fef9c3;
      color: #ca8a04;
    }
    table {
      width: 100%;
      border-collapse: collapse;
    }
    th, td {
      padding: 8px 10px;
      border: 1px solid #ddd;
      text-align: left;
    }
    th {
      background-color: #e5e7eb;
    }
    .record-entry {
      border-bottom: 1px solid #ddd;
      margin-bottom: 15px;
      padding-bottom: 10px;
    }
  </style>
</head>
<body>
  <div class="container">

    <!-- Patient Header -->
    <div class="card card-header">
      <div class="avatar"><?= strtoupper(substr($patient['patientFullname'], 0, 2)) ?></div>
      <div class="info">
        <h2><?= htmlspecialchars($patient['patientFullname']) ?> <span style="font-size: 14px; color: #666;">• <?= $patient['patientGender'] ?></span></h2>
        <p>DOB: <?= $patient['patientDOB'] ?></p>
        <p>Phone: <?= $patient['patientPhone'] ?></p>
      </div>
      <div style="margin-left: auto; font-size: 14px;">
        <p><strong>ID:</strong> <?= $patient['patientID'] ?></p>
        <p><strong>Email:</strong> <?= $patient['patientEmail'] ?></p>
      </div>
    </div>

    <!-- Latest Vitals -->
    <div class="card">
      <div class="section-title">Latest Vitals</div>
<?php
mysqli_data_seek($vitals, 0);
if ($vitals->num_rows > 0):
  $latest = $vitals->fetch_assoc();
  $bp = explode('/', $latest['bloodPressure']);
  $systolic = (int)($bp[0] ?? 0);
  $diastolic = (int)($bp[1] ?? 0);
  $hr = (int)$latest['heartRate'];
  $temp = (float)$latest['temperature'];
  $resp = (int)$latest['respiratory'];
?>
  <div class="vitals-grid">
    <div class="vital-box <?= ($systolic > 130 || $diastolic > 90) ? 'highlight-red' : '' ?>">
      <p>BP</p>
      <p><strong><?= $latest['bloodPressure'] ?> mmHg</strong></p>
    </div>
    <div class="vital-box <?= ($hr > 100 || $hr < 60) ? 'highlight-red' : '' ?>">
      <p>Heart Rate</p>
      <p><strong><?= $hr ?> bpm <?= ($hr > 100 || $hr < 60) ? '⚠️' : '' ?></strong></p>
    </div>
    <div class="vital-box <?= ($temp > 37.5) ? 'highlight-yellow' : '' ?>">
      <p>Temp</p>
      <p><strong><?= $temp ?>°C <?= ($temp > 37.5) ? '⚠️' : '' ?></strong></p>
    </div>
    <div class="vital-box <?= ($resp > 20 || $resp < 12) ? 'highlight-red' : '' ?>">
      <p>Respiratory Rate</p>
      <p><strong><?= $resp ?> bpm <?= ($resp > 20 || $resp < 12) ? '⚠️' : '' ?></strong></p>
    </div>
  </div>
<?php else: ?>
  <p style="color: #999; font-style: italic;">No Vital's Record.</p>
<?php endif; ?>

<BR>

    <!-- Vitals History -->
      <div class="section-title">Vitals History</div>
      <table>
        <thead>
          <tr>
<th>Date</th>
<th>Temperature (°C)</th>
<th>BP</th>
<th>HR</th>
<th>Resp. Rate</th>

          </tr>
        </thead>
        <tbody>
<?php
mysqli_data_seek($vitals, 0);
if ($vitals->num_rows > 0):
  while ($vital = $vitals->fetch_assoc()):
?>
    <tr>
      <?php
  $bp = explode('/', $vital['bloodPressure']);
  $s = (int)($bp[0] ?? 0);
  $d = (int)($bp[1] ?? 0);
  $hr = (int)$vital['heartRate'];
  $temp = (float)$vital['temperature'];
  $resp = (int)$vital['respiratory'];
?>
<tr>
  <td><?= $vital['dateRecorded'] ?></td>
  <td class="<?= ($temp > 37.5) ? 'highlight-red' : '' ?>"><?= $temp ?></td>
  <td class="<?= ($s > 130 || $d > 90) ? 'highlight-red' : '' ?>"><?= $vital['bloodPressure'] ?></td>
  <td class="<?= ($hr > 100 || $hr < 60) ? 'highlight-red' : '' ?>"><?= $hr ?></td>
  <td class="<?= ($resp > 20 || $resp < 12) ? 'highlight-red' : '' ?>"><?= $resp ?></td>

</tr>

    </tr>
<?php
  endwhile;
else:
?>
    <tr>
      <td colspan="5" class="text-center text-gray-500 italic">No Vital's Record.</td>
    </tr>
<?php endif; ?>

        </tbody>
      </table>
    </div>

    <!-- Medical History -->
    <div class="card">
      <div class="section-title">Medical History</div>
<?php while ($record = $records->fetch_assoc()): ?>
  <div class="record-entry">
    <p><strong>Date:</strong> <?= $record['dateCreated'] ?></p>
    <p><strong>Diagnosis:</strong> <?= nl2br(htmlspecialchars($record['diagnosis'])) ?></p>
    <p><strong>Treatment:</strong> <?= nl2br(htmlspecialchars($record['treatmentPlan'])) ?></p>
    <p><strong>Prescription:</strong> <?= nl2br(htmlspecialchars($record['prescription'])) ?></p>
    <p><strong>Notes:</strong> <?= nl2br(htmlspecialchars($record['notes'])) ?></p>

    <?php
      $recSQL = "
        SELECT r.recommendation, d.docName, d.specialization 
        FROM recommendation r
        JOIN doctor d ON r.docID = d.docID
        WHERE r.recordID = ?
      ";
      $recStmt = $conn->prepare($recSQL);
      $recStmt->bind_param("i", $record['recordID']);
      $recStmt->execute();
      $recResult = $recStmt->get_result();

      if ($recResult->num_rows > 0):
        $rec = $recResult->fetch_assoc();
    ?>
      <div style="margin-top: 15px; padding: 12px; background-color: #fefce8; border-left: 4px solid #facc15;">
        <p><strong>🔁 Specialist Recommendation:</strong></p>
        <p><?= nl2br(htmlspecialchars($rec['recommendation'])) ?></p>
        <p><em>Recommended by: Dr. <?= htmlspecialchars($rec['docName']) ?> (<?= htmlspecialchars($rec['specialization']) ?>)</em></p>
      </div>
    <?php 
      endif; 
      $recStmt->close();
    ?>
  </div>
<?php endwhile; ?>


  </div>
</body>
</html>
