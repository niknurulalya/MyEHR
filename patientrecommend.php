<?php
include 'header/patientheader.php'; 
include 'db.php';

$patientID = $_SESSION['patientID'];

$sql = "
SELECT r.*, d.docName, ar.followUpSuggestion 
FROM recommendation r
JOIN doctor d ON r.docID = d.docID
LEFT JOIN appointment_request ar 
  ON r.recordID = ar.recordID 
  AND r.patientID = ar.patientID 
  AND r.docID = ar.docID
WHERE r.patientID = ? 
ORDER BY r.requestDate DESC
";


$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $patientID);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Recommendations</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f3f4f6;
      margin: 0;
      padding: 0;
    }

    .main-content {
      margin-left: 250px;
      margin-top: 70px;
      padding: 40px;
    }

    h1 {
      font-size: 28px;
      font-weight: bold;
      margin-bottom: 24px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    th, td {
      padding: 12px 16px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }

    th {
      background-color:#a076f7;
      color: rgb(251, 253, 252);
      font-size: 14px;
      text-transform: uppercase;
    }

    tr:hover {
      background-color: #f9f9f9;
    }



    .status-pending {
      color: orange;
      font-weight: bold;
    }

    .status-replied {
      color: green;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <div class="main-content">
    <h1>Specialist Recommendations</h1>
    <table>
    <thead>
  <tr>
    <th>Doctor</th>
    <th>Recommendation</th>
    <th>Follow-Up</th>        
    <th>Reply Date</th>
    <th>Status</th>
  </tr>
</thead>
<tbody>
  <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?= htmlspecialchars($row['docName']) ?></td>
      <td>
        <?= $row['status'] === 'Replied' ? nl2br(htmlspecialchars($row['recommendation'])) : '<em>Awaiting reply</em>' ?>
      </td>
      <td>
        <?= $row['followUpSuggestion'] ? htmlspecialchars($row['followUpSuggestion']) : '-' ?>
      </td>
      <td>
        <?= $row['replyDate'] ? date("d M Y, H:i", strtotime($row['replyDate'])) : '-' ?>
      </td>
            <td class="status-<?= strtolower($row['status']) ?>">
        <?= $row['status'] ?>
      </td>
    </tr>
  <?php endwhile; ?>
</tbody>

    </table>
  </div>
</body>
</html>
