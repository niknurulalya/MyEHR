<?php
include 'header/nurseheader.php';
include 'db.php';

$patientID = isset($_GET['id']) ? $_GET['id'] : null;
$appointment = isset($_GET['appointment']) ? $_GET['appointment'] : null;

$patient = null;
if ($patientID) {
    $stmt = $conn->prepare("SELECT * FROM patient WHERE patientID = ?");
    $stmt->bind_param("s", $patientID);
    $stmt->execute();
    $result = $stmt->get_result();
    $patient = $result->fetch_assoc();
    $stmt->close();
}

$latest = null;
if ($patientID) {
    $stmt = $conn->prepare("SELECT * FROM vital WHERE patientID = ? ORDER BY dateRecorded DESC LIMIT 1");
    $stmt->bind_param("s", $patientID);
    $stmt->execute();
    $latest = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

$vitals = null;
if ($patientID) {
    $stmt = $conn->prepare("SELECT * FROM vital WHERE patientID = ? ORDER BY dateRecorded DESC");
    $stmt->bind_param("s", $patientID);
    $stmt->execute();
    $vitals = $stmt->get_result();
    $stmt->close();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $bloodPressure = $_POST['bloodPressure'];
    $heartRate = $_POST['heartRate'];
    $temperature = $_POST['temperature'];
    $respiratory = $_POST['respiratory'];
    $dateRecorded = date("Y-m-d H:i:s");

$stmt = $conn->prepare("INSERT INTO vital (patientID, appointmentID, bloodPressure, heartRate, temperature, respiratory, dateRecorded) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sissdds", $patientID, $appointment, $bloodPressure, $heartRate, $temperature, $respiratory, $dateRecorded);
$stmt->execute();
    $stmt->close();

    $stmt = $conn->prepare("SELECT * FROM vital WHERE patientID = ? ORDER BY dateRecorded DESC");
    $stmt->bind_param("s", $patientID);
    $stmt->execute();
    $vitals = $stmt->get_result();
    $stmt->close();

    $stmt = $conn->prepare("SELECT * FROM vital WHERE patientID = ? ORDER BY dateRecorded DESC LIMIT 1");
    $stmt->bind_param("s", $patientID);
    $stmt->execute();
    $latest = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Vital Records</title>
  <style>

      h2 {
    color: #166534; /* dark green */
    font-weight: 700;
    font-size: 1.875rem; /* 30px */
    margin-bottom: 1rem;
    border-bottom: 3px solid #16a34a;
    padding-bottom: 0.25rem;
  }

  h3 {
    color:rgb(6, 94, 40); /* dark green */
    font-weight: 500;
    font-size: 1.5rem; /* 30px */
    margin-bottom: 1rem;
    padding-bottom: 0.25rem;
  }
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
    }
    .main-content {
      margin-left: 250px;
      margin-top: 70px;
      padding: 24px;
    }
    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .btn {
      padding: 10px 16px;
      background-color: #a076f7;
      color: white;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }
    .btn:hover {
      background-color:rgb(155, 212, 167);
    }
.card {
  flex: 1;
  background-color: #f0fdf4; /* soft green */
  border: 1px solid #c7f5d9;
  padding: 16px;
  border-radius: 12px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.08);
  transition: 0.3s;
}

.card.danger {
  background-color: #ffe5e5;
  border-color: #ff9999;
}

.card i {
  font-size: 24px;
  margin-bottom: 8px;
  color: #16a34a;
}

.card.danger i {
  color: #dc2626;
}

.table-container h3 {
  font-size: 1.25rem;
  font-weight: 600;
  margin-bottom: 12px;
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
      background-color: #a076f7;      
      color : white;
    }

tbody tr:nth-child(even) {
  background-color: #f9f9f9;
}

.highlight {
  color: #dc2626;
  font-weight: bold;
}

    #vitalModal {
      position: fixed;
      inset: 0;
      background: rgba(255, 255, 255, 0.4);
      display: none;
      justify-content: center;
      align-items: center;
    }
    .modal-content {
      background: white;
      padding: 20px;
      border-radius: 6px;
      width: 400px;
    }
    .form-group {
      margin-bottom: 12px;
    }
    label {
      display: block;
      margin-bottom: 6px;
    }
    input {
      width: 100%;
      padding: 8px;
      border: 1px solid #aaa;
      border-radius: 4px;
    }
    .modal-footer {
      text-align: right;
      margin-top: 16px;
    }
    .btn-cancel {
      background-color: grey;
      margin-right: 8px;
    }
  </style>
