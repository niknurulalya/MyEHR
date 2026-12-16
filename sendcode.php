<?php
include 'db.php';
include 'header/doctorheader.php';

$docID = $_SESSION['docID'];
$docName = $_SESSION['docName'];
$createdRoomID = '';

// ✅ GET patients with upcoming appointment and no meeting yet
$patients = $conn->prepare("  
    SELECT DISTINCT p.patientID, p.patientFullname 
    FROM appointment a
    JOIN patient p ON a.patientID = p.patientID 
    WHERE a.docID = ? 
      AND DATE(a.appTime) >= CURDATE()
      AND NOT EXISTS (
          SELECT 1 FROM telehealth t 
          WHERE t.appointmentID = a.appointmentID
      )
    ORDER BY a.appTime ASC
");
$patients->bind_param("i", $docID);
$patients->execute();
$patientsResult = $patients->get_result();

// ✅ HANDLE form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patientID = $_POST['patientID'];
    $roomID = $_POST['roomID'];
    $startTime = date("Y-m-d H:i:s");

    $stmtApp = $conn->prepare("  
        SELECT appointmentID 
        FROM appointment 
        WHERE docID = ? AND patientID = ? AND DATE(appTime) >= CURDATE()
        ORDER BY appTime ASC LIMIT 1
    ");
    $stmtApp->bind_param("is", $docID, $patientID);
    $stmtApp->execute();
    $resultApp = $stmtApp->get_result();

    if ($resultApp->num_rows > 0) {
        $row = $resultApp->fetch_assoc();
        $appointmentID = $row['appointmentID'];

        // Check if room ID already used
        $check = $conn->prepare("SELECT * FROM telehealth WHERE roomID = ?");
        $check->bind_param("s", $roomID);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows == 0) {
            $stmt = $conn->prepare("  
                INSERT INTO telehealth (appointmentID, docID, patientID, roomID, startTime) 
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->bind_param("issss", $appointmentID, $docID, $patientID, $roomID, $startTime);
            if ($stmt->execute()) {
                $createdRoomID = $roomID;
            } else {
                echo "<script>alert('❌ Error saving meeting.');</script>";
            }
            $stmt->close();
        } else {
            echo "<script>alert('⚠️ Room ID already used. Try another.');</script>";
        }

        $check->close();
    } else {
        echo "<script>alert('❌ No upcoming appointment found for selected patient.');</script>";
    }

    $stmtApp->close();
}

$conn->close();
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
      background-color: #2980b9;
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
      background-color:rgb(122, 19, 136);
      box-shadow: 0 6px 16px rgba(31, 97, 141, 0.5);
    }

    .message-box {
      margin-top: 20px;
      padding: 15px;
      background: #e6f7ff;
      border-left: 5px solid #2980b9;
      font-size: 1rem;
    }

    .main-content{
      padding: 80px;
    }
  </style>
</head>
<body>
  <main class="main-content">
  <div class="container">
    <h3>Send Telehealth Link to Patient</h3>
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

      <label for="roomID">Meeting Link (Room ID):</label>
      <input type="text" name="roomID" id="roomID" required placeholder="Enter or generate a room ID" />

      <button type="submit" class="btn-submit">Create & Send Link</button>
    </form>

    <?php if (!empty($createdRoomID)): ?>
      <div class="message-box">
        ✅ <strong>Meeting Created!</strong><br>
      </div>
    <?php endif; ?>
  </div>
</main>
</body>
</html>
