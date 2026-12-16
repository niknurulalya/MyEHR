<?php
include 'header/nurseheader.php';
include 'db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>MyEHR Nurse Vital</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
<style>
 
  /* Headings */
  h2 {
    color: #166534; /* dark green */
    font-weight: 700;
    font-size: 1.875rem; /* 30px */
    margin-bottom: 1rem;
    border-bottom: 3px solid #16a34a;
    padding-bottom: 0.25rem;
  }

  /* Search box */
  #searchInput {
    width: 100%;
    padding: 0.65rem 1rem;
    border: 1.8px solid #d1d5db; /* light gray */
    border-radius: 8px;
    font-size: 1rem;
    outline-offset: 2px;
    outline-color: transparent;
    transition: outline-color 0.3s ease, border-color 0.3s ease;
  }
  #searchInput:focus {
    border-color: #a076f7;
    outline-color: #a7f3d0;
    box-shadow: 0 0 8px #a7f3d0;
  }

  /* Table styles */
  table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 10px;
    box-sizing: border-box;
  }

  thead tr {
    background-color: #d1fae5; /* light green */
    border-radius: 12px;
  }

  th {
    text-align: left;
    padding: 14px 20px;
    font-weight: 700;
    color: #166534;
    font-size: 1rem;
    letter-spacing: 0.02em;
  }

  tbody tr {
    background-color: #ffffff;
    box-shadow: 0 3px 8px rgb(22 163 74 / 0.1);
    border-radius: 10px;
    transition: background-color 0.3s ease;
  }
  tbody tr:hover {
    background-color: #dcfce7;
  }

  td {
    padding: 14px 20px;
    font-size: 0.9rem;
    color: #374151;
  }

  .patient-link {
  display: inline-block;
  padding: 6px 12px;
  font-weight: 600;
  text-decoration: none;
  transition: color 0.3s ease, text-decoration 0.3s ease;
}

.patient-link:hover {
    text-decoration: underline;
}

  /* Checkin button */
  .checkin-btn {
    padding: 6px 16px;
    border-radius: 10px;
    color:rgb(63, 47, 95);
    font-weight: 600;
    font-size: 0.9rem;
    cursor: default;
    transition: background-color 0.3s ease, color 0.3s ease;
  }

  /* Responsive */
  @media screen and (max-width: 768px) {
    .main-content {
      margin-left: 0;
      margin-top: 50px;
    }
    .content-container {
      padding: 16px;
      margin: 0 10px 30px 10px;
    }
    table, thead, tbody, th, td, tr {
      display: block;
    }
    thead tr {
      display: none;
    }
    tbody tr {
      margin-bottom: 15px;
      box-shadow: none;
      background-color: transparent;
    }
    tbody tr td {
      padding-left: 50%;
      position: relative;
      text-align: right;
      font-size: 0.95rem;
      border: none;
    }
    tbody tr td::before {
      content: attr(data-label);
      position: absolute;
      left: 15px;
      width: 45%;
      padding-left: 10px;
      font-weight: 700;
      text-align: left;
      color: #166534;
    }
  }
</style>
</head>
<body>

<main class="main-content">
  <div class="content-container">

    <h2>Today's Appointments</h2>

    <input
      type="text"
      id="searchInput"
      onkeyup="searchTable()"
      placeholder="Search patient..."
      autocomplete="off"
      aria-label="Search patients"
    />

    <table id="appointmentTable" aria-label="Today's Appointments">
      <thead>
        <tr>
          <th>Patient Name</th>
          <th>ID</th>
          <th>Date</th>
          <th>Time</th>
          <th>Mode</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $today = date("Y-m-d");
        $sql = "SELECT 
            a.appointmentID, 
            a.mode AS status, 
            a.appDate, 
            a.appTime, 
            p.patientID, 
            p.patientFullname 
        FROM appointment a
        JOIN patient p ON a.patientID = p.patientID
        WHERE a.appDate = CURDATE() AND a.appTime >= CURTIME()
        ORDER BY a.appTime ASC";

        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td data-label='Patient Name'><a class='patient-link' href='nurseAddvital.php?id=" . htmlspecialchars($row['patientID']) . "&appointment=" . htmlspecialchars($row['appointmentID']) . "'>"
      . htmlspecialchars($row['patientFullname']) . "</a></td>";
            echo "<td data-label='ID'>" . htmlspecialchars($row['patientID']) . "</td>";
            echo "<td data-label='Date'>" . htmlspecialchars($row['appDate']) . "</td>";
            echo "<td data-label='Time'>" . htmlspecialchars($row['appTime']) . "</td>";
            echo "<td data-label='Mode'><button class='checkin-btn'>" . htmlspecialchars($row['status']) . "</button></td>";
            echo "</tr>";
          }
        } else {
          echo "<tr><td colspan='5' style='text-align:center; color:#6b7280; padding:1.5rem;'>No appointments today.</td></tr>";
        }
        ?>
      </tbody>
    </table>
<script>
function searchTable() {
  const input = document.getElementById("searchInput");
  const filter = input.value.toLowerCase();
  const rows = document.querySelectorAll("#appointmentTable tbody tr");

  rows.forEach(row => {
    const name = row.querySelector("td a")?.innerText.toLowerCase() || "";
    row.style.display = name.includes(filter) ? "" : "none";
  });
}
</script>
</body>
</html>
