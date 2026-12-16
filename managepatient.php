<?php
include("db.php");
include 'header/adminheader.php';

if (isset($_POST['add_patient'])) {
    $fullname = $_POST['patientFullname'];
    $gender = $_POST['patientGender'];
    $dob = $_POST['patientDOB'];
    $address = $_POST['patientAddress'];
    $phone = $_POST['patientPhone'];
    $email = $_POST['patientEmail'];
    $password = $_POST['patientPassword'];

$sql = "INSERT INTO patient (patientFullname, patientGender, patientDOB, patientAddress, patientPhone, patientEmail, patientPassword)
        VALUES ('$fullname', '$gender', '$dob', '$address', '$phone', '$email', '$password')";

mysqli_query($conn, $sql);

    header("Location: managepatient.php");
    exit;
}

// Update 
if (isset($_POST['update_patient'])) {
    $id = $_POST['patientID'];
    $fullname = $_POST['patientFullname'];
    $gender = $_POST['patientGender'];
    $dob = $_POST['patientDOB'];
    $address = $_POST['patientAddress'];
    $phone = $_POST['patientPhone'];
    $email = $_POST['patientEmail'];
    $password = $_POST['patientPassword'];


$sql = "UPDATE patient SET 
        patientFullname = '$fullname', 
        patientGender = '$gender', 
        patientDOB = '$dob', 
        patientAddress = '$address', 
        patientPhone = '$phone',
        patientEmail = '$email',
        patientPassword = '$password'
        WHERE patientID = '$id'";


    mysqli_query($conn, $sql);
    header("Location: managepatient.php");
    exit;
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    // 1. Padam dari table 'vital' (melalui appointment)
    mysqli_query($conn, "
        DELETE v 
        FROM vital v 
        JOIN appointment a ON v.appointmentID = a.appointmentID 
        WHERE a.patientID = '$id'
    ");

    // 2. Padam dari table 'telehealth' (melalui appointment)
    mysqli_query($conn, "
        DELETE t 
        FROM telehealth t 
        JOIN appointment a ON t.appointmentID = a.appointmentID 
        WHERE a.patientID = '$id'
    ");

    // 3. Padam dari table 'record' yang terus link ke patient
    mysqli_query($conn, "DELETE FROM record WHERE patientID = '$id'");

    // 4. Padam dari table 'appointment'
    mysqli_query($conn, "DELETE FROM appointment WHERE patientID='$id'");

    // 5. Akhir sekali, padam dari table 'patient'
    mysqli_query($conn, "DELETE FROM patient WHERE patientID='$id'");

    header("Location: managepatient.php");
    exit;
}




// Edit 
$editData = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $result = mysqli_query($conn, "SELECT * FROM patient WHERE patientID='$id'");
    $editData = mysqli_fetch_assoc($result);
}

if (isset($_POST['cancel'])) {
    header("Location: managepatient.php"); 
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>MyEHR Admin </title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <script>
        function openModal(id) {
            document.getElementById(id).classList.remove('hidden');
        }
        function closeModal(id) {
            document.getElementById(id).classList.add('hidden');
        }
    </script>
</head>
<style>
  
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

     .search-container {
    width: 50%;
    }
    
  .search-form {
    display: flex;
    align-items: center;
    gap: 1rem;
  }

  .search-label {
    font-size: 1.125rem;
    font-weight: 600;
  }

  .search-button {
    background-color: #8c52ff;
    color: white;
    padding: 0.75rem 1.25rem;
    border: none;
    border-radius: 0.375rem;
    cursor: pointer;
  }

  .search-button:hover {
    background-color: #71B4A7;
  }
  .table-wrapper {
    overflow-x: auto;
    background-color: white;
    border-radius: 0.5rem;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
  }

  .search-input {
    width: 60%;
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #ccc;
    outline: none;
    }
  table {
  width: 100%;
  border-collapse: collapse;
  background: #fff;
}

th, td {
  padding: 10px;
  border: 1px solid #ccc;
  text-align: left;
}

th {
  background-color: #a076f7;
  color: #fff;
}


  .btn-edit {
    background-color: #10b981;
    color: white;
    padding: 0.5rem 0.75rem;
    border-radius: 0.375rem;
    border: none;
    cursor: pointer;
    margin-left: 0.5rem;
  }

  .btn-edit:hover {
    background-color: #059669;
  }

  .btn-delete {
    background-color: #ef4444;
    color: white;
    padding: 0.5rem 0.75rem;
    border-radius: 0.375rem;
    border: none;
    cursor: pointer;
    margin-left: 0.5rem;
  }

  .btn-delete:hover {
    background-color: #dc2626;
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
      font-size: 24px;
      margin: 0;
      color: #374151;
    }


.content-form {
    max-width: 7xl;
    width: 100%;
    margin: 0 auto;
    background-color: white;
    padding: 2rem;
    border-radius: 0.375rem;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    margin-top: 2rem;
}
</style>

 <!-- Main Content -->
    <main class="main-content">

<!-- Dashboard Content -->
      <div class="content-container">

        <div class="content-form">
  <div class="container">
        <div class="header">
          <div class="header-left">
            <div class="icon">👨🏼‍💻</div>
            <h1>Manage Patient</h1>
          </div>
        </div>

<div class="search-box">
  <form action="#" method="GET" class="search-form">
    <label for="searchName" class="search-label">Name:</label>
    <input type="text" id="searchName" name="name" placeholder="Enter name" class="search-input" />
    <button type="submit" class="search-button">Search</button>
  </form>
</div>

<br>
<!-- User Table -->
<div class="table-wrapper">
<!-- Updated User Table -->
<table>
 <tr>
  <th>No</th>
  <th>ID</th>
  <th>Name</th>
  <th>Gender</th>
  <th>DOB</th>
  <th>Address</th>
  <th>Phone</th>
  <th>Actions</th>
</tr>

  <?php
  $searchName = isset($_GET['name']) ? mysqli_real_escape_string($conn, $_GET['name']) : '';
  $sql = "SELECT * FROM patient";
  if (!empty($searchName)) {
      $sql .= " WHERE patientFullname LIKE '%$searchName%'";
  }
  $result = mysqli_query($conn, $sql);
  if (mysqli_num_rows($result) > 0) {
$no = 1; // Untuk kira nombor

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>{$no}</td>
            <td>{$row['patientID']}</td>
            <td>{$row['patientFullname']}</td>
            <td>{$row['patientGender']}</td>
            <td>{$row['patientDOB']}</td>
            <td>{$row['patientAddress']}</td>
            <td>{$row['patientPhone']}</td>
            <td>
                <a href='?edit={$row['patientID']}' class='btn-edit' style='display:block;background:#10b981;color:white;padding:5px 10px;border-radius:5px;margin-bottom:5px;'>Edit</a>
                <a href='?delete={$row['patientID']}' class='btn-delete' onclick='return confirm(\"Delete this patient?\")' style='display:block;'>Delete</a>
            </td>
          </tr>";
    $no++;
}

  } else {
      echo "<tr><td colspan='7' style='text-align:center;'>No patient found.</td></tr>";
  } 
  ?>
</table>

    </div>



<!-- Modal Form -->
<div id="addModal" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center hidden z-50">
  <div class="bg-white p-6 rounded shadow-lg w-full max-w-md">
    <h2 class="text-xl font-semibold mb-4">Add New Admin</h2>
<form action="" method="POST">      
   <input type="text" name="adminID" placeholder="ID" required class="w-full mb-3 p-2 border rounded" />
  <input type="text" name="adminName" placeholder="Name" required class="w-full mb-3 p-2 border rounded" />
  <input type="email" name="adminEmail" placeholder="Email" required class="w-full mb-3 p-2 border rounded" />
  <input type="text" name="adminPassword" placeholder="Password" required class="w-full mb-3 p-2 border rounded" />
  <input type="text" name="adminPhone" placeholder="Phone" required class="w-full mb-3 p-2 border rounded" />
  
  <!-- This line is MISSING -->
  <input type="hidden" name="add_admin" value="1">

  <div class="flex justify-end gap-2">
    <button type="button" onclick="toggleModal()" class="bg-gray-400 px-4 py-2 rounded">Cancel</button>
    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded">Add</button>
  </div>
</form>

  </div>
</div>

<!-- Modal Script -->
<script>
  function toggleModal() {
    const modal = document.getElementById('addModal');
    modal.classList.toggle('hidden');
  }
</script>

    <!-- Edit Patient Modal -->
<?php if ($editData): ?>
<div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-60">
  <div class="bg-white rounded p-6 w-full max-w-md transform translate-x-20 translate-y-8">
  
        <h2 class="text-xl font-semibold mb-4">Edit Patient</h2>
        <form method="POST">
            <input type="hidden" name="update_patient" value="1">
            <input type="hidden" name="patientID" value="<?= $editData['patientID'] ?>">

            <div class="mb-2">
                <label>Name</label>
                <input type="text" name="patientFullname" value="<?= htmlspecialchars($editData['patientFullname']) ?>" class="w-full px-3 py-2 border rounded" required>
            </div>
            <div class="mb-2">
                <label>Gender</label>
                <input type="text" name="patientGender" value="<?= htmlspecialchars($editData['patientGender']) ?>" class="w-full px-3 py-2 border rounded" required>
            </div>
            <div class="mb-2">
                <label>Date of Birth</label>
                <input type="date" name="patientDOB" value="<?= htmlspecialchars($editData['patientDOB']) ?>" class="w-full px-3 py-2 border rounded" required>
            </div>
            <div class="mb-2">
                <label>Address</label>
                <input type="text" name="patientAddress" value="<?= htmlspecialchars($editData['patientAddress']) ?>" class="w-full px-3 py-2 border rounded" required>
            </div>
            <div class="mb-2">
                <label>Phone</label>
                <input type="text" name="patientPhone" value="<?= htmlspecialchars($editData['patientPhone']) ?>" class="w-full px-3 py-2 border rounded" required>
            </div>
            <div class="mb-2">
                <label>Email</label>
                <input type="email" name="patientEmail" value="<?= htmlspecialchars($editData['patientEmail']) ?>" class="w-full px-3 py-2 border rounded" required>
            </div>
            <div class="mb-4">
                <label>Password</label>
                <input type="text" name="patientPassword" value="<?= htmlspecialchars($editData['patientPassword']) ?>" class="w-full px-3 py-2 border rounded" required>
            </div>

            <div class="flex justify-end space-x-2">
                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Update</button>
                <a href="managepatient.php" class="bg-gray-400 text-white px-4 py-2 rounded">Cancel</a>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

</body>
</html>