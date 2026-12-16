<?php 
include 'header/specialistheader.php';
include 'db.php'; 

// Dapatkan nilai carian jika ada
$search = $_GET['search'] ?? '';
$searchSQL = $conn->real_escape_string($search);

// Query asas (tunjuk semua pesakit yang pernah ada appointment)
$query = "SELECT DISTINCT p.patientID, p.patientFullname, p.patientGender, p.patientPhone
          FROM appointment a 
          JOIN patient p ON a.patientID = p.patientID";

// Jika ada input carian, tambah WHERE condition
if (!empty($searchSQL)) {
    $query .= " WHERE p.patientFullname LIKE '%$searchSQL%'";
}

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Doctor's Patient Record</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f0f4f8;
      margin: 0;
      padding: 0;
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

    .search-bar {
      display: flex;
      gap: 10px;
      margin-bottom: 30px;
    }

    .search-bar input {
      flex-grow: 1;
      padding: 12px;
      border: 2px solid #cbd5e1;
      border-radius: 6px;
      font-size: 1rem;
      transition: border-color 0.3s;
    }

    .search-bar input:focus {
      outline: none;
      border-color: #3b82f6;
      box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
    }

    .search-bar button {
      background-color: #3b82f6;
      color: white;
      border: none;
      padding: 12px 18px;
      font-size: 1rem;
      border-radius: 6px;
      cursor: pointer;
      transition: background-color 0.3s ease;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .search-bar button:hover {
      background-color: #2563eb;
    }

    .table-container {
      overflow-x: auto;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background-color: white;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
      overflow: hidden;
    }

    thead {
      background-color: #00bfa6;
    }

    th, td {
      padding: 16px 20px;
      text-align: left;
      font-size: 1rem;
      border-bottom: 1px solid rgb(242, 255, 253);
    }

    td {
      background-color: rgb(242, 255, 253);
    }

    .btn-view {
      background-color: #10b981;
      color: white;
      padding: 8px 14px;
      border-radius: 6px;
      text-decoration: none;
      font-weight: bold;
      font-size: 0.95rem;
      transition: background-color 0.3s ease;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    .btn-view:hover {
      background-color: #059669;
    }

    .no-data {
      text-align: center;
      padding: 40px;
      color: #94a3b8;
      font-style: italic;
    }

    @media (max-width: 768px) {
      .main-content {
        margin-left: 0;
        padding: 20px;
      }

      .search-bar {
        flex-direction: column;
      }

      .search-bar input,
      .search-bar button {
        width: 100%;
      }
    }
  </style>
</head>
<body>
  <main class="main-content">
    <div class="content-container">
      <div class="header">
        <div class="icon">🩺</div>
        <h1>List of Patients</h1>
      </div>

      <!-- Search Bar -->
      <form method="GET" class="search-bar" autocomplete="off">
        <input
          type="text"
          name="search"
          placeholder="Search patients by name..."
          value="<?= htmlspecialchars($search) ?>"
        />
        <button type="submit">
          <i class="fas fa-search"></i> Search
        </button>
      </form>

      <!-- Table -->
      <div class="table-container">
        <table>
          <thead>
            <tr>
              <th>Patient ID</th>
              <th>Full Name</th>
              <th>Gender</th>
              <th>Phone</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
              <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                  <td><?= htmlspecialchars($row['patientID']) ?></td>
                  <td><?= htmlspecialchars($row['patientFullname']) ?></td>
                  <td><?= htmlspecialchars($row['patientGender']) ?></td>
                  <td><?= htmlspecialchars($row['patientPhone']) ?></td>
                  <td>
                    <a href="patientrecord.php?patientID=<?= urlencode($row['patientID']) ?>" class="btn-view">
                      <i class="fas fa-file-medical"></i> View Record
                    </a>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="5" class="no-data">No patients found.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>
</body>
</html>
