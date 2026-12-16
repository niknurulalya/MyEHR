<?php
include("db.php");
include 'header/adminheader.php';

// Add Admin
if (isset($_POST['add_admin'])) {
    $id = $_POST['adminID'];
    $name = $_POST['adminName'];
    $email = $_POST['adminEmail'];
    $password = $_POST['adminPassword'];
    $phone = $_POST['adminPhone'];

    $sql = "INSERT INTO admin (adminID, adminName, adminEmail, adminPassword, adminPhone)
            VALUES ('$id', '$name', '$email', '$password', '$phone')";
    mysqli_query($conn, $sql);
    header("Location: manageadmin.php");
    exit;
}

// Update Admin
if (isset($_POST['update_admin'])) {
    $id = $_POST['adminID'];
    $name = $_POST['adminName'];
    $email = $_POST['adminEmail'];
    $password = $_POST['adminPassword'];
    $phone = $_POST['adminPhone'];

    $sql = "UPDATE admin SET 
            adminID = '$id', 
            adminName = '$name', 
            adminEmail = '$email', 
            adminPassword = '$password', 
            adminPhone = '$phone' 
            WHERE adminID = '$id'";
    mysqli_query($conn, $sql);
    header("Location: manageadmin.php");
    exit;
}

// Delete Admin
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM admin WHERE adminID='$id'");
    header("Location: manageadmin.php");
    exit;
}

// For edit form
$editData = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $result = mysqli_query($conn, "SELECT * FROM admin WHERE adminID='$id'");
    $editData = mysqli_fetch_assoc($result);
}

if (isset($_POST['cancel'])) {
    header("Location: manageadmin.php"); 
    exit;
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
  
    .container {
      max-width: 1300px;
      margin: auto;
      padding: 25px;
 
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
      }

    h2 {
      font-size: 26px; 
      font-weight: bold; 
      margin-bottom: 20px;
      color: #2c3e50;
    }
 
    .search-container {
    width: 50%;
    }

    .search-input {
    width: 60%;
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #ccc;
    outline: none;
    }

 
    .dashboard-title {
    font-size: 40px;
    font-weight: bold;
    }

    /* Content */
    .main-content {
    margin-left: 250px; /* sama macam lebar sidebar */
    margin-top: 70px;   /* sama macam tinggi topbar */
    flex: 1;
    display: flex;
    flex-direction: column;
  }

    .content-container {
    padding: 24px;
    overflow-y: auto;
    }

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

/* Registration Form Container */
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
            <h1>Manage Admin</h1>
          </div>
        </div>

        <!-- Search Section -->
<div class="search-box">
  <form action="#" method="GET" class="search-form">
    <label for="searchName" class="search-label">Name:</label>
    <input type="text" id="searchName" name="name" placeholder="Enter name" class="search-input" />
    <button type="submit" class="search-button">Search</button>
  </form>
</div>

<br>
   <!-- Add Admin Button -->
<div class="mb-4">
<button onclick="toggleModal()" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-soft green-700">
  + Add Admin
</button>
</div>
<!-- User Table -->
<div class="table-wrapper">
 <!-- User Table -->
<table style="width: 100%; border-collapse: collapse; background: #fff;">
  <thead>
    <tr style="background-color: #a076f7; color: white;">
      <th style="padding: 10px; border: 1px solid #ccc; text-align: left;">ID</th>
      <th style="padding: 10px; border: 1px solid #ccc; text-align: left;">Name</th>
      <th style="padding: 10px; border: 1px solid #ccc; text-align: left;">Email</th>
      <th style="padding: 10px; border: 1px solid #ccc; text-align: left;">Password</th>
      <th style="padding: 10px; border: 1px solid #ccc; text-align: left;">Phone</th>
      <th style="padding: 10px; border: 1px solid #ccc; text-align: left;">Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php
    $searchName = isset($_GET['name']) ? mysqli_real_escape_string($conn, $_GET['name']) : '';
    $sql = "SELECT * FROM admin";
    if (!empty($searchName)) {
        $sql .= " WHERE adminName LIKE '%$searchName%'";
    }
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td style='padding: 10px; border: 1px solid #ccc;'>{$row['adminID']}</td>
                    <td style='padding: 10px; border: 1px solid #ccc;'>{$row['adminName']}</td>
                    <td style='padding: 10px; border: 1px solid #ccc;'>{$row['adminEmail']}</td>
                    <td style='padding: 10px; border: 1px solid #ccc;'>{$row['adminPassword']}</td>
                    <td style='padding: 10px; border: 1px solid #ccc;'>{$row['adminPhone']}</td>
                    <td style='padding: 10px; border: 1px solid #ccc;'>
                      <a href='?edit={$row['adminID']}' class='btn-edit' style='background:#10b981;color:white;padding:5px 10px;border-radius:5px;'>Edit</a>
                      <a href='?delete={$row['adminID']}' class='delete-btn' style='background:red;color:white;padding:5px 10px;border-radius:5px;' onclick='return confirm(\"Delete this admin?\")'>Delete</a>
                    </td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='6' style='padding: 10px; text-align: center;'>No admin found.</td></tr>";
    }
    ?>
  </tbody>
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

    <!-- Edit Admin Modal -->
    <?php if ($editData): ?>
<div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-60">
  <div class="bg-white rounded p-6 w-full max-w-md transform translate-x-20 translate-y-8">
            <h2 class="text-xl font-semibold mb-4">Edit Admin</h2>
            <form method="POST">
                <input type="hidden" name="update_admin" value="1">
                <input type="hidden" name="adminID" value="<?= $editData['adminID'] ?>">
                <div class="mb-2">
                    <label>Name</label>
                    <input type="text" name="adminName" value="<?= htmlspecialchars($editData['adminName']) ?>" class="w-full px-3 py-2 border rounded" required>
                </div>
                <div class="mb-2">
                    <label>Email</label>
                    <input type="email" name="adminEmail" value="<?= htmlspecialchars($editData['adminEmail']) ?>" class="w-full px-3 py-2 border rounded" required>
                </div>
                <div class="mb-2">
                    <label>Password</label>
                    <input type="text" name="adminPassword" value="<?= htmlspecialchars($editData['adminPassword']) ?>" class="w-full px-3 py-2 border rounded" required>
                </div>
                <div class="mb-4">
                    <label>Phone</label>
                    <input type="text" name="adminPhone" value="<?= htmlspecialchars($editData['adminPhone']) ?>" class="w-full px-3 py-2 border rounded" required>
                </div>
                <div class="flex justify-end space-x-2">
                    <a href="manageadmin.php" class="bg-gray-400 text-white px-4 py-2 rounded">Cancel</a>
                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Update</button>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>

</body>
</html>