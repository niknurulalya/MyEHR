<?php
session_start();
include 'header/patientheader.php';
include 'db.php';

$patientID = $_SESSION['patientID'];

// Patient info
$sqlPatient = "SELECT * FROM patient WHERE patientID = ?";
$stmt = $conn->prepare($sqlPatient);
$stmt->bind_param("s", $patientID);
$stmt->execute();
$patient = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Latest vital
$sqlLatestVital = "SELECT * FROM vital WHERE patientID = ? ORDER BY dateRecorded DESC LIMIT 1";
$stmt = $conn->prepare($sqlLatestVital);
$stmt->bind_param("s", $patientID);
$stmt->execute();
$latestVital = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Upcoming appointment
$sqlUpcoming = "SELECT a.*, d.docName FROM appointment a 
                JOIN doctor d ON a.docID = d.docID 
                WHERE a.patientID = ? AND a.appDate >= CURDATE() 
                ORDER BY a.appDate, a.appTime LIMIT 1";
$stmt = $conn->prepare($sqlUpcoming);
$stmt->bind_param("s", $patientID);
$stmt->execute();
$upcoming = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Medication reminder
$sqlMed = "SELECT prescription, dateCreated FROM record WHERE patientID = ? ORDER BY dateCreated DESC LIMIT 1";
$stmt = $conn->prepare($sqlMed);
$stmt->bind_param("s", $patientID);
$stmt->execute();
$med = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Recent medical records
$sqlRecords = "SELECT * FROM record WHERE patientID = ? ORDER BY dateCreated DESC LIMIT 3";
$stmt = $conn->prepare($sqlRecords);
$stmt->bind_param("s", $patientID);
$stmt->execute();
$recentRecords = $stmt->get_result();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Patient Dashboard - MyEHR</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f0f2f5;
      margin: 0;
      padding: 10px;
    }

    main {
      max-width: 1200px;
      margin: 0 auto;
    }

    .card {
      background-color: #fff;
      padding: 25px;
      margin-bottom: 25px;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    .card h2 {
      margin-top: 0;
      font-size: 1.25rem;
      margin-bottom: 16px;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .welcome-card {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .welcome-card img {
      border-radius: 50%;
      width: 80px;
      height: 80px;
      object-fit: cover;
    }

.grid-3 {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 20px;
}

    ul {
      padding-left: 20px;
    }

    a {
      text-decoration: none;
      color: #0d6efd;
    }

    a:hover {
      text-decoration: underline;
    }

    .section-title {
      font-weight: bold;
      margin-bottom: 10px;
    }

    .text-muted {
      color: #6c757d;
    }

    .overflow-y {
      max-height: 200px;
      overflow-y: auto;
    }

    .font-semibold {
      font-weight: 600;
    }

    .text-xl {
      font-size: 1.25rem;
    }

    .text-2xl {
      font-size: 1.5rem;
    }

    .text-green { color: #16a34a; }
    .text-blue { color: #2563eb; }
    .text-yellow { color: #d97706; }
    .text-purple { color: #7c3aed; }
    .text-teal { color: #0d9488; }

    .vital-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
  gap: 20px;
  margin-bottom: 15px;
}

.vital-card {
  padding: 15px;
  border-radius: 10px;
  color: white;
  text-align: center;
  box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

.vital-title {
  font-weight: bold;
  font-size: 14px;
  margin-bottom: 8px;
}

.vital-value {
  font-size: 24px;
  font-weight: bold;
}

/* Warna setiap kad */
.vital-card.bp { background-color: #ef4444; }     /* Red for Blood Pressure */
.vital-card.hr { background-color: #3b82f6; }     /* Blue for Heart Rate */
.vital-card.temp { background-color: #f59e0b; }   /* Amber for Temp */
.vital-card.rr { background-color: #10b981; }     /* Green for Resp. Rate */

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
  </style>
</head>
<body>
<main class="main-content">
<div class="content-container">

  <!-- Welcome -->
  <div class="card welcome-card">
    <div>
      <h1 class="text-2xl text-purple"><strong> <?= htmlspecialchars($patient['patientFullname']) ?></strong></h1>
      <p class="text-muted">ID: <span class="font-semibold"><?= htmlspecialchars($patient['patientID']) ?></span> | DOB: <span class="font-semibold"><?= htmlspecialchars($patient['patientDOB']) ?></span></p>
    </div>
    <div>
      <div class="avatar"><?= strtoupper(substr($patient['patientFullname'], 0, 2)) ?></div>
    </div>
  </div>

  <!-- Latest Vitals & Appointment -->
  <div class="card">
  <h2 class="text-green"><i class="fas fa-heartbeat"></i> Latest Vital Signs</h2>
  <?php if ($latestVital): ?>
    <div class="vital-grid">
      <div class="vital-card bp">
        <p class="vital-title">Blood Pressure</p>
        <p class="vital-value"><?= htmlspecialchars($latestVital['bloodPressure']) ?> mm Hg</p>
      </div>
      <div class="vital-card hr">
        <p class="vital-title">Heart Rate</p>
        <p class="vital-value"><?= htmlspecialchars($latestVital['heartRate']) ?> bpm</p>
      </div>
      <div class="vital-card temp">
        <p class="vital-title">Temperature</p>
        <p class="vital-value"><?= htmlspecialchars($latestVital['temperature']) ?> °C</p>
      </div>
      <div class="vital-card rr">
        <p class="vital-title">Respiratory Rate</p>
        <p class="vital-value"><?= htmlspecialchars($latestVital['respiratory']) ?> /min</p>
      </div>
    </div>
    <a href="patientmedhistory.php" class="text-green">View History</a>
  <?php else: ?>
    <p class="text-muted">No vital signs recorded yet.</p>
  <?php endif; ?>
</div>

<!-- Upcoming Appointment + Medication + Records -->
<div class="grid grid-3">
  <div class="card">
    <h2 class="text-blue"><i class="fas fa-calendar-check"></i> Upcoming Appointment</h2>
    <?php if ($upcoming): ?>
      <p class="font-semibold"><?= date("j F Y, g:i A", strtotime($upcoming['appDate'] . ' ' . $upcoming['appTime'])) ?></p>
      <p>Doctor: <span class="font-semibold"><?= htmlspecialchars($upcoming['docName']) ?></span></p>
      <a href="patientappointment.php?id=<?= $upcoming['appointmentID'] ?>" class="text-blue">View Details</a>
    <?php else: ?>
      <p class="text-muted">No upcoming appointments.</p>
    <?php endif; ?>
  </div>

  <div class="card">
    <h2 class="text-yellow"><i class="fas fa-pills"></i> Medication Reminder</h2>
    <?php if ($med): ?>
      <p class="text-muted mb-2">Last Prescription (<?= date("j M Y", strtotime($med['dateCreated'])) ?>):</p>
      <p><?= nl2br(htmlspecialchars($med['prescription'])) ?></p>
      <a href="patientmedhistory.php" class="text-yellow">View All Prescriptions</a>
    <?php else: ?>
      <p class="text-muted">No medication records found.</p>
    <?php endif; ?>
  </div>

  <div class="card">
    <h2 class="text-purple"><i class="fas fa-notes-medical"></i> Recent Medical Records</h2>
    <?php if ($recentRecords->num_rows > 0): ?>
      <ul class="overflow-y">
        <?php while($record = $recentRecords->fetch_assoc()): ?>
          <li>
            <p><span class="font-semibold"><?= date("j M Y", strtotime($record['dateCreated'])) ?></span> - Diagnosis: <?= htmlspecialchars($record['diagnosis']) ?></p>
          </li>
        <?php endwhile; ?>
      </ul>
      <a href="patientmedhistory.php" class="text-purple">View All Records</a>
    <?php else: ?>
      <p class="text-muted">No medical records found.</p>
    <?php endif; ?>
  </div>
</div>


  <!-- Health Tips -->
  <div class="card">
    <h2 class="text-teal"><i class="fas fa-bell"></i> Health Tips / Notifications</h2>
    <ul class="text-muted">
      <li>Remember to take your medication on time to stay healthy.</li>
      <li>Maintain a healthy lifestyle by eating balanced meals and exercising regularly.</li>
      <li>Stay hydrated by drinking plenty of water throughout the day.</li>
      <li>Get enough rest and sleep to help your body recover and stay strong.</li>
      <li>Schedule regular check-ups with your healthcare provider.</li>
    </ul>
  </div>

</main>
</body>
</html>
