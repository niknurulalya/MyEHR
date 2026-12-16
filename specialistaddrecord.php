<?php 
include 'db.php';
include 'header/specialistheader.php';


$docID = $_SESSION['docID']; 
$today = date('Y-m-d');

// Senarai pesakit untuk konsultasi fizikal (mode = Offline)
$patients = $conn->prepare("SELECT DISTINCT p.patientID, p.patientFullname 
    FROM appointment a 
    JOIN patient p ON a.patientID = p.patientID 
    WHERE a.docID = ? 
      AND a.mode = 'Physical' 
      AND a.appDate = ?
      AND a.status = 'Scheduled'");
$patients->bind_param("ss", $docID, $today);
$patients->execute();
$result = $patients->get_result();

// Bila doktor hantar borang
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $diagnosis = $_POST['diagnosis'] ?? '';
    $prescription = $_POST['prescription'] ?? '';
    $treatmentPlan = $_POST['treatmentPlan'] ?? '';
    $allergies = $_POST['allergies'] ?? '';
    $notes = $_POST['notes'] ?? '';
    $patientID = $_POST['patientID'] ?? '';
    $referDocID = $_POST['docID'] ?? '';

    $stmt = $conn->prepare("INSERT INTO record (patientID, docID, diagnosis, prescription, treatmentPlan, allergies, notes, dateCreated)
                            VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("sssssss", $patientID, $docID, $diagnosis, $prescription, $treatmentPlan, $allergies, $notes);
    $stmt->execute();
    $recordID = $conn->insert_id;
    $stmt->close();

// Masukkan ke jadual recommendation hanya jika doktor pilih specialist
if (!empty($referDocID)) {
    $status = "Pending";
    $rec = $conn->prepare("INSERT INTO recommendation (recordID, patientID, docID, status, requestDate)
                           VALUES (?, ?, ?, ?, NOW())");
    $rec->bind_param("isss", $recordID, $patientID, $referDocID, $status);
    $rec->execute();
    $rec->close();
}

    echo "<script>alert('Physical consultation record saved successfully');</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Doctor Physical Consultation</title>
  <style>
    body {
      
      padding: 30px;
      background-color: #f0f4f8;
    }

    .form-container {
      max-width: 700px;
      margin: 0 auto;
      background-color: #fff;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      color: #0369a1;
      font-size: 26px;
      margin-left: 15px;
      color: #374151;
      font-weight: bold;
    }

    .input-group {
      margin-bottom: 15px;
    }

    label {
      font-weight: bold;
      display: block;
      margin-bottom: 5px;
    }

    input[type="text"],
    textarea,
    select {
      width: 100%;
      padding: 10px;
      border-radius: 6px;
      border: 1px solid #ccc;
    }

    .buttonz {
      width: 100%;
      padding: 10px;
      background-color: #2563eb;
      color: white;
      font-weight: bold;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }

    .buttonz:hover {
      background-color:#1d4ed8;
    }
  </style>
</head>
<body>
      <main class="main-content">
    <div class="content-container">
  <div class="form-container">
    <h2>Physical Consultation Record</h2>
    <form method="POST" autocomplete="off">
<br>
      <div class="input-group">
        <label>Select Patient</label>
        <select name="patientID" required>
          <option value="">-- Choose Patient --</option>
          <?php while ($p = $result->fetch_assoc()): ?>
              <option value="<?= htmlspecialchars($p['patientID']) ?>">
                  <?= htmlspecialchars($p['patientFullname']) ?> (ID: <?= htmlspecialchars($p['patientID']) ?>)
              </option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="input-group">
        <label>Diagnosis</label>
        <textarea name="diagnosis" rows="3" required></textarea>
      </div>

      <div class="input-group">
        <label>Prescription</label>
        <textarea name="prescription" rows="3" required></textarea>
      </div>

      <div class="input-group">
        <label>Treatment Plan</label>
        <textarea name="treatmentPlan" rows="2"></textarea>
      </div>

      <div class="input-group">
        <label>Allergies</label>
        <textarea name="allergies" rows="2"></textarea>
      </div>

      <div class="input-group">
        <label>Notes</label>
        <textarea name="notes" rows="3"></textarea>
      </div>

<div class="input-group">
  <label>Refer to Specialist</label>
  <select name="docID">
    <option value="">-- Choose Specialist --</option>
    <?php
    $getSpecialist = $conn->query("SELECT docID, docName, specialization FROM doctor WHERE roles = 'Specialist'");
    while ($s = $getSpecialist->fetch_assoc()):
    ?>
      <option value="<?= htmlspecialchars($s['docID']) ?>">
        <?= htmlspecialchars($s['docName']) ?> (<?= htmlspecialchars($s['specialization']) ?>)
      </option>
    <?php endwhile; ?>
  </select>
</div>


      <button class="buttonz" type="submit">Save Record</button>
    </form>
  </div>
</body>
</html>
