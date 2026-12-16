<?php
include("db.php");
include 'header/adminheader.php';

// Add Doctor
if (isset($_POST['add_doctor'])) {
    $id = $_POST['docID'];
    $name = $_POST['docName'];
    $email = $_POST['docEmail'];
    $password = $_POST['docPassword'];
    $phone = $_POST['docPhone'];
    $roles = $_POST['roles'];
    $spec = $_POST['specialization'];

    $sql = "INSERT INTO doctor (docID, docName, docEmail, docPassword, docPhone, roles, specialization)
            VALUES ('$id', '$name', '$email', '$password', '$phone', '$roles', '$spec')";
    mysqli_query($conn, $sql);
    header("Location: managehealthcare.php");
    exit;
}

// Add Nurse
if (isset($_POST['add_nurse'])) {
    $id = $_POST['nurseID'];
    $name = $_POST['nurseName'];
    $email = $_POST['nurseEmail'];
    $password = $_POST['nursePassword'];
    $phone = $_POST['nursePhone'];

    $sql = "INSERT INTO nurse (nurseID, nurseName, nurseEmail, nursePassword, nursePhone)
            VALUES ('$id', '$name', '$email', '$password', '$phone')";
    mysqli_query($conn, $sql);
    header("Location: managehealthcare.php");
    exit;
}

// Delete Doctor
if (isset($_GET['delete_doc'])) {
    $id = $_GET['delete_doc'];
    mysqli_query($conn, "DELETE FROM doctor WHERE docID='$id'");
    header("Location: managehealthcare.php");
    exit;
}

// Delete Nurse
if (isset($_GET['delete_nurse'])) {
    $id = $_GET['delete_nurse'];
    mysqli_query($conn, "DELETE FROM nurse WHERE nurseID='$id'");
    header("Location: managehealthcare.php");
    exit;
}

// Edit Doctor
$editDocData = null;
if (isset($_GET['edit_doc'])) {
    $id = $_GET['edit_doc'];
    $result = mysqli_query($conn, "SELECT * FROM doctor WHERE docID='$id'");
    $editDocData = mysqli_fetch_assoc($result);
}

// Update Doctor
if (isset($_POST['update_doctor'])) {
    $id = $_POST['docID'];
    $name = $_POST['docName'];
    $email = $_POST['docEmail'];
    $password = $_POST['docPassword'];
    $phone = $_POST['docPhone'];
    $roles = $_POST['roles'];
    $spec = $_POST['specialization'];

    $sql = "UPDATE doctor SET 
            docName = '$name', 
            docEmail = '$email', 
            docPassword = '$password', 
            docPhone = '$phone', 
            roles = '$roles', 
            specialization = '$spec' 
            WHERE docID = '$id'";
    mysqli_query($conn, $sql);
    header("Location: managehealthcare.php");
    exit;
}

$editDocData = null;
if (isset($_GET['edit_doc'])) {
    $id = $_GET['edit_doc'];
    $result = mysqli_query($conn, "SELECT * FROM doctor WHERE docID='$id'");
    $editDocData = mysqli_fetch_assoc($result);
}

// Fetch nurse data
$editNurseData = null;
if (isset($_GET['edit_nurse'])) {
    $id = $_GET['edit_nurse'];
    $result = mysqli_query($conn, "SELECT * FROM nurse WHERE nurseID='$id'");
    $editNurseData = mysqli_fetch_assoc($result);
}

