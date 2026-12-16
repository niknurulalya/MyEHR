<?php 
include 'header/patientheader.php'; 
include 'db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Patient Appointment</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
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
</style>

<main class="main-content">
  <div class="content-container">

    <h1 class="page-title">My Appointments</h1>

    <table class="appointment-table">
      <thead>
        <tr>
          <th>Date</th>
          <th>Time</th>
          <th>Doctor</th>
          <th>Mode</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $patientID = $_SESSION['patientID']; 
        $sql = "
          SELECT a.*, d.docName, t.roomID 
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
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>

  </div>
</main>
</html>
