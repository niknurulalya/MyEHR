<?php
include 'db.php';
include 'header/adminheader.php';

// Bila admin approve
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['requestID'])) {
    $requestID = $_POST['requestID'];
    $appointmentDate = $_POST['appointmentDate'] ?? null;

    $stmt = $conn->prepare("UPDATE appointment_request 
                            SET appointmentDate = ?, status = 'Approved'
                            WHERE requestID = ?");
    $stmt->bind_param("si", $appointmentDate, $requestID);
    $stmt->execute();

    echo "<script>alert('Appointment Approved'); window.location='adminviewrequest.php';</script>";
}

// Fetch all requests
$result = $conn->query("
    SELECT ar.*, p.patientFullname, d.docName AS specialistName
    FROM appointment_request ar
    JOIN patient p ON ar.patientID = p.patientID
    JOIN doctor d ON ar.docID = d.docID
    ORDER BY ar.requestDate DESC
");

$pending = [];
$approved = [];

while ($row = $result->fetch_assoc()) {
    // tapis ikut status dan appointmentDate
    if ($row['status'] === 'Pending') {
        if (!$row['appointmentDate'] || strtotime($row['appointmentDate']) >= time()) {
            $pending[] = $row;
        }
    } else {
        if (!$row['appointmentDate'] || strtotime($row['appointmentDate']) >= time()) {
            $approved[] = $row;
        }
    }
}


?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin - Appointment Requests</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f9fafb;
      padding: 30px;
      color: #333;
    }

    h2 {
      color: #2c3e50;
      border-bottom: 2px solid #0ea5e9;
      padding-bottom: 8px;
      margin-bottom: 20px;
      font-size: 26px;
      font-weight: bold;
    }

.tabs {
      display: flex;
      margin-bottom: 20px;
    }
    .tab-btn {
      padding: 10px 20px;
      border: 1px solid #ccc;
      cursor: pointer;
      background-color:rgb(198, 202, 202);
      margin-right: 5px;
    }
    .tab-btn.active {
      background-color:rgb(52, 145, 94);
      font-weight: bold;
      color: white
    }
    .tab-section {
      display: none;
      background: #fff;
      padding: 20px;
      border: 1px solid #ddd;
    }
    .tab-section.active {
      display: block;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
    }

    th, td {
      padding: 14px;
      text-align: left;
      border-bottom: 1px solid #e0e0e0;
    }

    th {
      background-color: #a076f7;
      color: white;
    }

    tr:hover {
      background-color: #f9f9f9;
    }

    input[type="datetime-local"] {
      padding: 8px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
    }

    .btn-submit {
      padding: 8px 16px;
      background: #16a34a;
      color: white;
      border: none;
      border-radius: 5px;
      font-size: 14px;
      cursor: pointer;
      margin-top: 5px;
      transition: background 0.3s ease;
    }

    .btn-submit:hover {
      background: #15803d;
    }

    .paragraph {
      margin-top: 10px;
      font-style: italic;
      color: #666;
    }

    .tab-content {
      display: none;
    }

    .tab-content.active {
      display: block;
    }
  </style>
</head>
<body>
 <!-- Main Content -->
    <main class="main-content">

<!-- Dashboard Content -->
      <div class="content-container">
  <h2>📅 Appointment Requests (Specialist)</h2>

  <div class="tabs">
    <button class="tab-btn active" onclick="showTab('pending')">⏳ Pending</button>
    <button class="tab-btn" onclick="showTab('approved')">✅ Approved</button>
  </div>

  <div id="pending" class="tab-content active">
    <?php if (count($pending) === 0): ?>
      <p class="paragraph">No pending requests.</p>
    <?php else: ?>
      <table>
        <thead>
          <tr>
            <th>Patient</th>
            <th>Specialist</th>
            <th>Request Date</th>
            <th>Follow-up</th>
            <th>Appointment Date</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($pending as $row): ?>
            <tr>
              <td><?= htmlspecialchars($row['patientFullname']) ?></td>
              <td><?= htmlspecialchars($row['specialistName']) ?></td>
              <td><?= date('d M Y H:i', strtotime($row['requestDate'])) ?></td>
              <td><?= $row['followUpSuggestion'] ? htmlspecialchars($row['followUpSuggestion']) : '-' ?></td>
              <td>
                <form method="POST">
                  <input type="datetime-local" name="appointmentDate">
                  <input type="hidden" name="requestID" value="<?= $row['requestID'] ?>">
                  <button type="submit" class="btn-submit">Approve</button>
                </form>
              </td>
              <td>⏳ Waiting</td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>

  <div id="approved" class="tab-content">
    <?php if (count($approved) === 0): ?>
      <p class="paragraph">No approved appointments.</p>
    <?php else: ?>
      <table>
        <thead>
          <tr>
            <th>Patient</th>
            <th>Specialist</th>
            <th>Request Date</th>
            <th>Follow-up</th>
            <th>Appointment Date</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($approved as $row): ?>
            <tr>
              <td><?= htmlspecialchars($row['patientFullname']) ?></td>
              <td><?= htmlspecialchars($row['specialistName']) ?></td>
              <td><?= date('d M Y H:i', strtotime($row['requestDate'])) ?></td>
              <td><?= $row['followUpSuggestion'] ? htmlspecialchars($row['followUpSuggestion']) : '-' ?></td>
              <td>
                <?= $row['appointmentDate'] ? date('d M Y H:i', strtotime($row['appointmentDate'])) : '<em>Not Set</em>' ?>
              </td>
              <td>✅ Approved</td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>

  <script>
    function showTab(tab) {
      document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
      document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));

      document.querySelector(`.tab-btn[onclick="showTab('${tab}')"]`).classList.add('active');
      document.getElementById(tab).classList.add('active');
    }
  </script>

</body>
</html>
