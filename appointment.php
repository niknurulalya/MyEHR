<?php
include 'db.php';
include 'header/adminheader.php';

$dateToday = date('Y-m-d');

// Vitals Recorded Today
$sqlAppointmentToday = "SELECT COUNT(*) AS total FROM appointment WHERE DATE(appDate) = '$dateToday'";
$resultAppointmentToday = $conn->query($sqlAppointmentToday);
$totalAppointmentToday = $resultAppointmentToday->fetch_assoc()['total'];

// Upcoming Appointments (today onwards)
$sqlUpcoming = "SELECT COUNT(*) AS total FROM appointment WHERE appDate >= '$dateToday'";
$resultUpcoming = $conn->query($sqlUpcoming);
$totalUpcomingAppointments = $resultUpcoming->fetch_assoc()['total'];

$patients = mysqli_query($conn, "SELECT patientID, patientFullname FROM patient");
if (!$patients) {
    die("Patient Query Failed: " . mysqli_error($conn));
}

$doctors = mysqli_query($conn, "SELECT docID, docName, specialization FROM doctor");
if (!$doctors) {
    die("Doctor Query Failed: " . mysqli_error($conn));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $patientId = $_POST['patientID'];
    $docId = $_POST['docID'];
    $appDate = $_POST['appDate'];
    $appTime = $_POST['appTime'];
    $mode = $_POST['mode'];
    $status = 'Scheduled';

    // 1. Insert into appointment table
    $stmt = $conn->prepare("INSERT INTO appointment (patientID, docID, appDate, appTime, mode, status) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $patientId, $docId, $appDate, $appTime, $mode, $status);
    $stmt->execute();
    $appointmentID = $stmt->insert_id;

    echo "<script>alert('Appointment created successfully.'); window.location.href='appointment.php';</script>";
    exit();
}

$sqlAllAppointments = "SELECT 
    a.appointmentID, 
    p.patientFullname, 
    d.docName, 
    a.appDate, 
    a.appTime, 
    a.mode, 
    a.status 
    FROM appointment a
    JOIN patient p ON a.patientID = p.patientID
    JOIN doctor d ON a.docID = d.docID
    WHERE a.appDate >= CURDATE()
    ORDER BY a.appDate ASC, a.appTime ASC";


$resultAppointments = $conn->query($sqlAllAppointments);

// Jika admin update status appointment
if (isset($_GET['status']) && isset($_GET['id'])) {
    $newStatus = $_GET['status'];
    $appointmentID = $_GET['id'];

    if (in_array($newStatus, ['Completed', 'No Show', 'Cancelled'])) {
        $stmt = $conn->prepare("UPDATE appointment SET status = ? WHERE appointmentID = ?");
        $stmt->bind_param("si", $newStatus, $appointmentID);
        $stmt->execute();
        $stmt->close();

        echo "<script>alert('Appointment status updated to $newStatus'); window.location.href='appointment.php';</script>";
        exit();
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>MyEHR Admin Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>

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
        font-weight: bold;
      }

      .metrics {
        display: flex;
        gap: 20px;
        margin-bottom: 20px;
      }
      .card {
        flex: 1;
        padding: 16px;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        background-color: #fff;
      }
      .label {
        color: #6b7280;
        margin-bottom: 8px;
      }
      .value {
        font-size: 28px;
        font-weight: bold;
        color: #111827;
      }
      .button-group {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-bottom: 20px;
      }
      .outline {
        padding: 8px 16px;
        border: 1px solid #0d9488;
        background: white;
        color: #0d9488;
        border-radius: 5px;
        cursor: pointer;
      }
      .primary {
        padding: 8px 16px;
        background-color: #0d9488;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
      }
      .tabs {
        display: flex;
        border-bottom: 2px solid #e5e7eb;
        margin-bottom: 20px;
      }
      .tabs button {
        padding: 10px 20px;
        background: none;
        border: none;
        cursor: pointer;
        color: #6b7280;
      }
      .tabs .active-tab {
        border-bottom: 2px solid #2563eb;
        color: #2563eb;
        font-weight: bold;
      }
      .empty-state {
        text-align: center;
        color: #6b7280;
        padding: 40px 0;
      }
      .empty-state .icon-box {
        font-size: 48px;
        margin-bottom: 10px;
      }

      .form-group {
      margin-top: 1.5rem;
      }

    #appointmentSidebar {
      position: fixed;
      top: 0;
      right: 0;
      width: 100%;
      max-width: 400px;
      height: 100%;
      background-color: white;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      transform: translateX(100%);
      transition: transform 0.3s ease-in-out;
      z-index: 50;
    }

    #overlay {
      position: fixed;
      inset: 0;
      background-color: rgba(0, 0, 0, 0.3);
      display: none;
      z-index: 40;
    }

    .sidebar-content {
      padding: 16px;
    }

    .sidebar-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding-bottom: 16px;
      border-bottom: 1px solid #e5e7eb;
    }

    .sidebar-header h2 {
      font-size: 1.25rem;
      font-weight: 600;
    }

    .sidebar-header button {
      font-size: 1.5rem;
      color: #4b5563;
      cursor: pointer;
    }

    .input-group {
      margin-bottom: 16px;
    }

    .input-group input,
    .input-group select {
      width: 100%;
      padding: 8px;
      border: 1px solid #e5e7eb;
      border-radius: 8px;
      font-size: 1rem;
    }

    .input-group label {
      font-weight: 600;
      margin-bottom: 8px;
      display: block;
    }

    .primary {
      background-color: #059669;
      color: white;
      padding: 12px;
      width: 100%;
      border-radius: 8px;
      text-align: center;
      font-size: 1rem;
      cursor: pointer;
    }

    .primary:hover {
      background-color: #14b8a6;
    }

  /* Container padding */
  .p-4 {
    padding: 1rem;
    font-family: Arial, sans-serif;
    background: #f9f9f9;
  }

  /* Tabs container */
  .flex {
    display: flex;
    border-bottom: 2px solid #ddd;
    margin-bottom: 1rem;
  }

  /* Tab buttons */
  .flex button {
    background: none;
    border: none;
    padding: 0.6rem 1.2rem;
    font-weight: 600;
    cursor: pointer;
    border-bottom: 3px solid transparent;
    color: #555;
    transition: all 0.3s ease;
    font-size: 1rem;
    margin-right: 1rem;
  }

  /* Active tab */
  .flex button.text-blue-600,
  .flex button:hover {
    color: #a076f7; /* blue-600 */
    border-bottom: 3px solid #a076f7;
  }

  /* Standard table styling - like managepatient.php */
  .appointment-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 1rem;
    background: #fff;
    box-shadow: 0 0 8px rgba(0,0,0,0.05);
    border: 1px solid #ccc;
  }

  .appointment-table th, .appointment-table td {
    border: 1px solid #ccc;
    padding: 12px 16px;
    text-align: left;
    font-size: 15px;
  }

  .appointment-table thead {
    background-color: #71B4A7;
    color: white;
  }

  .appointment-table tbody tr:hover {
    background-color: #f3f4f6;
  }

  .appointment-table td.text-center {
    text-align: center;
  }


 
  .hidden {
    display: none;
  }

  .block {
    display: block;
  }
  .input-group{
    color:rgb(46, 46, 46);
    margin-bottom: 1rem;
    font-size: 1.2rem;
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
            <div class="icon">📅</div>
            <h1>Appointments</h1>
          </div>
        </div>

        <!-- Metrics -->
        <div class="metrics">
          <div class="card">
            <p class="label">Today's appointments</p>
            <p class="value"><?= $totalAppointmentToday ?></p>
          </div>
          <div class="card">
            <p class="label">Scheduled Appointment</p>
            <p class="value"><?= $totalUpcomingAppointments ?></p>
          </div>
        </div>

        <!-- Button -->
        <div class="button-group">
           <button class="primary" onclick="openSidebar()">Create new appointment</button>
        </div>
     

<div class="p-4">
  <!-- Tabs -->
  <div class="flex border-b border-gray-200 mb-4">
    <button onclick="showTab('upcoming')" class="mr-4 font-semibold text-blue-600" id="tab-upcoming-btn">Upcoming</button>
    <button onclick="showTab('history')" class="font-semibold text-gray-500" id="tab-history-btn">History</button>
  </div>

  <!-- Upcoming Appointments -->
  <div id="tab-upcoming" class="tab-section block">
    <h2 class="text-xl font-bold mb-2">Upcoming Appointments</h2>
    <table class="appointment-table">
  <thead>
    <tr>
      <th>Patient</th>
      <th>Doctor</th>
      <th>Date</th>
      <th>Time</th>
      <th>Mode</th>
      <th>Status</th>
      <th>Update Status</th>
      <th>Action</th>
    </tr>
  </thead>
      <tbody>
        <?php
        $sqlUpcoming = "SELECT a.appointmentID, p.patientFullname, d.docName, a.appDate, a.appTime, a.mode, a.status 
                        FROM appointment a
                        JOIN patient p ON a.patientID = p.patientID
                        JOIN doctor d ON a.docID = d.docID
                        WHERE a.appDate >= CURDATE()
                        ORDER BY a.appDate ASC, a.appTime ASC";
        $result = mysqli_query($conn, $sqlUpcoming);
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td class='p-2 border'>{$row['patientFullname']}</td>";
    echo "<td class='p-2 border'>{$row['docName']}</td>";
    echo "<td class='p-2 border'>{$row['appDate']}</td>";
    echo "<td class='p-2 border'>{$row['appTime']}</td>";
    echo "<td class='p-2 border'>{$row['mode']}</td>";
    echo "<td class='p-2 border'>{$row['status']}</td>";
        // Kolum baru: Butang tukar status
    echo "<td class='p-2 border text-center'>";
    if ($row['status'] == 'Scheduled') {
        echo "<a href='appointment.php?status=Completed&id={$row['appointmentID']}' class='text-green-600 hover:underline'>Complete</a> | ";
        echo "<a href='appointment.php?status=No Show&id={$row['appointmentID']}' class='text-red-600 hover:underline'>No Show</a> | ";
        echo "<a href='appointment.php?status=Cancelled&id={$row['appointmentID']}' class='text-gray-600 hover:underline'>Cancel</a>";
    } else {
        echo "<em>-</em>";
    }
    echo "</td>";
    echo "<td class='p-2 border text-center'>
            <a href='editappointment.php?id=" . $row['appointmentID'] . "' class='text-blue-600 hover:underline'>Edit</a>
          </td>";
    echo "</tr>";
}

        ?>
      </tbody>
    </table>
  </div>

  <!-- History Appointments -->
  <div id="tab-history" class="tab-section hidden"><br>
    <h2 class="text-xl font-bold mb-2">Appointments History (This Month)</h2>
 <table class="appointment-table">
  <thead>
    <tr>
      <th>Patient</th>
      <th>Doctor</th>
      <th>Date</th>
      <th>Time</th>
      <th>Mode</th>
      <th>Status</th>
    </tr>
  </thead>

      <tbody>
        <?php
        $sqlHistory = "SELECT a.appointmentID, p.patientFullname, d.docName, a.appDate, a.appTime, a.mode, a.status 
               FROM appointment a
               JOIN patient p ON a.patientID = p.patientID
               JOIN doctor d ON a.docID = d.docID
               WHERE MONTH(a.appDate) = MONTH(CURDATE()) 
                 AND YEAR(a.appDate) = YEAR(CURDATE()) 
                 AND a.appDate < CURDATE()
               ORDER BY a.appDate DESC, a.appTime DESC";

        $result = mysqli_query($conn, $sqlHistory);
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td class='p-2 border'>{$row['patientFullname']}</td>";
            echo "<td class='p-2 border'>{$row['docName']}</td>";
            echo "<td class='p-2 border'>{$row['appDate']}</td>";
            echo "<td class='p-2 border'>{$row['appTime']}</td>";
            echo "<td class='p-2 border'>{$row['mode']}</td>";
            echo "<td class='p-2 border'>{$row['status']}</td>";
            echo "</tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Tab Switching Script -->
