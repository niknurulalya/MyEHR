<?php
include 'db.php';
include 'header/adminheader.php';

// Fetch telehealth requests with patient name and telehealth status
$sql = "SELECT 
            t.telehealthID,
            t.appointmentID,
            t.patientID,
            t.docID,
            t.roomID,
            t.startTime,
            t.endTime,
            a.telehealth_requested,
            a.telehealth_status,
            a.appDate,
            a.mode,
            a.status,
            p.patientFullname
        FROM telehealth t
        JOIN appointment a ON t.appointmentID = a.appointmentID
        JOIN patient p ON t.patientID = p.patientID
        ORDER BY t.telehealthID DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Telehealth Requests</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
 
    .container {
      max-width: 1300px;
      margin: auto;
      padding: 25px;
 
    }

      .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
      }

      .header-left {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #374151;
      }
      .header-left .icon {
        background-color: #e5e7eb;
        padding: 10px;
        border-radius: 5px;
      }
      .header-left h1 {
        font-size: 30px;
        margin: 0;
        color:rgb(0, 0, 0);
      }

    h2 {
      font-size: 26px; 
      font-weight: bold; 
      margin-bottom: 20px;
      color: #2c3e50;
    }

  .table-container {
    width: 100%;
    display: flex;
    justify-content: center; /* Ini untuk tengah secara horizontal */
    margin-top: 20px;
  }

  table {
    width: 95%;
    max-width: 1200px;
    border-collapse: collapse;
    margin: auto;
  }
    th, td {
      padding: 12px 15px;
      border: 1px solid #ccc;
      text-align: left;
    }

    th {
      background-color: #a076f7;
      color: white;
    }

    td {
      background-color:rgb(255, 255, 255);
      color: black;
    }

    tr:nth-child(even) {
      background-color: #f9f9f9;
    }


    .no-data {
      text-align: center;
      color: gray;
      padding: 20px;
    }

    h2 {
      color: #2c3e50;
      border-bottom: 2px solid #0ea5e9;
      padding-bottom: 8px;
      margin-bottom: 20px;
      font-size: 26px;
    }
  </style>
</head>
<body>

<main class="main-content">

      <div class="container">
          <h2>📅 Telehealth Appointment Requests </h2>
          </div>
        </div>
  
        <table>
      <thead>
        <tr>
          <th>Telehealth ID</th>
          <th>Appointment ID</th>
          <th>Name</th>
          <th>Date</th>
          <th>Requested</th>
          <th>Telehealth Requested</th>
          <th>Room ID</th>
        </tr>
      </thead>
      <tbody>
        <?php if (mysqli_num_rows($result) > 0): ?>
          <?php while($row = mysqli_fetch_assoc($result)): ?>
            <tr>
              <td><?php echo $row['telehealthID']; ?></td>
              <td><?php echo $row['appointmentID']; ?></td>
              <td><?php echo $row['patientFullname']; ?></td>
              <td><?php echo $row['appDate']; ?></td>
              <td><?php echo $row['telehealth_requested']; ?></td>
              <td><?php echo $row['telehealth_status']; ?></td>
              <td><?php echo $row['roomID']; ?></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="10" class="no-data">No telehealth requests found.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</main>
</body>
</html>
