<?php
include 'header/doctorheader.php';
include 'db.php';

$doctorEmail = $_SESSION['email'];

// Get doctor ID from email
$sqlDoc = "SELECT docID, docName FROM doctor WHERE docEmail = ?";
$stmtDoc = $conn->prepare($sqlDoc);
$stmtDoc->bind_param("s", $doctorEmail);
$stmtDoc->execute();
$resultDoc = $stmtDoc->get_result();

if ($resultDoc->num_rows === 0) {
    echo "Doctor not found.";
    exit();
}
$doctor = $resultDoc->fetch_assoc();
$docID = $doctor['docID'];

$today = date("Y-m-d");

// Get approved online appointments
$sqlOnline = "SELECT a.appointmentID, a.appDate, a.appTime, p.patientFullname, a.mode, a.telehealth_status, t.roomID
              FROM appointment a
              JOIN patient p ON a.patientID = p.patientID
              LEFT JOIN telehealth t ON a.appointmentID = t.appointmentID
              WHERE a.docID = ? AND a.mode = 'Online' AND a.telehealth_status = 'Approved' AND a.appDate >= ?
              ORDER BY a.appDate ASC, a.appTime ASC";

$stmtOnline = $conn->prepare($sqlOnline);
$stmtOnline->bind_param("is", $docID, $today);
$stmtOnline->execute();
$resultOnline = $stmtOnline->get_result();

// Get requests to switch from Physical to Online
$sqlRequests = "SELECT a.appointmentID, a.appDate, a.appTime, p.patientFullname, a.mode, a.telehealth_status, a.telehealth_requested
                FROM appointment a
                JOIN patient p ON a.patientID = p.patientID
                WHERE a.docID = ? AND a.telehealth_requested = 'Yes'
                ORDER BY a.appDate ASC, a.appTime ASC";
$stmtReq = $conn->prepare($sqlRequests);
$stmtReq->bind_param("i", $docID);
$stmtReq->execute();
$resultReq = $stmtReq->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Telehealth Appointments</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Poppins', sans-serif; background: #f1f5f9; color: #1f2937; }
    .main-content { margin-left: 250px; padding: 40px; }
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

    .section { margin-bottom: 3rem; }
    .section-title { font-size: 1.5rem; color: #2563eb; font-weight: 600; margin-bottom: 1rem; border-left: 4px solid #3b82f6; padding-left: 10px; }

    .card-container { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; }
    .card { background:rgb(232, 239, 255); border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); padding: 20px; transition: 0.3s; }
    .card:hover { transform: translateY(-5px); box-shadow: 0 8px 24px rgba(0,0,0,0.1); }
    .card h3 { font-size: 1.25rem; color: #111827; margin-bottom: 0.5rem; }
    .card p { font-size: 0.95rem; margin-bottom: 0.3rem; color: #4b5563; }

    .status { font-weight: bold; color: #f59e0b; }

    .btn-group { margin-top: 12px; display: flex; gap: 10px; }
    .btn { padding: 8px 14px; border-radius: 8px; font-weight: 600; font-size: 0.875rem; color: white; cursor: pointer; border: none; }
    .btn-approve { background-color: #16a34a; }
    .btn-approve:hover { background-color: #15803d; }
    .btn-reject { background-color: #dc2626; }
    .btn-reject:hover { background-color: #b91c1c; }

    table { width: 100%; border-collapse: collapse; margin-top: 10px; background:rgb(233, 241, 255); border-radius: 8px; overflow: hidden; }
    th, td { padding: 16px; text-align: left; border-bottom: 1px solid #e5e7eb; }
    th { background-color: #00bfa6; color: white; font-size: 0.95rem; }
    td span.status-approved { background: rgb(242, 255, 253); color: #166534; padding: 5px 10px; border-radius: 6px; font-weight: 600; font-size: 0.85rem; }

    .no-data { padding: 20px; background: white; border-radius: 8px; color: #6b7280; text-align: center; font-style: italic; margin-top: 10px; }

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
  </style>
</head>
<body>
  <main class="main-content">
    <div class="content-container">
      <div class="header">
        <div class="icon">📅</div>
        <h1>Telehealth Appointments for Dr. <?= htmlspecialchars($docName) ?></h1>
      </div>


    <section class="section">
      <h2 class="section-title">Requests to Switch Physical to Online</h2>
      <?php if ($resultReq->num_rows === 0): ?>
        <p class="no-data">No pending telehealth requests.</p>
      <?php else: ?>
        <div class="card-container">
          <?php while ($row = $resultReq->fetch_assoc()): ?>
            <div class="card">
              <h3><?= htmlspecialchars($row['patientFullname']) ?></h3>
              <p><strong>Date:</strong> <?= htmlspecialchars($row['appDate']) ?></p>
              <p><strong>Time:</strong> <?= htmlspecialchars($row['appTime']) ?></p>
              <p><strong>Mode:</strong> <?= htmlspecialchars($row['mode']) ?></p>
              <p><strong>Status:</strong> <span class="status">Requested</span></p>
              <div class="btn-group">
                <form method="post" action="approvetelehealth.php">
                  <input type="hidden" name="appointmentID" value="<?= htmlspecialchars($row['appointmentID']) ?>" />
                  <button type="submit" name="action" value="approve" class="btn btn-approve">Approve</button>
                  <button type="submit" name="action" value="reject" class="btn btn-reject">Reject</button>
                </form>
              </div>
            </div>
          <?php endwhile; ?>
        </div>
      <?php endif; ?>
    </section>

    <section class="section">
      <h2 class="section-title">Approved Online Appointments</h2>
      <?php if ($resultOnline->num_rows === 0): ?>
        <p class="no-data">No online appointments found.</p>
      <?php else: ?>
        <table>
          <thead>
            <tr>
              <th>Patient</th>
              <th>Date</th>
              <th>Time</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $resultOnline->fetch_assoc()): ?>
              <tr>
                <td><?= htmlspecialchars($row['patientFullname']) ?></td>
                <td><?= htmlspecialchars($row['appDate']) ?></td>
                <td><?= htmlspecialchars($row['appTime']) ?></td>
                <td><span class="status-approved"><?= htmlspecialchars($row['telehealth_status']) ?></span></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </section>
  </main>
</body>
</html>