<script>
  function showTab(tabName) {
    document.getElementById('tab-upcoming').classList.add('hidden');
    document.getElementById('tab-history').classList.add('hidden');
    document.getElementById('tab-upcoming-btn').classList.remove('text-blue-600');
    document.getElementById('tab-history-btn').classList.remove('text-blue-600');

    document.getElementById('tab-' + tabName).classList.remove('hidden');
    document.getElementById('tab-' + tabName + '-btn').classList.add('text-blue-600');
  }
</script>
        
<!-- Appointment Sidebar -->
<div id="appointmentSidebar">
  <div class="sidebar-content">
    <div class="sidebar-header">
      <h2>Create Appointment</h2>
      <button onclick="closeSidebar()">&times;</button>
    </div>
    <form id="appointmentForm" method="POST" action="appointment.php">
     <div class="input-group"><br>
  <label for="patientID">Select Patient</label>
  <select name="patientID" id="patientID" class="w-full p-2 border border-gray-300 rounded">
  <?php if ($patients && mysqli_num_rows($patients) > 0): ?>
      <?php while($p = mysqli_fetch_assoc($patients)): ?>
          <option value="<?= $p['patientID']; ?>"><?= htmlspecialchars($p['patientFullname']); ?></option>
      <?php endwhile; ?>
  <?php else: ?>
      <option disabled>No patients found</option>
  <?php endif; ?>
