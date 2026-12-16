<?php
session_start();
include 'header/patientheader.php';
include 'db.php';

$patientID = $_SESSION['patientID'];

// Fetch latest vital
$latestVitalQuery = "SELECT * FROM vital WHERE patientID = '$patientID' ORDER BY dateRecorded DESC LIMIT 1";
$latestVital = mysqli_fetch_assoc(mysqli_query($conn, $latestVitalQuery));

// Fetch all vital history
$vitalHistoryQuery = "SELECT * FROM vital WHERE patientID = '$patientID' ORDER BY dateRecorded DESC";
$vitalHistory = mysqli_query($conn, $vitalHistoryQuery);

// Fetch medical records
$medicalQuery = "SELECT * FROM record WHERE patientID = '$patientID' ORDER BY dateCreated DESC";
$medicalHistory = mysqli_query($conn, $medicalQuery);
?>

<div class="ml-[270px] mt-[100px] p-6">
  <h1 class="text-3xl font-bold text-gray-700 mb-6">My Medical History</h1>

  <!-- Latest Vital -->
  <div class="bg-white rounded-xl shadow-lg p-6 mb-10">
    <h2 class="text-xl font-semibold text-green-700 mb-4">Latest Vital Sign</h2>
    <?php if ($latestVital): ?>
    <div class="grid grid-cols-2 md:grid-cols-3 gap-4 text-gray-800">
      <div><strong>Blood Pressure:</strong> <?= $latestVital['bloodPressure'] ?></div>
      <div><strong>Heart Rate:</strong> <?= $latestVital['heartRate'] ?> bpm</div>
      <div><strong>Temperature:</strong> <?= $latestVital['temperature'] ?> °C</div>
      <div><strong>Respiratory Rate:</strong> <?= $latestVital['respiratory'] ?> /min</div>
      <div><strong>Date Recorded:</strong> <?= $latestVital['dateRecorded'] ?></div>
    </div>
    <?php else: ?>
    <p class="text-gray-500">No vital signs recorded yet.</p>
    <?php endif; ?>
  </div>

  <!-- Vital History Table -->
  <div class="bg-white rounded-xl shadow-lg p-6 mb-10">
    <h2 class="text-xl font-semibold text-blue-700 mb-4">Vital Sign History</h2>
    <div class="overflow-x-auto">
      <table class="min-w-full text-left text-sm">
        <thead>
          <tr class="bg-blue-100 text-gray-700">
            <th class="p-3">Date</th>
            <th class="p-3">Blood Pressure</th>
            <th class="p-3">Heart Rate</th>
            <th class="p-3">Temperature (°C)</th>
            <th class="p-3">Respiratory Rate</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = mysqli_fetch_assoc($vitalHistory)): ?>
          <tr class="border-b hover:bg-gray-100">
            <td class="p-3"><?= $row['dateRecorded'] ?></td>
            <td class="p-3"><?= $row['bloodPressure'] ?></td>
            <td class="p-3"><?= $row['heartRate'] ?></td>
            <td class="p-3"><?= $row['temperature'] ?></td>
            <td class="p-3"><?= $row['respiratory'] ?></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Medical Records -->
  <div class="bg-white rounded-xl shadow-lg p-6">
    <h2 class="text-xl font-semibold text-purple-700 mb-4">Medical Records</h2>
    <?php while ($record = mysqli_fetch_assoc($medicalHistory)): ?>
  <div class="border border-gray-200 rounded-lg p-4 mb-6">
    <p><strong>Date:</strong> <?= $record['dateCreated'] ?></p>
    <p><strong>Diagnosis:</strong> <?= nl2br(htmlspecialchars($record['diagnosis'])) ?></p>
    <p><strong>Prescription:</strong> <?= nl2br(htmlspecialchars($record['prescription'])) ?></p>
    <p><strong>Treatment Plan:</strong> <?= nl2br(htmlspecialchars($record['treatmentPlan'])) ?></p>
    <p><strong>Allergies:</strong> <?= nl2br(htmlspecialchars($record['allergies'])) ?></p>
    <p><strong>Doctor Notes:</strong> <?= nl2br(htmlspecialchars($record['notes'])) ?></p>

    <?php
      // Query specialist recommendation (same as patientrecord.php)
      $recSQL = "
        SELECT r.recommendation, d.docName, d.specialization 
        FROM recommendation r
        JOIN doctor d ON r.docID = d.docID
        WHERE r.recordID = ?
      ";
      $recStmt = $conn->prepare($recSQL);
      $recStmt->bind_param("i", $record['recordID']);
      $recStmt->execute();
      $recResult = $recStmt->get_result();

      if ($recResult->num_rows > 0):
        $rec = $recResult->fetch_assoc();
    ?>
      <div style="margin-top: 15px; padding: 12px; background-color: #fefce8; border-left: 4px solid #facc15;">
        <p><strong>🔁 Specialist Recommendation:</strong></p>
        <p><?= nl2br(htmlspecialchars($rec['recommendation'])) ?></p>
        <p><em>Recommended by: Dr. <?= htmlspecialchars($rec['docName']) ?> (<?= htmlspecialchars($rec['specialization']) ?>)</em></p>
      </div>
    <?php 
      endif; 
      $recStmt->close();
    ?>
  </div>
<?php endwhile; ?>

</div>
