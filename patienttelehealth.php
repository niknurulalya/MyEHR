<?php 
include 'header/patientheader.php'; 
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>MyEHR Patient</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<style>
 /* Layout */
.main-content {
  margin-left: 250px;
  margin-top: 70px;
  padding: 30px;
  background-color: #f3f4f6;
  min-height: 100vh;
}

.content-container {
  background: #fff;
  padding: 30px;
  border-radius: 10px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.page-title {
  font-size: 28px;
  font-weight: bold;
  margin-bottom: 20px;
  color: #2c3e50;
}

/* Table */
.appointment-table {
  width: 100%;
  border-collapse: collapse;
  border-radius: 8px;
  overflow: hidden;
  box-shadow: 0 0 8px rgba(0,0,0,0.1);
}

.appointment-table thead {
  background-color: #a076f7;
  color: #fff;
}

.appointment-table th,
.appointment-table td {
  padding: 14px 18px;
  text-align: left;
}

.appointment-table tbody tr:nth-child(even) {
  background-color: #f9f9f9;
}

.appointment-table tbody tr:hover {
  background-color: #e0f7fa;
  transition: 0.3s;
}

.appointment-table td {
  color: #333;
}

.join-link {
  color: #10b981;
  font-weight: bold;
  text-decoration: none;
}

.join-link:hover {
  text-decoration: underline;
}

.request-btn {
  background-color: #3b82f6;
  color: white;
  border: none;
  padding: 6px 12px;
  border-radius: 6px;
  cursor: pointer;
  font-size: 14px;
}

.request-btn:hover {
  background-color: #2563eb;
}

.pending-status {
  color: #d97706;
  font-weight: bold;
}
</style>
<main class="main-content">
  <div class="content-container">

    <h1 class="page-title">My Teleheatlh Request</h1>

    <?php if (isset($_SESSION['message'])): ?>
        <div class="success-message"><?= $_SESSION['message']; unset($_SESSION['message']); ?></div>
    <?php endif; ?>
    <?php if (isset($_SESSION['error'])): ?>
        <div class="error-message"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <table class="appointment-table">
      <thead>
        <tr>
          <th>Date</th>
          <th>Time</th>
          <th>Doctor</th>
          <th>Mode</th>
          <th>Status</th>
          <th>Telehealth Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $patientID = $_SESSION['patientID']; 
        $sql = "
          SELECT a.*, d.docName, t.roomID, a.telehealth_requested, a.telehealth_status 
          FROM appointment a 
          JOIN doctor d ON a.docID = d.docID 
          LEFT JOIN telehealth t ON a.appointmentID = t.appointmentID
          WHERE a.patientID = ? 
          ORDER BY a.appDate DESC, a.appTime DESC
        ";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $patientID);
        $stmt->execute();
        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()):
        ?>
        <tr>
          <td><?= htmlspecialchars($row['appDate']) ?></td>
          <td><?= htmlspecialchars($row['appTime']) ?></td>
          <td><?= htmlspecialchars($row['docName']) ?></td>
          <td><?= ucfirst($row['mode']) ?></td>
          <td><?= ucfirst($row['status']) ?></td>
          <td><?= $row['telehealth_status'] ? ucfirst($row['telehealth_status']) : 'N/A' ?></td>
          <td>
            <?php
              if ($row['mode'] === 'Physical') {
                  if ($row['telehealth_requested'] === 'Yes') {
                      if ($row['telehealth_status'] === 'Approved' && !empty($row['roomID'])) {
                      } else {
                          echo '<span class="pending-status">Telehealth ' . htmlspecialchars($row['telehealth_status'] ?? 'Pending') . '</span>';
                      }
                  } else {
                      echo '
                      <form method="post" action="requesttelehealth.php" onsubmit="return confirm(\'Request telehealth?\');">
                          <input type="hidden" name="appointmentID" value="' . $row['appointmentID'] . '">
                          <button type="submit" class="request-btn">Request Telehealth</button>
                      </form>';
                  }
              } elseif ($row['mode'] === 'Online') {
                  echo !empty($row['roomID']) ? '-' : '';
              }
            ?>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>

  </div>
</main>