// Update nurse
if (isset($_POST['update_nurse'])) {
    $id = $_POST['nurseID'];
    $name = $_POST['nurseName'];
    $email = $_POST['nurseEmail'];
    $password = $_POST['nursePassword'];
    $phone = $_POST['nursePhone'];

    $sql = "UPDATE nurse SET 
            nurseName = '$name', 
            nurseEmail = '$email', 
            nursePassword = '$password', 
            nursePhone = '$phone' 
            WHERE nurseID = '$id'";
    mysqli_query($conn, $sql);
    header("Location: managehealthcare.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Healthcare Providers</title>
  <style>

    
    body {
      font-family: Arial, sans-serif;
      padding: 20px;
      background: #f4f4f4;
    }
    .tabs {
      display: flex;
      margin-bottom: 20px;
    }
    .tab-btn {
      padding: 10px 20px;
      border: 1px solid #ccc;
      cursor: pointer;
      background-color:rgb(198, 202, 202);
      margin-right: 5px;
    }
    .tab-btn.active {
      background-color: #a076f7;
      font-weight: bold;
      color: white
    }
    .tab-section {
      display: none;
      background: #fff;
      padding: 20px;
      border: 1px solid #ddd;
    }
    .tab-section.active {
      display: block;
    }
    form {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px;
      margin-bottom: 20px;
    }
    .form-control {
      padding: 8px;
      border: 1px solid rgb(165, 165, 165);
      border-radius: 5px;
    }
    .btn {
      background-color: #28a745;
      color: white;
      cursor: pointer;
      font-weight: bold;
    }
    .btn:hover {
      background-color: #218838;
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
    .delete-btn {
      background: red;
      color: white;
      padding: 5px 10px;
      border-radius: 5px;
      text-decoration: none;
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
  <script>
    function showTab(tabId, btn) {
      document.querySelectorAll('.tab-section').forEach(tab => tab.classList.remove('active'));
      document.getElementById(tabId).classList.add('active');

      document.querySelectorAll('.tab-btn').forEach(button => button.classList.remove('active'));
      btn.classList.add('active');
    }
  </script> 
</head>
<body>

 <!-- Main Content -->
    <main class="main-content">

<!-- Dashboard Content -->
      <div class="content-container">

        <div class="content-form">
  <div class="container">
        <div class="header">
          <div class="header-left">
            <div class="icon">👨🏼‍💻</div>
            <h1>Manage Healthcare</h1>
          </div>
        </div>

<!-- Tab Buttons -->
<div class="tabs">
  <div class="tab-btn active" onclick="showTab('doctorTab', this)">Doctors</div>
  <div class="tab-btn" onclick="showTab('nurseTab', this)">Nurses</div>
</div>

<!-- Doctor Section -->
<div id="doctorTab" class="tab-section active">
  <h2>Doctors</h2>
  <form method="POST">
    <input type="text" name="docID" placeholder="Doctor ID" class="form-control" required>
    <input type="text" name="docName" placeholder="Name" class="form-control" required>
    <input type="email" name="docEmail" placeholder="Email" class="form-control" required>
    <input type="text" name="docPassword" placeholder="Password" class="form-control" required>
    <input type="text" name="docPhone" placeholder="Phone" class="form-control">
    <select name="roles" class="form-control" required>
      <option value="">Select Role</option>
      <option value="Doctor">Doctor</option>
      <option value="Specialist">Specialist</option>
    </select>
    <select name="specialization" class="form-control">
      <option value="">Select Specialization</option>
      <option value="Psikiatrik">Psikiatrik</option>
      <option value="Dietetik">Dietetik</option>
      <option value="Dermatology">Dermatology</option>
      <option value="Family Physicians">Family Physicians</option>
    </select>
    <button type="submit" name="add_doctor" class="form-control btn">Add Doctor</button>
  </form>

  <table>
    <tr>
      <th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Specialization</th><th>Action</th>
    </tr>
    <?php
    $result = mysqli_query($conn, "SELECT * FROM doctor");
    while ($row = mysqli_fetch_assoc($result)) {
      echo "<tr>
              <td>{$row['docID']}</td>
              <td>{$row['docName']}</td>
              <td>{$row['docEmail']}</td>
              <td>{$row['docPhone']}</td>
              <td>{$row['roles']}</td>
              <td>{$row['specialization']}</td>
              <td>
  <a href='?edit_doc={$row['docID']}' class='btn-edit' style='background:#10b981;color:white;padding:5px 10px;border-radius:5px;'>Edit</a>
  <a href='?delete_doc={$row['docID']}' class='delete-btn' onclick='return confirm(\"Delete this doctor?\")'>Delete</a>
</td>
</tr>";
    }
    ?>
  </table>
</div>

<!-- Nurse Section -->
<div id="nurseTab" class="tab-section">
  <h2>Nurses</h2>
  <form method="POST">
    <input type="text" name="nurseID" placeholder="Nurse ID" class="form-control" required>
    <input type="text" name="nurseName" placeholder="Name" class="form-control" required>
    <input type="email" name="nurseEmail" placeholder="Email" class="form-control" required>
    <input type="text" name="nursePassword" placeholder="Password" class="form-control" required>
    <input type="text" name="nursePhone" placeholder="Phone" class="form-control" required>
    <button type="submit" name="add_nurse" class="form-control btn">Add Nurse</button>
  </form>

  <table>
    <tr>
      <th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Action</th>
    </tr>
    <?php
    $result = mysqli_query($conn, "SELECT * FROM nurse");
    while ($row = mysqli_fetch_assoc($result)) {
      echo "<tr>
              <td>{$row['nurseID']}</td>
              <td>{$row['nurseName']}</td>
              <td>{$row['nurseEmail']}</td>
              <td>{$row['nursePhone']}</td>
              <td>
  <a href='?edit_nurse={$row['nurseID']}' class='btn-edit' style='background:#10b981;color:white;padding:5px 10px;border-radius:5px;'>Edit</a>
  <a href='?delete_nurse={$row['nurseID']}' class='delete-btn' onclick='return confirm(\"Delete this nurse?\")'>Delete</a>
</td>
</tr>";
    }
    ?>
  </table>
</div>

<?php if ($editDocData): ?>
<div id="editDoctorModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
  <div class="bg-white rounded p-6 w-full max-w-md">
    <h2 class="text-xl font-semibold mb-4">Edit Doctor</h2>
    <form method="POST">
      <input type="hidden" name="update_doctor" value="1">
      <input type="hidden" name="docID" value="<?= $editDocData['docID'] ?>">

      <div class="mb-2">
        <label>Name</label>
        <input type="text" name="docName" value="<?= htmlspecialchars($editDocData['docName']) ?>" class="w-full px-3 py-2 border rounded" required>
      </div>
      <div class="mb-2">
        <label>Email</label>
        <input type="email" name="docEmail" value="<?= htmlspecialchars($editDocData['docEmail']) ?>" class="w-full px-3 py-2 border rounded" required>
      </div>
      <div class="mb-2">
        <label>Password</label>
        <input type="text" name="docPassword" value="<?= htmlspecialchars($editDocData['docPassword']) ?>" class="w-full px-3 py-2 border rounded" required>
      </div>
      <div class="mb-2">
        <label>Phone</label>
        <input type="text" name="docPhone" value="<?= htmlspecialchars($editDocData['docPhone']) ?>" class="w-full px-3 py-2 border rounded">
      </div>
      <div class="mb-2">
        <label>Role</label>
        <select name="roles" class="w-full px-3 py-2 border rounded" required>
          <option value="Doctor" <?= $editDocData['roles'] == 'Doctor' ? 'selected' : '' ?>>Doctor</option>
          <option value="Specialist" <?= $editDocData['roles'] == 'Specialist' ? 'selected' : '' ?>>Specialist</option>
        </select>
      </div>
      <div class="mb-4">
        <label>Specialization</label>
        <select name="specialization" class="w-full px-3 py-2 border rounded">
          <option value="">Select Specialization</option>
          <option value="Psikiatrik" <?= $editDocData['specialization'] == 'Psikiatrik' ? 'selected' : '' ?>>Psikiatrik</option>
          <option value="Dietetik" <?= $editDocData['specialization'] == 'Dietetik' ? 'selected' : '' ?>>Dietetik</option>
          <option value="Dermatology" <?= $editDocData['specialization'] == 'Dermatology' ? 'selected' : '' ?>>Dermatology</option>
          <option value="Family Physicians" <?= $editDocData['specialization'] == 'Family Physicians' ? 'selected' : '' ?>>Family Physicians</option>
        </select>
      </div>

      <div class="flex justify-end space-x-2">
        <a href="managehealthcare.php" class="bg-gray-400 text-white px-4 py-2 rounded">Cancel</a>
        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Update</button>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

<?php if ($editNurseData): ?>
<div id="editNurseModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
  <div class="bg-white rounded p-6 w-full max-w-md">
    <h2 class="text-xl font-semibold mb-4">Edit Nurse</h2>
    <form method="POST">
      <input type="hidden" name="update_nurse" value="1">
      <input type="hidden" name="nurseID" value="<?= $editNurseData['nurseID'] ?>">

      <div class="mb-2">
        <label>Name</label>
        <input type="text" name="nurseName" value="<?= htmlspecialchars($editNurseData['nurseName']) ?>" class="w-full px-3 py-2 border rounded" required>
      </div>
      <div class="mb-2">
        <label>Email</label>
        <input type="email" name="nurseEmail" value="<?= htmlspecialchars($editNurseData['nurseEmail']) ?>" class="w-full px-3 py-2 border rounded" required>
      </div>
      <div class="mb-2">
        <label>Password</label>
        <input type="text" name="nursePassword" value="<?= htmlspecialchars($editNurseData['nursePassword']) ?>" class="w-full px-3 py-2 border rounded" required>
      </div>
      <div class="mb-4">
        <label>Phone</label>
        <input type="text" name="nursePhone" value="<?= htmlspecialchars($editNurseData['nursePhone']) ?>" class="w-full px-3 py-2 border rounded" required>
      </div>

      <div class="flex justify-end space-x-2">
        <a href="managehealthcare.php" class="bg-gray-400 text-white px-4 py-2 rounded">Cancel</a>
        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Update</button>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>


</body>
</html>