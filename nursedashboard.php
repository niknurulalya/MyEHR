<?php 
include 'header/nurseheader.php';
include 'db.php';

$dateToday = date('Y-m-d'); 
$nurseID = $_SESSION['nurseID']; // penting: pastikan session nurseID diset masa login



// Total Patients Today
$sqlTodayPatients = "SELECT COUNT(DISTINCT patientID) AS total FROM appointment WHERE appDate = ?";
$stmt = $conn->prepare($sqlTodayPatients);
$stmt->bind_param("s", $dateToday);
$stmt->execute();
$resultTodayPatients = $stmt->get_result();
$totalPatientsToday = $resultTodayPatients->fetch_assoc()['total'];

// Vitals Recorded Today
$sqlVitalsToday = "SELECT COUNT(*) AS total FROM vital WHERE DATE(dateRecorded) = ?";
$stmt = $conn->prepare($sqlVitalsToday);
$stmt->bind_param("s", $dateToday);
$stmt->execute();
$resultVitalsToday = $stmt->get_result();
$totalVitalsToday = $resultVitalsToday->fetch_assoc()['total'];

// Upcoming Appointments (today onwards)
$sqlUpcoming = "SELECT COUNT(*) AS total FROM appointment WHERE appDate >= ?";
$stmt = $conn->prepare($sqlUpcoming);
$stmt->bind_param("s", $dateToday);
$stmt->execute();
$resultUpcoming = $stmt->get_result();
$totalUpcomingAppointments = $resultUpcoming->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>MyEHR Nurse Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<style>
.main-content {
  margin-left: 250px;
  margin-top: 70px;
  flex: 1;
  display: flex;
  flex-direction: column;
  background-color: #e6f8f5;
}
.content-container {
  padding: 24px;
  overflow-y: auto;
}

  .header {
      display: flex;
      align-items: center;
      margin-bottom: 25px;
    }

      .header-left {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
      }
      .header-left .icon {
      background-color: #00bfa6;
      color: white;
      font-size: 20px;
      padding: 12px;
      border-radius: 50%;
      margin-right: 15px;
      }
      .header-left h1 {
      margin: 0;
      font-size: 40px;
      color: #333;
      font-weight: bold;
      }

.card-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 20px;
  margin-bottom: 40px;
}
.card {
  background-color: white;
  padding: 20px;
  border-radius: 12px;
  border: 1px solid #d0f0e8;
  box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.08);
  display: flex;
  align-items: center;
  gap: 16px;
  transition: transform 0.2s ease;
}

.icon-circle {
  width: 60px;
  height: 60px;
  border-radius: 50%;
  display: flex;
  justify-content: center;
  align-items: center;
  font-size: 28px;
}
.card-text {
  display: flex;
  flex-direction: column;
}
.card-title {
  font-size: 1rem;
  font-weight: 300;
}
.card-number {
  font-size: 2.5rem;
  font-weight: 700;
}
.profile-section {
  background: white;
  padding: 24px;
  border-radius: 10px;
  box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.06);
  max-width: 500px;
  margin-top: 30px;
}
.section-title {
  font-size: 24px;
  color: #333;
  margin-bottom: 16px;
  border-left: 6px solid #4fc3f7;
  padding-left: 10px;
  display: flex;
  align-items: center;
  gap: 10px;
}
.avatar {
  width: 55px;
  height: 55px;
  background-color: #4fc3f7;
  color: white;
  font-size: 22px;
  font-weight: bold;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
}
.biodata-card p {
  font-size: 16px;
  margin: 6px 0;
}
</style>

<body>
  <main class="main-content">
    <div class="content-container">

      <div class="header">
        <div class="header-left">
          <div class="icon">📊</div>
          <h1>Dashboard</h1>
        </div>
      </div>

      <div class="card-grid">
        <!-- Card 1: Total Patients Today -->
        <div class="card">
          <div class="icon-circle bg-blue-100 text-blue-600">
            <i class="fas fa-users"></i>
          </div>
          <div class="card-text">
            <p class="card-title">Total Patients Today</p>
            <p class="card-number"><?= $totalPatientsToday ?></p>
          </div>
        </div>

        <!-- Card 2: Vitals Recorded Today -->
        <div class="card">
          <div class="icon-circle bg-green-100 text-green-600">
            <i class="fas fa-heartbeat"></i>
          </div>
          <div class="card-text">
            <p class="card-title">Vitals Recorded Today</p>
            <p class="card-number"><?= $totalVitalsToday ?></p>
          </div>
        </div>

        <!-- Card 3: Upcoming Appointments -->
        <div class="card">
          <div class="icon-circle bg-yellow-100 text-yellow-600">
            <i class="fas fa-calendar-alt"></i>
          </div>
          <div class="card-text">
            <p class="card-title">Upcoming Appointments</p>
            <p class="card-number"><?= $totalUpcomingAppointments ?></p>
          </div>
        </div>
      </div>


    </div>
  </main>
</body>
</html>