</select>
</div>

<div class="input-group">
  <label for="docID">Select Doctor</label>
  <select name="docID" id="docID" class="w-full p-2 border border-gray-300 rounded">
    <?php if ($doctors && mysqli_num_rows($doctors) > 0): ?>
        <?php while($d = mysqli_fetch_assoc($doctors)): ?>
            <option value="<?= $d['docID']; ?>">
  <?= htmlspecialchars($d['docName']); ?> 
  (<?= !empty($d['specialization']) ? htmlspecialchars($d['specialization']) : 'Doctor'; ?>)
</option>
<?php endwhile; ?>
    <?php else: ?>
        <option disabled>No doctors found</option>
    <?php endif; ?>
  </select>
</div>


<div class="input-group">
  <label for="appDate">Appointment Date</label>
  <input type="date" name="appDate" id="appDate" required min="<?= date('Y-m-d') ?>" />
</div>

<div class="input-group">
  <label for="appTime">Appointment Time</label>
  <input type="time" name="appTime" id="appTime" required />
</div>

<div class="input-group">
  <label for="mode">Mode</label>
  <select name="mode" id="mode" required>
    <option value="">Select Mode</option>
    <option value="online">Online</option>
    <option value="physical">Physical</option>
  </select>
</div>

<button type="submit" class="primary">Create Appointment</button>
</form>
  </div>
</div>

<!-- Overlay -->
<div id="overlay" onclick="closeSidebar()"></div>

<!-- JavaScript for Sidebar -->
<script>
  function openSidebar() {
    document.getElementById('appointmentSidebar').style.transform = 'translateX(0)';
    document.getElementById('overlay').style.display = 'block';
  }

  function closeSidebar() {
    document.getElementById('appointmentSidebar').style.transform = 'translateX(100%)';
    document.getElementById('overlay').style.display = 'none';
  }
</script>

</main>
</div>
</body>
</html>

