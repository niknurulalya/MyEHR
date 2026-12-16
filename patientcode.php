<?php
session_start();
include 'db.php';
include 'header/patientheader.php';

if (!isset($_SESSION['patientID'])) {
    header("Location: login.php");
    exit();
}

$patientID = $_SESSION['patientID'];
$sql = "SELECT t.roomID, a.appDate, a.appTime, d.docName 
        FROM telehealth t 
        JOIN appointment a ON t.appointmentID = a.appointmentID 
        JOIN doctor d ON d.docID = t.docID 
        WHERE t.patientID = '$patientID'";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>My Telehealth</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    .container-custom {
      margin-left: 270px;
       padding: 30px;
      min-height: 100vh;
      
    }
  </style>
</head>
<body class="bg-gray-100 font-sans">

<main class="container-custom">
  <div class="bg-white rounded-xl shadow-md p-8 max-w-6xl mx-auto">
    <h1 class="text-3xl font-bold text-green-700 mb-6">🩺 My Telehealth Appointments</h1>
    <p> Copy The meeting ID and Join the meeting </p><br>

    <?php if (mysqli_num_rows($result) > 0): ?>
    <div class="overflow-x-auto">
      <table class="min-w-full table-auto border border-gray-200 rounded-md">
    <thead class="bg-[#a076f7]">
          <tr>
            <th class="p-3 text-left text-sm font-semibold text-white-700">Doctor</th>
            <th class="p-3 text-left text-sm font-semibold text-white-700">Date</th>
            <th class="p-3 text-left text-sm font-semibold text-white-700">Time</th>
            <th class="p-3 text-left text-sm font-semibold text-white-700">Meeting ID</th>
            <th class="p-3 text-center text-sm font-semibold text-white-700">Action</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
          <?php while ($row = mysqli_fetch_assoc($result)): ?>
          <tr class="hover:bg-green-50 transition">
            <td class="p-3"><?= htmlspecialchars($row['docName']) ?></td>
            <td class="p-3"><?= htmlspecialchars($row['appDate']) ?></td>
            <td class="p-3"><?= htmlspecialchars($row['appTime']) ?></td>
            <td class="p-3 font-mono text-blue-600 flex items-center gap-2">
  <span id="roomID_<?= $row['roomID'] ?>"><?= htmlspecialchars($row['roomID']) ?></span>
  <button onclick="copyToClipboard('<?= $row['roomID'] ?>')" 
          class="text-xs bg-gray-200 hover:bg-gray-300 px-2 py-1 rounded text-gray-700">
    Copy
  </button>
</td>

            <td class="p-3 text-center">
              <a href="patientmeet.php?roomID=<?= urlencode($row['roomID']) ?>" 
                 class="inline-block bg-green-500 hover:bg-green-600 text-white text-sm font-semibold py-2 px-4 rounded transition duration-200">
                Join
              </a>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
    <?php else: ?>
      <p class="text-gray-600 mt-6 text-center">No telehealth appointments found.</p>
    <?php endif; ?>
  </div>
</main>
<script>
  function copyToClipboard(roomID) {
    const fullLink = `${window.location.origin}/myehr/patientmeet.php?roomID=${roomID}`;
    navigator.clipboard.writeText(fullLink).then(() => {
      alert("Meeting link copied: " + fullLink);
    }).catch(() => {
      alert("Failed to copy link.");
    });
  }
</script>

</body>
</html>
