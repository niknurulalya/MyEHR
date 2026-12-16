<?php 
include 'header/adminheader.php';
include 'db.php';


// Kira total appointment
$sqlAppointment = "SELECT COUNT(*) AS total FROM appointment";
$resultAppointment = $conn->query($sqlAppointment);
$totalAppointmentCount = $resultAppointment->fetch_assoc()['total'];

// Count total patients
$totalPatientResult = $conn->query("SELECT COUNT(*) AS total FROM patient");
$totalPatientRow = $totalPatientResult->fetch_assoc();
$totalPatientCount = $totalPatientRow['total'];

// Kira total nurse
$sqlNurse = "SELECT COUNT(*) AS total FROM nurse";
$resultNurse = $conn->query($sqlNurse);
$totalNurseCount = $resultNurse->fetch_assoc()['total'];

// Kira total doctor (exclude specialist)
$sqlDoctor = "SELECT COUNT(*) AS total FROM doctor WHERE roles = 'Doctor'";
$resultDoctor = $conn->query($sqlDoctor);
$totalDoctorCount = $resultDoctor->fetch_assoc()['total'];

// Kira total specialist
$sqlSpecialist = "SELECT COUNT(*) AS total FROM doctor WHERE roles = 'Specialist'";
$resultSpecialist = $conn->query($sqlSpecialist);
$totalSpecialistCount = $resultSpecialist->fetch_assoc()['total'];

// Count doctors and nurses as healthcare providers
$doctorResult = $conn->query("SELECT COUNT(*) AS total FROM doctor");
$nurseResult = $conn->query("SELECT COUNT(*) AS total FROM nurse");

$doctorCount = $doctorResult->fetch_assoc()['total'];
$nurseCount = $nurseResult->fetch_assoc()['total'];

$healthcareProviderCount = $doctorCount + $nurseCount;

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

    /* Content */
    .main-content {
    margin-left: 250px; /* sama macam lebar sidebar */
    margin-top: 70px;   /* sama macam tinggi topbar */
    flex: 1;
    display: flex;
    flex-direction: column;
  }


    .content-container {
    padding: 24px;
    overflow-y: auto;
    }

    .dashboard-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
    }

    .dashboard-title {
    font-size: 40px;
    font-weight: bold;
    }


    /* Cards */
    .card-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr); /* 3 kad per baris */
    gap: 20px;
    margin-bottom: 40px;
  }

    .card {
    background-color: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0px 2px 6px rgba(0, 0, 0, 0.1);
    display: flex;
    align-items: center;
    gap: 16px;
    height: 150px;
  }

  .card-emoji {
    font-size: 5rem;
    margin-right: 8px;
  }

  .card-text {
    display: flex;
    flex-direction: column;
    justify-content: center;
  }

  .card-title {
    font-size: 1rem; /* text-xl */
    font-weight: 300;
    margin: 2;
  }

  .card-number {
    font-size: 3rem; /* text-3xl */
    font-weight: 700;
    margin: 0;
  }


    .icon-circle {
      width: 70px;
      height: 70px;
      border-radius: 50%;
      display: flex;
      justify-content: center;
      align-items: center;
      font-size: 28px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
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

</style>

 <!-- Main Content -->
    <main class="main-content">

<!-- Dashboard Content -->
      <div class="content-container">

      <!-- Appointment Content -->
      <div class="container">
        <div class="header">
          <div class="header-left">
            <div class="icon">📊</div>
            <h1>Dashboard</h1>
          </div>
        </div>

        <!-- Cards  -->
      <div class="card-grid">

        <div class="card">
          <div class="icon-circle bg-green-100 text-green-600">
            <i class="fas fa-users"></i>
          </div>
          <div class="card-text">
            <p class="card-title">Total Patients</p>
            <p class="card-number"><?= $totalPatientCount ?></p>
          </div>
        </div>

        <div class="card">
          <div class="icon-circle bg-purple-100 text-purple-600">
            <i class="fas fa-user-md"></i>
          </div>
          <div class="card-text">
            <p class="card-title">Healthcare Providers</p>
            <p class="card-number"><?= $healthcareProviderCount ?></p>
          </div>
        </div>
          <!-- Card: Total Appointment -->
        <div class="card">
          <div class="icon-circle bg-yellow-100 text-yellow-600">
            <i class="fas fa-calendar-check"></i>
          </div>
          <div class="card-text">
            <p class="card-title">Total Appointment</p>
            <p class="card-number"><?= $totalAppointmentCount ?></p>
          </div>
        </div>

        <!-- Card: Total Nurse -->
        <div class="card">
          <div class="icon-circle bg-pink-100 text-pink-600">
            <i class="fas fa-user-nurse"></i>
          </div>
          <div class="card-text">
            <p class="card-title">Total Nurse</p>
            <p class="card-number"><?= $totalNurseCount ?></p>
          </div>
        </div>

        <!-- Card: Total Doctor -->
        <div class="card">
          <div class="icon-circle bg-indigo-100 text-indigo-600">
            <i class="fas fa-user-md"></i>
          </div>
          <div class="card-text">
            <p class="card-title">Total Doctor</p>
            <p class="card-number"><?= $totalDoctorCount ?></p>
          </div>
        </div>

        <!-- Card: Total Specialist -->
        <div class="card">
          <div class="icon-circle bg-red-100 text-red-600">
            <i class="fas fa-stethoscope"></i>
          </div>
          <div class="card-text">
            <p class="card-title">Total Specialist</p>
            <p class="card-number"><?= $totalSpecialistCount ?></p>
          </div>
        </div>

      </div>


</main>

</div> 
</html>

