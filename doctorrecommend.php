<?php
include 'db.php';
include 'header/doctorheader.php';

$docID = $_SESSION['docID'];

$now = new DateTime();

$query = $conn->prepare("
    SELECT r.*, p.patientFullname, s.docName AS specialistName, rec.diagnosis
    FROM recommendation r
    JOIN record rec ON rec.recordID = r.recordID
    JOIN patient p ON r.patientID = p.patientID
    JOIN doctor s ON r.docID = s.docID
    WHERE rec.docID = ?
    ORDER BY r.requestDate DESC
");
$query->bind_param("s", $docID);
$query->execute();
$result = $query->get_result();

$pending = [];
$replied = [];

while ($row = $result->fetch_assoc()) {
    if ($row['status'] === 'Pending') {
        $pending[] = $row;
    } else {
        $replyDate = new DateTime($row['replyDate']);
        $interval = $now->diff($replyDate);
        if ($interval->days <= 3) {
            $replied[] = $row;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Specialist Recommendations</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f0f4f8;
      margin: 0;
      padding: 20px;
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
    
    h2 {
      font-size: 28px;
      margin-bottom: 25px;
      color: #1e293b;
      border-left: 6px solid #0ea5e9;
      padding-left: 12px;
    }

    .tab-buttons {
      display: flex;
      gap: 10px;
      margin-bottom: 20px;
    }

    .tab-btn {
      padding: 10px 20px;
      background-color: #e2e8f0;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-weight: 600;
      color: #1e293b;
      transition: background-color 0.3s;
    }

    .tab-btn.active {
      background-color: #0ea5e9;
      color: white;
    }

    .tab-content {
      display: none;
    }

    .tab-content.active {
      display: block;
    }

    .card {
      background:rgb(233, 233, 233);
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
      margin-bottom: 20px;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    }

    .card strong {
      color: #1f2937;
    }

    .status-pending {
      color: #f97316;
      font-weight: bold;
    }

    .status-replied {
      color: #10b981;
      font-weight: bold;
    }

    .no-data {
      color: #64748b;
      font-style: italic;
    }

    @media (max-width: 768px) {
      .tab-buttons {
        flex-direction: column;
        gap: 8px;
      }
    }
  </style>
</head>
<body>
  <main class="main-content">
    <div class="content-container">
      <div class="header">
        <div class="icon">🩺</div>
        <h1> Specialist Recommendation Requests</h1>
      </div>


<div class="tab-buttons">
  <button class="tab-btn active" onclick="showTab('pending')">Pending</button>
  <button class="tab-btn" onclick="showTab('replied')">Replied (≤ 3 days)</button>
</div>

<!-- Pending -->
<div id="pending" class="tab-content active">
  <?php if (count($pending) === 0): ?>
    <p class="no-data">No pending recommendations.</p>
  <?php else: ?>
    <?php foreach ($pending as $row): ?>
      <div class="card">
        <strong>Patient:</strong> <?= htmlspecialchars($row['patientFullname']) ?><br>
        <strong>Specialist:</strong> Dr. <?= htmlspecialchars($row['specialistName']) ?><br>
        <strong>Diagnosis:</strong> <?= nl2br(htmlspecialchars($row['diagnosis'])) ?><br>
        <strong>Status:</strong> <span class="status-pending">Pending</span><br>
        <strong>Requested:</strong> <?= date('d M Y H:i', strtotime($row['requestDate'])) ?>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

<!-- Replied -->
<div id="replied" class="tab-content">
  <?php if (count($replied) === 0): ?>
    <p class="no-data">No recent replies in the last 3 days.</p>
  <?php else: ?>
    <?php foreach ($replied as $row): ?>
      <div class="card">
        <strong>Patient:</strong> <?= htmlspecialchars($row['patientFullname']) ?><br>
        <strong>Specialist:</strong> Dr. <?= htmlspecialchars($row['specialistName']) ?><br>
        <strong>Diagnosis:</strong> <?= nl2br(htmlspecialchars($row['diagnosis'])) ?><br>
        <strong>Status:</strong> <span class="status-replied">Replied</span><br><br>
        <strong>Recommendation:</strong><br>
        <?= nl2br(htmlspecialchars($row['recommendation'])) ?><br><br>
        <strong>Replied On:</strong> <?= date('d M Y H:i', strtotime($row['replyDate'])) ?><br>
        <strong>Requested:</strong> <?= date('d M Y H:i', strtotime($row['requestDate'])) ?>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

<script>
  function showTab(id) {
    document.querySelectorAll('.tab-content').forEach(tab => tab.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
    document.getElementById(id).classList.add('active');
    event.target.classList.add('active');
  }
</script>

</body>
</html>
