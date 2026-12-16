<?php
include 'db.php';
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Specialist') {
    header("Location: login.php");
    exit();
}

$docID = $_SESSION['docID'];

// Handle appointment request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['recID'])) {
    $recID = $_POST['recID'];
    $appointmentDate = $_POST['appointmentDate'];
    $recommendation = $_POST['recommendation'];

    $stmt = $conn->prepare("UPDATE recommendations SET status = 'Requested', appointmentDate = ?, recommendation = ? WHERE recID = ?");
    $stmt->bind_param("ssi", $appointmentDate, $recommendation, $recID);
    $stmt->execute();
    $stmt->close();

    echo "<script>alert('Recommendation and appointment date sent to Admin'); window.location.href='specialistrecommend.php';</script>";
    exit();
}



// Fetch recommended patients
$query = $conn->prepare("SELECT r.recID, r.patientID, r.recommendation, r.dateRecommended, p.patientFullname 
                        FROM recommendations r 
                        JOIN patient p ON r.patientID = p.patientID 
                        WHERE r.toDocID = ? AND r.status = 'Pending'");
$query->bind_param("s", $docID);
$query->execute();
$result = $query->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>  
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <title>Specialist Recommendations</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f2f2f2;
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

    table {
      width: 100%;
      border-collapse: collapse;
      background-color: white;
      border-radius: 6px;
      overflow: hidden;
    }

    thead {
      background-color: #00bfa6;
      color: white;
    }

    th, td {
      padding: 14px 18px;
      text-align: left;
    }

    tbody tr {
      border-bottom: 1px solid #e0e0e0;
    }

    tbody tr:hover {
      background-color: #f9f9f9;
    }

    td {
      color: #444;
      background-color:rgb(242, 255, 253);
    }

    form {
      display: inline;
    }

    button {
      padding: 8px 12px;
      background-color: #10b981;
      border: none;
      color: white;
      cursor: pointer;
      border-radius: 5px;
    }

    button:hover {
      background-color: #059669;
    }
  </style>
</head>
<body>
  <main class="main-content">
    <div class="content-container">
      <div class="header">
        <div class="icon">📋</div>
        <h1>Patients Referred to <?= htmlspecialchars($docName) ?></h1>
      </div>



<?php if ($result->num_rows > 0): ?>
  <table>
    <thead>
      <tr>
        <th>Patient Name</th>
        <th>Notes</th>
        <th>Date Referred</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td>
  <form method="POST">
    <input type="hidden" name="recID" value="<?= $row['recID'] ?>">
    
    <label for="appointmentDate<?= $row['recID'] ?>">Appointment Date:</label>
    <input type="date" name="appointmentDate" id="appointmentDate<?= $row['recID'] ?>" required><br>

    <label for="recommendation<?= $row['recID'] ?>">Recommendation:</label><br>
    <textarea name="recommendation" id="recommendation<?= $row['recID'] ?>" rows="3" required><?= htmlspecialchars($row['recommendation']) ?></textarea><br>

    <button type="submit">Send to Admin</button>
  </form>
</td>

        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
<?php else: ?>
  <p>No recommendations found.</p>
<?php endif; ?>

    </div>
  </main>
</body>
</html>
