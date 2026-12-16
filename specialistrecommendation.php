<?php
include 'db.php';
include 'header/specialistheader.php';

$docID = $_SESSION['docID'];

// Dapatkan permintaan belum dibalas
$query = $conn->prepare("
    SELECT r.*, p.patientFullname, d.docName AS fromDoctor, rec.*
    FROM recommendation r
    JOIN patient p ON r.patientID = p.patientID
    JOIN doctor d ON r.docID = d.docID
    JOIN record rec ON rec.recordID = r.recordID
    WHERE r.docID = ? AND r.status = 'Pending'
    ORDER BY r.requestDate DESC
");
$query->bind_param("s", $docID);
$query->execute();
$result = $query->get_result();

// Bila pakar submit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['recID'])) {
    $recID = $_POST['recID'];
    $recommendation = $_POST['recommendation'];
    $recordID = $_POST['recordID'];
    $patientID = $_POST['patientID'];
    $followUpSuggestion = $_POST['followUpSuggestion'] ?? null;

    // Update recommendation table
    $stmt = $conn->prepare("UPDATE recommendation 
                            SET recommendation = ?, replyDate = NOW(), status = 'Replied'
                            WHERE recID = ?");
    $stmt->bind_param("si", $recommendation, $recID);
    $stmt->execute();
    $stmt->close();

    // Insert into appointment_request table
    $insertReq = $conn->prepare("INSERT INTO appointment_request 
                                 (recordID, patientID, docID, followUpSuggestion)
                                 VALUES (?, ?, ?, ?)");
    $insertReq->bind_param("ssss", $recordID, $patientID, $docID, $followUpSuggestion);
    $insertReq->execute();
    $insertReq->close();

    echo "<script>alert('Recommendation & follow-up request submitted to admin.'); window.location='specialistrecommendation.php';</script>";
}
// Ambil appointment yang sudah diluluskan
$approved = $conn->prepare("
    SELECT ar.*, p.patientFullname
    FROM appointment_request ar
    JOIN patient p ON ar.patientID = p.patientID
    WHERE ar.docID = ? AND ar.status = 'Approved'
    ORDER BY ar.appointmentDate ASC
");
$approved->bind_param("s", $docID);
$approved->execute();
$appResult = $approved->get_result();

?>
<!DOCTYPE html>
<html>
<head>
  <title>Specialist Recommendation</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f4f8fb;
      padding: 30px;
      color: #333;
    }
.content-container {
      background-color: #fff;
      border-radius: 8px;
      padding: 30px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}



    h2 {
      font-size: 22px;
      color: #2c3e50;
      margin-bottom: 25px;
      border-left: 6px solid #3498db;
      padding-left: 15px;
    }

    .card {
      background: #fff;
      padding: 25px 30px;
      border-radius: 10px;
      border: 1px solid #e0e0e0;
      box-shadow: 0 6px 15px rgba(0,0,0,0.06);
      margin-bottom: 30px;
    }

    .card strong {
      color: #2d3748;
    }

    .paragraph {
      font-style: italic;
      color: #666;
      padding-left: 10px;
    }

    label {
      display: block;
      font-weight: 600;
      margin-top: 15px;
      margin-bottom: 5px;
    }

    textarea, input[type="text"] {
      width: 100%;
      padding: 12px 14px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
      margin-top: 4px;
      box-sizing: border-box;
      transition: border-color 0.3s;
    }

    textarea:focus, input:focus {
      outline: none;
      border-color: #3498db;
    }

    .btn-submit {
      margin-top: 20px;
      background-color: #3498db;
      color: white;
      padding: 12px 24px;
      border: none;
      border-radius: 6px;
      font-size: 15px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .btn-submit:hover {
      background-color: #2980b9;
    }

    /* Table styling */
    .appointment-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
      background-color: #fff;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    .appointment-table th, .appointment-table td {
      padding: 14px 16px;
      border-bottom: 1px solid #eee;
      text-align: left;
    }

    .appointment-table th {
      background-color: #00bfa6;
      color:rgb(255, 255, 255);
      font-weight: 600;
    }

    .appointment-table tr:hover {
      background-color: #f9fafb;
    }

    @media (max-width: 768px) {
      .appointment-table, .appointment-table thead, .appointment-table tbody, .appointment-table th, .appointment-table td, .appointment-table tr {
        display: block;
      }

      .appointment-table tr {
        margin-bottom: 15px;
      }

      .appointment-table td {
        padding: 10px;
        text-align: right;
        position: relative;
        background-color: #00bfa6;
      }

      .appointment-table td::before {
        content: attr(data-label);
        position: absolute;
        left: 10px;
        text-align: left;
        font-weight: bold;
      }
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
  </style>
</head>

<body>
  <main class="main-content">
    
    <div class="content-container">
      <div class="header">
        <div class="icon">🩺</div>
        <h1>Specialist Recommendation Requests</h1>
      </div>
  <?php if ($result->num_rows === 0): ?>
    <p class="paragraph">No pending requests.</p>
  <?php else: ?>
    <?php while ($row = $result->fetch_assoc()): ?>
      <div class="card">
        <strong>👤 Patient:</strong> <?= htmlspecialchars($row['patientFullname']) ?><br>
        <strong>🩻 Referred by:</strong> Dr. <?= htmlspecialchars($row['fromDoctor']) ?><br>
        <strong>🗓️ Date:</strong> <?= date('d M Y H:i', strtotime($row['requestDate'])) ?><br><br>

        <strong><u>Diagnosis:</u></strong><br><?= nl2br(htmlspecialchars($row['diagnosis'])) ?><br><br>
        <strong><u>Notes from Doctor:</u></strong><br><?= nl2br(htmlspecialchars($row['notes'])) ?><br><br>

        <form method="POST">
          <label>📝 Specialist Recommendation:</label>
          <textarea name="recommendation" rows="4" required></textarea>

          <label>📅 Follow-up Suggestion (Optional):</label>
          <input type="text" name="followUpSuggestion" placeholder="e.g. Appointment on 12 July at 10am">

          <input type="hidden" name="recID" value="<?= $row['recID'] ?>">
          <input type="hidden" name="recordID" value="<?= $row['recordID'] ?>">
          <input type="hidden" name="patientID" value="<?= $row['patientID'] ?>">

          <button type="submit" class="btn-submit">Send Recommendation & Request Follow-up</button>
        </form>
      </div>
    <?php endwhile; ?>
  <?php endif; ?>

  <br>
  <h2>📋 Upcoming Approved Appointments</h2>

  <?php if ($appResult->num_rows === 0): ?>
    <p class="paragraph">No approved appointments yet.</p>
  <?php else: ?>
    <table class="appointment-table">
      <thead>
        <tr>
          <th>Patient Name</th>
          <th>Appointment Date</th>
          <th>Requested On</th>
          <th>Follow-up Suggestion</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $appResult->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($row['patientFullname']) ?></td>
            <td><?= date('d M Y H:i', strtotime($row['appointmentDate'])) ?></td>
            <td><?= date('d M Y H:i', strtotime($row['requestDate'])) ?></td>
            <td><?= $row['followUpSuggestion'] ? htmlspecialchars($row['followUpSuggestion']) : '-' ?></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  <?php endif; ?>
    </div>
</main>
</body>
</html>

