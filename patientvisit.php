<?php
session_start();
include 'header/patientheader.php';
include 'db.php';

$patientID = $_SESSION['patientID'];

// Get patient biodata
$patientQuery = "SELECT * FROM patient WHERE patientID = ?";
$stmt = $conn->prepare($patientQuery);
$stmt->bind_param("s", $patientID);
$stmt->execute();
$patientResult = $stmt->get_result();
$patient = $patientResult->fetch_assoc();

// Get visit history
$visitQuery = "SELECT * FROM appointment WHERE patientID = ? ORDER BY appDate DESC, appTime DESC";
$stmt2 = $conn->prepare($visitQuery);
$stmt2->bind_param("s", $patientID);
$stmt2->execute();
$visitResult = $stmt2->get_result();
?>

<div class="ml-[260px] mt-[90px] px-6">
  <h1 class="text-4xl font-bold text-center mb-8 text-[#0F766E]">Patient Visit Summary</h1>

  <!-- Biodata Card -->
  <div class="bg-white shadow-xl rounded-xl p-8 mb-10 max-w-4xl mx-auto">
    <h2 class="text-2xl font-semibold mb-6 text-[#047857]">👤 Patient Biodata</h2>
    <div class="grid grid-cols-2 gap-6 text-lg">
      <div><strong>Full Name:</strong> <?= htmlspecialchars($patient['patientFullname']) ?></div>
      <div><strong>Gender:</strong> <?= $patient['patientGender'] ?></div>
      <div><strong>Date of Birth:</strong> <?= $patient['patientDOB'] ?></div>
      <div><strong>Phone:</strong> <?= $patient['patientPhone'] ?></div>
      <div><strong>Email:</strong> <?= $patient['patientEmail'] ?></div>
      <div class="col-span-2"><strong>Address:</strong> <?= $patient['patientAddress'] ?></div>
    </div>
  </div>

  <!-- Visit History Card -->
  <div class="bg-white shadow-xl rounded-xl p-8 max-w-6xl mx-auto">
    <h2 class="text-2xl font-semibold mb-6 text-[#047857]">📅 Visit History</h2>
    <div class="overflow-x-auto">
      <table class="w-full text-left border border-gray-300 rounded-lg text-base">
        <thead class="bg-green-100">
          <tr>
            <th class="p-3 border">Appointment ID</th>
            <th class="p-3 border">Date</th>
            <th class="p-3 border">Time</th>
            <th class="p-3 border">Mode</th>
            <th class="p-3 border">Status</th>
            <th class="p-3 border">Telehealth</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($visitResult->num_rows > 0): ?>
            <?php while ($row = $visitResult->fetch_assoc()): ?>
              <tr class="hover:bg-gray-100">
                <td class="p-3 border"><?= $row['appointmentID'] ?></td>
                <td class="p-3 border"><?= $row['appDate'] ?></td>
                <td class="p-3 border"><?= $row['appTime'] ?></td>
                <td class="p-3 border"><?= $row['mode'] ?></td>
                <td class="p-3 border">
                <?php
                    $status = $row['status'];
                    $statusColor = match($status) {
                    'Completed' => 'bg-green-100 text-green-800',
                    'Scheduled' => 'bg-blue-100 text-blue-800',
                    'Cancelled' => 'bg-red-100 text-red-800',
                    default => 'bg-gray-100 text-gray-800',
                    };
                ?>
                <span class="px-3 py-1 rounded-full font-semibold text-sm <?= $statusColor ?>">
                    <?= htmlspecialchars($status) ?>
                </span>
                </td>

                <td class="p-3 border"><?= $row['telehealth_requested'] ?> (<?= $row['telehealth_status'] ?>)</td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="6" class="text-center p-4">No visit history found.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
