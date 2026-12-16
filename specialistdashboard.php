<?php 
include 'header/specialistheader.php';
include 'db.php';

$docID = $_SESSION['docID'];

// Dapatkan biodata specialist yang login
$specialistQuery = $conn->prepare("SELECT * FROM doctor WHERE docID = ?");
$specialistQuery->bind_param("s", $docID);
$specialistQuery->execute();
$specialistResult = $specialistQuery->get_result();
$specialist = $specialistResult->fetch_assoc();

// Total Physical Appointments akan datang
$physicalSql = $conn->prepare("SELECT COUNT(*) AS total FROM appointment 
WHERE docID = ? AND mode = 'Physical' AND CONCAT(appDate, ' ', appTime) >= NOW()");
$physicalSql->bind_param("s", $docID);
$physicalSql->execute();
$physicalResult = $physicalSql->get_result();
$totalPhysical = $physicalResult->fetch_assoc()['total'];

// Total Online Appointments akan datang
$onlineSql = $conn->prepare("SELECT COUNT(*) AS total FROM appointment 
WHERE docID = ? AND mode = 'Online' AND CONCAT(appDate, ' ', appTime) >= NOW()");
$onlineSql->bind_param("s", $docID);
$onlineSql->execute();
$onlineResult = $onlineSql->get_result();
$totalOnline = $onlineResult->fetch_assoc()['total'];

// Kira total upcoming appointments
$sqlAppointment = "SELECT COUNT(*) AS total FROM appointment 
WHERE docID = ? AND CONCAT(appDate, ' ', appTime) >= NOW()";
$stmtAppointment = $conn->prepare($sqlAppointment);
$stmtAppointment->bind_param("s", $docID);
$stmtAppointment->execute();
$resultAppointment = $stmtAppointment->get_result();
$totalAppointmentCount = $resultAppointment->fetch_assoc()['total'];

// Ambil senarai upcoming appointments
$appointmentList = [];
$sqlAllAppointments = "SELECT appDate, appTime, mode FROM appointment 
WHERE docID = ? AND CONCAT(appDate, ' ', appTime) >= NOW() 
ORDER BY appDate ASC, appTime ASC";
$stmtAll = $conn->prepare($sqlAllAppointments);
$stmtAll->bind_param("s", $docID);
$stmtAll->execute();
$resultAll = $stmtAll->get_result();
while ($row = $resultAll->fetch_assoc()) {
    $appointmentList[] = $row;
}

// Total doctor dan specialist
$sqlDoctor = "SELECT COUNT(*) AS total FROM doctor WHERE roles = 'Doctor'";
$resultDoctor = $conn->query($sqlDoctor);
$totalDoctorCount = $resultDoctor->fetch_assoc()['total'];

$sqlSpecialist = "SELECT COUNT(*) AS total FROM doctor WHERE roles = 'Specialist'";
$resultSpecialist = $conn->query($sqlSpecialist);
$totalSpecialistCount = $resultSpecialist->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Doctor Dashboard</title>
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

.card {
  background-color: white;
  padding: 20px;
  border-radius: 12px;
  border: 1px solid #d0f0e8;
  box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.08);
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  transition: transform 0.2s ease;
}



.icon-circle {
  width: 60px;
  height: 60px;
  border-radius: 50%;
  display: flex;
  justify-content: center;
  align-items: center;
  font-size: 24px;
}

.profile-grid {
  display: flex;
  flex-wrap: wrap;
  gap: 20px;
  margin-top: 30px;
}

.profile-section {
  flex: 1;
  min-width: 300px;
  background: #ffffff;
  padding: 20px 25px;
  border-radius: 10px;
  box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.06);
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

.doctor-name {
  font-size: 22px;
  font-weight: bold;
  color: #1e88e5;
  margin-bottom: 10px;
}

.biodata-card p {
  font-size: 16px;
  margin: 6px 0;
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

</style>

<body>
<main class="main-content">
  <div class="content-container">
      <!-- Appointment Content -->
      <div class="container">
        <div class="header">
          <div class="header-left">
            <div class="icon">📊</div>
            <h1>Dashboard</h1>
          </div>
        </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <!-- Card: Total Appointment -->
      <div class="card">
        <div class="flex items-center gap-4">
          <div class="icon-circle bg-yellow-100 text-yellow-600">
            <i class="fas fa-calendar-check"></i>
          </div>
          <div>
            <p class="text-gray-600">Upcoming Appointments</p>
            <h2 class="text-3xl font-bold"><?= $totalAppointmentCount ?></h2>
          </div>
        </div>
        <div class="mt-4 text-sm max-h-28 overflow-y-auto">
          <?php if (count($appointmentList) > 0): ?>
            <ul>
              <?php foreach ($appointmentList as $app): ?>
                <li class="flex justify-between py-1 border-b">
                  <?= date("d M Y", strtotime($app['appDate'])) ?> - <?= date("h:i A", strtotime($app['appTime'])) ?>
                  <span class="font-semibold <?= $app['mode'] === 'Online' ? 'text-blue-500' : 'text-green-600' ?>">
                    <?= $app['mode'] ?>
                  </span>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php else: ?>
            <p class="text-gray-500">No upcoming appointments.</p>
          <?php endif; ?>
        </div>
      </div>

      <!-- Card: Total Doctor -->
      <div class="card">
        <div class="flex items-center gap-4">
          <div class="icon-circle bg-indigo-100 text-indigo-600">
            <i class="fas fa-user-md"></i>
          </div>
          <div>
            <p class="text-gray-600">Total Doctor</p>
            <h2 class="text-3xl font-bold"><?= $totalDoctorCount ?></h2>
          </div>
        </div>
      </div>

      <!-- Card: Total Specialist -->
      <div class="card">
        <div class="flex items-center gap-4">
          <div class="icon-circle bg-red-100 text-red-600">
            <i class="fas fa-stethoscope"></i>
          </div>
          <div>
            <p class="text-gray-600">Total Specialist</p>
            <h2 class="text-3xl font-bold"><?= $totalSpecialistCount ?></h2>
          </div>
        </div>
      </div>
    </div>

    <!-- Profile and Appointment Summary -->
    <div class="profile-grid mt-10">
      <!-- Doctor Profile -->
      <div class="profile-section">
        <h2 class="section-title">
          <div class="avatar"><?= strtoupper(substr($specialist['docName'], 0, 2)) ?></div>
          🩺 Doctor Profile
        </h2>
        <div class="biodata-card">
          <p class="doctor-name"><?= htmlspecialchars($specialist['docName']) ?></p>
          <p><strong>Email:</strong> <?= htmlspecialchars($specialist['docEmail']) ?></p>
          <p><strong>Phone:</strong> <?= $specialist['docPhone'] ?: '-' ?></p>
          <p><strong>Role:</strong> <?= htmlspecialchars($specialist['roles']) ?></p>
          <p><strong>Specialization:</strong> <?= $specialist['specialization'] ?: '-' ?></p>
        </div>
      </div>

      <!-- Appointment Summary -->
      <div class="profile-section">
        <h2 class="section-title">📋 Appointment Summary</h2>
        <div class="biodata-card">
          <p><strong>Physical Appointments:</strong> <?= $totalPhysical ?></p>
          <p><strong>Online Appointments:</strong> <?= $totalOnline ?></p>
          <div class="mt-4">
            <p class="font-semibold text-gray-700 mb-2">Upcoming:</p>
            <?php if (count($appointmentList) > 0): ?>
              <ul class="text-sm max-h-40 overflow-y-auto">
                <?php foreach ($appointmentList as $app): ?>
                  <li class="flex justify-between py-1 border-b">
                    <?= date("d M Y", strtotime($app['appDate'])) ?> - <?= date("h:i A", strtotime($app['appTime'])) ?>
                    <span class="<?= $app['mode'] === 'Online' ? 'text-blue-500' : 'text-green-600' ?> font-semibold">
                      <?= $app['mode'] ?>
                    </span>
                  </li>
                <?php endforeach; ?>
              </ul>
            <?php else: ?>
              <p class="text-gray-500">No upcoming appointments.</p>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>

  </div>
</main>
</body>
</html>
