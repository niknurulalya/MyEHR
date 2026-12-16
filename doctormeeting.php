<?php 
include 'db.php';
session_start();

if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['Doctor', 'Specialist'])) {
    header("Location: login.php");
    exit();
}

$docID = $_SESSION['docID']; 

$today = date('Y-m-d');

$patients = $conn->prepare("    SELECT DISTINCT p.patientID, p.patientFullname 
    FROM appointment a 
    JOIN patient p ON a.patientID = p.patientID 
    WHERE a.docID = ? 
      AND a.mode = 'Online' 
      AND a.appDate >= ? 
      AND a.status = 'Scheduled'");
$patients->bind_param("ss", $docID, $today);
$patients->execute();
$result = $patients->get_result();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $diagnosis = $_POST['diagnosis'] ?? '';
    $prescription = $_POST['prescription'] ?? '';
    $treatmentPlan = $_POST['treatmentPlan'] ?? '';
    $allergies = $_POST['allergies'] ?? '';
    $notes = $_POST['notes'] ?? '';
    $patientID = $_POST['patientID'] ?? '';

    $stmt = $conn->prepare("INSERT INTO record (patientID, docID, diagnosis, prescription, treatmentPlan, allergies, notes, dateCreated)
                            VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("sssssss", $patientID, $docID, $diagnosis, $prescription, $treatmentPlan, $allergies, $notes);
    $stmt->execute();
    $stmt->close();

    // Selepas INSERT ke dalam `record`...
    $recordID = $conn->insert_id; // ambil ID rekod yang baru dimasukkan

    $docID = $_POST['docID'] ?? '';

$status = "Pending";
$saveRec = $conn->prepare("INSERT INTO recommendation (recordID, patientID, docID, status, requestDate)
                           VALUES (?, ?, ?, ?, NOW())");
$saveRec->bind_param("isss", $recordID, $patientID, $docID, $status);

    $saveRec->execute();
    $saveRec->close();

    echo "<script>alert('Record saved successfully');</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Doctor Video Meeting</title>
  <script src="https://cdn.jsdelivr.net/npm/peerjs@1.5.4/dist/peerjs.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <script src="js/room.js" defer></script>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
      background-color:rgb(105, 230, 192);
    }

    .container {
      display: flex;
      flex-direction: column;
      gap: 20px;
      padding: 30px;
    }

    @media(min-width: 1024px) {
      .container {
        flex-direction: row;
        height: 100vh;
      }
    }

    .video-section, .form-section {
      background-color: white;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      padding: 20px;
    }

    .video-section {
      flex: 2;
    }

    .form-section {
      flex: 1;
      overflow-y: auto;
      max-height: 100vh;
    }

    h2 {
      font-weight: bold;
      font-size: 2.25rem;
      margin-bottom: 1rem;
      text-align: center;
      color: #0369a1;
    }

    .input-group {
      margin-bottom: 15px;
    }

    label {
      display: block;
      font-weight: 600;
      margin-bottom: 5px;
      color: #333;
    }

    input[type="text"],
    textarea,
    select {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
    }

    textarea {
      resize: vertical;
    }

    button {
      width: 100%;
      padding: 10px;
      background-color:rgb(195, 44, 255);
      color: white;
      font-weight: bold;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }

    button:hover {
      background-color:rgb(9, 235, 174);
    }

    .peer-id {
      font-size: 14px;
      margin-bottom: 10px;
    }

    .video-wrapper {
      position: relative;
      width: 100%;
      padding-top: 56.25%;
      border: 1px solid #ccc;
      border-radius: 8px;
      overflow: hidden;
    }

    #remote-video,
    #local-video {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    #local-video {
      width: 25%;
      height: auto;
      bottom: 10px;
      right: 10px;
      border: 2px solid #fff;
      position: absolute;
      z-index: 2;
      border-radius: 8px;
      box-shadow: 0 0 6px rgba(0,0,0,0.3);
    }

  .video-controls {
  position: absolute;
  bottom: 20px;
  left: 50%;
  transform: translateX(-50%);
  display: flex;
  gap: 20px;
  z-index: 10;
}

.video-controls button {
  background-color: rgba(0, 0, 0, 0.6);
  border: none;
  color: #fff;
  padding: 12px 14px;
  border-radius: 50%;
  font-size: 18px;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

.video-controls button:hover {
  background-color: rgba(0, 0, 0, 0.9);
}

#end-call {
  background-color: #dc2626;
}

#end-call:hover {
  background-color: #b91c1c;
}


  </style>
</head>
<body>

<div class="container">

  <!-- VIDEO SECTION -->
  <div class="video-section">
    <h2>MyEHR Video Call</h2>
 <div class="peer-id">
      <strong>COPY THIS MEETING ID:</strong> <span id="my-peer-id">Loading...</span>
    </div>
    <p> You need to paste a new Meeting ID to patient IF you refresh the tab window (The Room ID will change)</p>


<div class="video-wrapper">
  <video id="remote-video" autoplay playsinline></video>
  <video id="local-video" autoplay muted playsinline></video>
  <div class="video-controls">
    <button id="toggle-mic" title="Toggle Mic"><i class="fas fa-microphone"></i></button>
    <button id="toggle-camera" title="Toggle Camera"><i class="fas fa-video"></i></button>
    <button id="end-call" title="End Call"><i class="fas fa-phone-slash"></i></button>
  </div>
</div>
  </div>


  <!-- FORM SECTION -->
  <div class="form-section">
    <h2>Consultation Record</h2>
    <form method="POST" autocomplete="off">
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

      <!-- SELECT SPECIALIST -->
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
<p><strong>⚠️ FINISH THE CONSULTATION FIRST BEFORE SAVE THE PATIENT RECORD </strong></p>
      <button type="submit">Save Record</button>
    </form>
  </div>
</div>

</body>
</html>
