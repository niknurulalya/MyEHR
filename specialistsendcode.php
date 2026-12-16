<?php
include 'db.php';
include 'header/specialistheader.php';

if (!isset($_SESSION['docID'])) {
    header("Location: login.php");
    exit();
}

$docID = $_SESSION['docID'];
$docName = $_SESSION['docName'];
$today = date('Y-m-d');

$message = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $patientID = $_POST['patientID'];
    $roomID = $_POST['roomID']; 

    // Cari appointment yang sah
    $stmt = $conn->prepare("
        SELECT appointmentID FROM appointment 
        WHERE patientID = ? AND docID = ? AND mode = 'Online' 
          AND appDate >= ? AND status = 'Scheduled' LIMIT 1
    ");
    $stmt->bind_param("sss", $patientID, $docID, $today);
    $stmt->execute();
    $stmt->bind_result($appointmentID);
    $stmt->fetch();
    $stmt->close();

    if ($appointmentID) {
        // Semak jika sudah wujud
        $check = $conn->prepare("SELECT telehealthID FROM telehealth WHERE appointmentID = ?");
        $check->bind_param("i", $appointmentID);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = "⚠️ This telehealth link has already been sent.";
        } else {
            // Simpan roomID manual
            $insert = $conn->prepare("
                INSERT INTO telehealth (appointmentID, docID, patientID, roomID, startTime) 
                VALUES (?, ?, ?, ?, NOW())
            ");
            $insert->bind_param("isss", $appointmentID, $docID, $patientID, $roomID);
            $insert->execute();
            $message = "✅ Telehealth link successfully sent!";
        }

        $check->close();
    } else {
        $message = "⚠️ No upcoming online appointment found for this patient.";
    }
}

// Dropdown pesakit
$sql = $conn->prepare("
    SELECT DISTINCT p.patientID, p.patientFullname 
    FROM appointment a 
    JOIN patient p ON a.patientID = p.patientID 
    WHERE a.docID = ? 
      AND a.mode = 'Online' 
      AND a.appDate >= ? 
      AND a.status = 'Scheduled'
");
$sql->bind_param("ss", $docID, $today);
$sql->execute();
$patientsResult = $sql->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Create Meeting</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f3f4f6;
      padding: 40px;
    }
    .container {
      max-width: 600px;
      margin: auto;
      background: #fff;
      padding: 50px 40px;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }

    h3 {
      margin-bottom: 24px;
      color: #2c3e50;
      text-align: center;
      font-weight: 600;
      font-size: 1.5rem;
    }

    label {
      display: block;
      margin-bottom: 6px;
      font-weight: 600;
      color: #34495e;
      font-size: 0.95rem;
    }

    select, input[type="text"] {
      width: 100%;
      padding: 12px 14px;
      margin-bottom: 20px;
      border: 1.8px solid #bdc3c7;
      border-radius: 8px;
      font-size: 1rem;
      color: #2c3e50;
      transition: border-color 0.3s ease;
    }

    select:focus, input[type="text"]:focus {
      border-color: #2980b9;
      outline: none;
      box-shadow: 0 0 8px rgba(41, 128, 185, 0.3);
    }

    .btn-submit {
      width: 100%;
      padding: 14px 0;
      background-color: #2563eb;
      border: none;
      border-radius: 8px;
      color: #fff;
      font-size: 1.1rem;
      font-weight: 700;
      cursor: pointer;
      transition: background-color 0.3s ease;
      box-shadow: 0 4px 12px rgba(41, 128, 185, 0.4);
    }

    .btn-submit:hover {
      background-color: #1d4ed8;
      box-shadow: 0 6px 16px rgba(31, 97, 141, 0.5);
    }

    .message-box {
      margin-top: 20px;
      padding: 15px;
      background: #e6f7ff;
      border-left: 5px solid #2980b9;
      font-size: 1rem;
      color: #2c3e50;
    }

    .main-content {
      padding: 80px;
    }
  </style>
</head>
<body>
  <main class="main-content">
    <div class="container">
      <h3>Send Telehealth Meeting Link</h3>
      
      <?php if (!empty($message)): ?>
        <div class="message-box"><?= htmlspecialchars($message) ?></div>
      <?php endif; ?>

      <form method="POST">
        <label for="patientID">Patient:</label>
        <select name="patientID" id="patientID" required>
          <option value="" disabled selected>-- Select Patient --</option>
          <?php while ($p = $patientsResult->fetch_assoc()): ?>
            <option value="<?= htmlspecialchars($p['patientID']) ?>">
              <?= htmlspecialchars($p['patientFullname']) ?>
            </option>
          <?php endwhile; ?>
        </select>

        <label for="roomID">Meeting ID:</label>
        <input type="text" name="roomID" id="roomID" required placeholder="Paste Meeting ID here" />

        <button type="submit" class="btn-submit">Send Link</button>
      </form>
    </div>
  </main>
</body>
</html>
