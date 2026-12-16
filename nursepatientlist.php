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

  #searchInput {
    width: 100%;
    padding: 0.65rem 1rem;
    border: 1.8px solid #d1d5db;
    border-radius: 8px;
    font-size: 1rem;
    margin-bottom: 20px;
    outline-offset: 2px;
    outline-color: transparent;
    transition: outline-color 0.3s ease, border-color 0.3s ease;
  }

  #searchInput:focus {
    border-color: #16a34a;
    outline-color: #a7f3d0;
    box-shadow: 0 0 8px #a7f3d0;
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
    background-color: rgb(242, 255, 253);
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

    <div class="header">
      <div class="icon"><i class="fas fa-user-nurse"></i></div>
      <h1>List of All Patients</h1>
    </div>

    <input
      type="text"
      id="searchInput"
      onkeyup="searchTable()"
      placeholder="Search patient..."
      autocomplete="off"
      aria-label="Search patients"
    />

    <table id="appointmentTable" aria-label="List of All Patients">
      <thead>
        <tr>
          <th>No</th>
          <th>Patient Name</th>
          <th>Patient ID</th>
          <th>Gender</th>
          <th>Phone</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $patientSql = "SELECT patientID, patientFullname, patientGender, patientPhone FROM patient ORDER BY patientFullname ASC";
        $patientResult = mysqli_query($conn, $patientSql);
$no = 1;
        if (mysqli_num_rows($patientResult) > 0) {
          while ($patient = mysqli_fetch_assoc($patientResult)) {
            echo "<tr>";
            echo "<td data-label='No.'>" . $no++ . "</td>";
            echo "<td data-label='Patient Name'><a class='patient-link' href='nurseAddvital.php?id=" . htmlspecialchars($patient['patientID']) . "'>" . htmlspecialchars($patient['patientFullname']) . "</a></td>";
            echo "<td data-label='Patient ID'>" . htmlspecialchars($patient['patientID']) . "</td>";
            echo "<td data-label='Gender'>" . htmlspecialchars($patient['patientGender']) . "</td>";
            echo "<td data-label='Phone'>" . htmlspecialchars($patient['patientPhone']) . "</td>";
            echo "</tr>";
          }
        } else {
          echo "<tr><td colspan='4' style='text-align:center; color:#6b7280; padding:1.5rem;'>No patients found.</td></tr>";
        }
        ?>
      </tbody>
    </table>

  </div>
</main>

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
