<?php
include 'header/adminheader.php';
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
  h2 {
    color: #166534;
    font-weight: 700;
    font-size: 1.875rem;
    margin-bottom: 1rem;
    border-bottom: 3px solid #16a34a;
    padding-bottom: 0.25rem;
  }

  #searchInput {
    width: 100%;
    padding: 0.65rem 1rem;
    border: 1.8px solid #d1d5db;
    border-radius: 8px;
    font-size: 1rem;
    outline-offset: 2px;
    transition: outline-color 0.3s ease, border-color 0.3s ease;
  }

  #searchInput:focus {
    border-color: #16a34a;
    outline-color: #a7f3d0;
    box-shadow: 0 0 8px #a7f3d0;
  }

table {
  width: 100%;
  border-collapse: collapse; /* rapatkan border */
  background: #fff;
  margin-top: 20px;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
}

th, td {
  padding: 12px 18px;
  border: 1px solid #ccc; /* garis */
  text-align: left;
  font-size: 15px;
}

th {
  background-color: #a076f7;
  color: white;
}

tr:hover {
  background-color: #f9f9f9;
}

#searchInput {
  width: 60%;
  padding: 10px;
  border-radius: 6px;
  border: 1px solid #ccc;
  outline: none;
  font-size: 16px;
  margin-bottom: 20px;
}

#searchInput:focus {
  border-color: #8c52ff;
  box-shadow: 0 0 6px #d1d5db;
}

    .header {
      display: flex;
      align-items: center;
      margin-bottom: 30px;
    }

    .header .icon {
      background-color: #e5e7eb;
      padding: 10px;
      border-radius: 5px;
      font-size: 24px;
    }

    .header h1 {
      font-size: 26px;
      margin-left: 15px;
      color: #374151;
    }
    
    .registration-form {
    max-width: 7xl;
    width: 95%;
    margin: 0 auto;
    background-color: white;
    padding: 2rem;
    border-radius: 0.375rem;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    margin-top: 2rem;
        }
</style>
</head>
<body>

<main class="main-content">
<div class="registration-form">
  <div class="header">
    <div class="icon">📋</div>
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

        if (mysqli_num_rows($patientResult) > 0) {
        $no = 1;
        while ($patient = mysqli_fetch_assoc($patientResult)) {
          echo "<tr>";
          echo "<td>" . $no++ . "</td>"; // Nombor bertambah
          echo "<td data-label='Patient Name'>" . htmlspecialchars($patient['patientFullname']) . "</td>";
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
  const input = document.getElementById("searchInput").value.toLowerCase();
  const rows = document.querySelectorAll("#appointmentTable tbody tr");

  rows.forEach(row => {
    const rowText = row.innerText.toLowerCase(); // gabungkan semua text dalam satu row
    row.style.display = rowText.includes(input) ? "" : "none";
  });
}

</script>
</body>
</html>
