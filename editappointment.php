<?php
include 'db.php';
include 'header/adminheader.php';
$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $appDate = $_POST['appDate'];
    $appTime = $_POST['appTime'];
    $mode = $_POST['mode'];
    $status = $_POST['status'];

    $sql = "UPDATE appointment SET appDate=?, appTime=?, mode=?, status=? WHERE appointmentID=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssi", $appDate, $appTime, $mode, $status, $id);
    $stmt->execute();

    echo "<script>alert('Appointment updated.'); window.location.href='appointment.php';</script>";
    exit();
}

$sql = "SELECT * FROM appointment WHERE appointmentID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Appointment</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f4f6f8;
      margin: 0;
      padding: 20px;
    }
    .form-container {
      max-width: 500px;
      margin: auto;
      background-color: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
    }
    .form-container h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #333;
    }
    label {
      display: block;
      margin-bottom: 10px;
      color: #555;
    }
    input[type="date"],
    input[type="time"],
    select {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      margin-bottom: 20px;
      border: 1px solid #ccc;
      border-radius: 8px;
      box-sizing: border-box;
      font-size: 15px;
    }
    .submitz {
      width: 100%;
      padding: 12px;
      background-color: #51c3b7;
      color: white;
      border: none;
      font-weight: bold;
      border-radius: 8px;
      cursor: pointer;
      font-size: 16px;
    }
    .submitz:hover {
      background-color: #a076f7;
    }

    h2 {
    color:rgb(0, 0, 0); /* dark green */
    font-weight: 700;
    font-size: 1.875rem; /* 30px */
    margin-bottom: 1rem;
    border-bottom: 3px solid #16a34a;
    padding-bottom: 0.25rem;
  }
  </style>
</head>
<body>

<!-- Main Content -->
<main class="main-content">

<!-- Dashboard Content -->
<div class="content-container">

<div class="form-container">
  <h2>Edit Appointment</h2>
  <form method="POST">
    <label>Date:
      <input type="date" name="appDate" value="<?= $result['appDate'] ?>" required>
    </label>
    
    <label>Time:
      <input type="time" name="appTime" value="<?= $result['appTime'] ?>" required>
    </label>
    
    <label>Mode:
      <select name="mode">
        <option value="Online" <?= $result['mode']=='Online'?'selected':'' ?>>Online</option>
        <option value="Physical" <?= $result['mode']=='Physical'?'selected':'' ?>>Physical</option>
      </select>
    </label>
    
    <label>Status:
      <select name="status">
        <option value="Scheduled" <?= $result['status']=='Scheduled'?'selected':'' ?>>Scheduled</option>
        <option value="Completed" <?= $result['status']=='Completed'?'selected':'' ?>>Completed</option>
        <option value="Cancelled" <?= $result['status']=='Cancelled'?'selected':'' ?>>Cancelled</option>
      </select>
    </label>
    
    <button class="submitz" type="submit">Update Appointment</button>
  </form>
</div>

</body>
</html>