</head>
<body>

<div class="main-content">
  <div class="header">
    <h2>Vitals for <?= htmlspecialchars($patient['patientFullname'] ?? 'Unknown') ?></h2>
    <button class="btn" onclick="document.getElementById('vitalModal').style.display='flex'">+ Add Vital</button>
  </div>

  <?php if ($latest): 
    $bp = explode('/', $latest['bloodPressure']);
    $systolic = (int)$bp[0];
    $diastolic = (int)$bp[1];
    $hr = (int)$latest['heartRate'];
    $temp = (float)$latest['temperature'];
    $resp = (int)$latest['respiratory'];
  ?>
  <div style="display: flex; gap: 16px; margin: 20px 0;">
  <div class="card <?= ($systolic > 130 || $diastolic > 90) ? 'danger' : '' ?>">
    <i class="fas fa-heart-pulse"></i>
    <strong>Blood Pressure:</strong><br><?= htmlspecialchars($latest['bloodPressure']) ?> mmHg
  </div>
  <div class="card <?= ($hr > 100 || $hr < 60) ? 'danger' : '' ?>">
    <i class="fas fa-heartbeat"></i>
    <strong>Heart Rate:</strong><br><?= htmlspecialchars($latest['heartRate']) ?> bpm
  </div>
  <div class="card <?= ($temp > 37.5) ? 'danger' : '' ?>">
    <i class="fas fa-thermometer-half"></i>
    <strong>Temperature:</strong><br><?= htmlspecialchars($latest['temperature']) ?> °C
  </div>
  <div class="card <?= ($resp > 20 || $resp < 12) ? 'danger' : '' ?>">
    <i class="fas fa-wind"></i>
    <strong>Respiratory Rate:</strong><br><?= htmlspecialchars($latest['respiratory']) ?> bpm
  </div>
</div>

  <?php endif; ?>
<form method="POST" action="nurseAddvital.php?id=<?= urlencode($patientID) ?>&appointment=<?= urlencode($appointment) ?>">

  <div class="table-container">
    <h3>Vitals History</h3>
    <table>
      <thead>
        <tr>
          <th>Date</th>
          <th>Blood Pressure</th>
          <th>Heart Rate</th>
          <th>Temperature</th>
          <th>Respiratory Rate</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        $vitals->data_seek(0); 
        while ($vital = $vitals->fetch_assoc()):
          $bp = explode('/', $vital['bloodPressure']);
          $s = (int)$bp[0];
          $d = (int)$bp[1];
          $hr = (int)$vital['heartRate'];
          $temp = (float)$vital['temperature'];
          $resp = (int)$vital['respiratory'];
        ?>
        <tr>
          <td><?= htmlspecialchars($vital['dateRecorded']) ?></td>
          <td class="<?= ($s > 130 || $d > 90) ? 'highlight' : '' ?>"><?= htmlspecialchars($vital['bloodPressure']) ?></td>
          <td class="<?= ($hr > 100 || $hr < 60) ? 'highlight' : '' ?>"><?= htmlspecialchars($vital['heartRate']) ?></td>
          <td class="<?= ($temp > 37.5) ? 'highlight' : '' ?>"><?= htmlspecialchars($vital['temperature']) ?>°C</td>
          <td class="<?= ($resp > 20 || $resp < 12) ? 'highlight' : '' ?>"><?= htmlspecialchars($vital['respiratory']) ?> bpm</td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal -->
<div id="vitalModal">
  <div class="modal-content">
    <h3>Add Vital</h3>
    <form method="POST" action="nurseAddvital.php?id=<?= urlencode($patientID) ?>&appointment=<?= urlencode($appointment) ?>">
      <div class="form-group">
        <label>Blood Pressure (e.g. 120/80)</label>
        <input type="text" name="bloodPressure" required>
      </div>
      <div class="form-group">
        <label>Heart Rate (bpm)</label>
        <input type="number" name="heartRate" required>
      </div>
      <div class="form-group">
        <label>Temperature (°C)</label>
        <input type="number" step="0.1" name="temperature" required>
      </div>
      <div class="form-group">
        <label>Respiratory Rate (breaths/min)</label>
        <input type="number" name="respiratory" required>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-cancel" onclick="document.getElementById('vitalModal').style.display='none'">Cancel</button>
        <button type="submit" class="btn">Save</button>
      </div>
    </form>
  </div>
</div>

</body>
</html>
