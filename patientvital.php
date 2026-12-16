<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ehr";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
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

</head>
<style>
    /* General */
    body.body-bg {
    background-color: #f3f4f6;
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    }

    .layout {
    display: flex;
    min-height: 100vh;
    }

    /* Sidebar */
    .sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 250px;
    height: 100vh;
    background-color: white;
    color: #8c52ff;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding-top: 20px;
    box-shadow: 2px 0 8px rgba(0, 0, 0, 0.3);
    z-index: 1000;
  }


    .highlight {
    color: #bee3f8;
    }

    .nav-list {
    list-style: none;
    padding: 0;
    margin: 0;
    font-size: 15px;
    }

    .nav-item {
    padding: 12px 20px;
    margin: 0;
    display: flex;
    align-items: center;
    }

    .nav-item:hover {
    background-color: #a7f3d0;
    border-radius: 5px;
    }


    .nav-item i {
  margin-right: 10px;
    }

    .sidebar-footer {
    padding: 16px;
    border-top: 1px solid rgba(214, 53, 247, 0.3);
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-top: auto; /* This will push the footer to the bottom */
    font-size: 15px;
}
    


    /* Top Bar */
    .topbar {
    position: fixed;
    top: 0;
    left: 250px; /* sebab sidebar lebar 250px */
    right: 0;
    height: 70px; /* sesuaikan ikut ketinggian sebenar */
    background-color: rgb(99, 196, 176);
    padding: 16px 24px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    z-index: 1001;
  }

    .welcome-message {
    flex: 1; /* Allow it to take available space */
    color: black;
    font-size: 30px;
    font-weight: bold;
    margin-right: 20px; /* Adjust distance from search */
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

    .admin-profile {
    display: flex;
    align-items: center;
    gap: 12px;
    }

    .admin-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    border: 2px solid #71B4A7;
    }


    .admin-role {
    font-size: 20px;
    color:black;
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

.content-container {
    padding: 24px;
    overflow-y: auto;
    }


    /* Slide Form */
    .slide-form {
      position: fixed;
      top: 70px;
      right: -400px;
      width: 400px;
      height: 100%;
      background-color: #fff;
      box-shadow: -2px 0 10px rgba(0,0,0,0.2);
      padding: 20px;
      transition: right 0.4s ease;
      z-index: 1002;
    }

    .slide-form.active {
      right: 0;
    }
  </style>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>MyEHR Admin Dashboard</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body class="body-bg">
  <div class="layout">

    <!-- Sidebar -->
    <aside class="sidebar">
    <img src="photo/MyEHRlogo.png" alt="Logo">
    <nav class="nav-section"> 
        <ul class="nav-list">
        <li><a href="nursedashboard.php" class="nav-item"><i class="fas fa-chart-line"></i> Dashboard</a></li>
        <li><a href="vital.php" class="nav-item"><i class="fas fa-users-cog"></i> Vitals and Biometric</a></li>
        </ul>
    </nav>
    <div class="sidebar-footer">
        <a href="#" class="nav-item"><i class="fas fa-cog"></i> Settings</a>
        <a href="login.php" class="nav-item"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
    </aside>


    <!-- Main Content -->
    <main class="main-content">

    <!-- Top Bar -->
    <header class="topbar">
      <div class="welcome-message">
        <p class="welcome-text">Welcome, Moni Roy</p> <!-- Replace Moni Roy with dynamic name from login -->
      </div>
      <div class="search-container">
        <input type="text" placeholder="Search Patient" class="search-input" />
      </div>
      <div class="admin-profile">
        <div class="admin-text">
          <p class="admin-role">Admin</p>
        </div>
        <img src="https://i.pravatar.cc/40?img=1" alt="Profile" class="admin-avatar" />
      </div>
    </header>

    
    <!-- Dashboard Content -->
    <div class="content-container p-6">

      <!-- Vitals Cards -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
        <!-- Blood Pressure -->
        <div class="bg-white rounded-xl shadow-md p-4 flex items-center justify-between">
          <div>
            <p class="text-sm text-gray-500 font-medium">Blood Pressure</p>
            <p class="text-2xl font-bold text-gray-800">127/80</p>
            <p class="text-sm text-gray-500">mm Hg</p>
          </div>
          <div class="text-red-500 text-3xl"><i class="fas fa-heart-pulse"></i></div>
        </div>

        <!-- Heart Rate -->
        <div class="bg-white rounded-xl shadow-md p-4 flex items-center justify-between">
          <div>
            <p class="text-sm text-gray-500 font-medium">Heart Rate</p>
            <p class="text-2xl font-bold text-red-600">120</p>
            <p class="text-sm text-gray-500">beats/min</p>
          </div>
          <div class="text-pink-500 text-3xl"><i class="fas fa-heartbeat"></i></div>
        </div>

        <!-- Temperature -->
        <div class="bg-white rounded-xl shadow-md p-4 flex items-center justify-between">
          <div>
            <p class="text-sm text-gray-500 font-medium">Temperature</p>
            <p class="text-2xl font-bold text-gray-800">37</p>
            <p class="text-sm text-gray-500">°C</p>
          </div>
          <div class="text-yellow-500 text-3xl"><i class="fas fa-thermometer-half"></i></div>
        </div>

        <!-- BMI -->
        <div class="bg-white rounded-xl shadow-md p-4 flex items-center justify-between">
          <div>
            <p class="text-sm text-gray-500 font-medium">BMI</p>
            <p class="text-2xl font-bold text-green-600">23.5</p>
            <p class="text-sm text-gray-500">Normal</p>
          </div>
          <div class="text-green-500 text-3xl"><i class="fas fa-weight"></i></div>
        </div>
      </div>

      <!-- Table + Button -->
      <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-bold">Vital Sign Records</h2>
        <button onclick="toggleForm()" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
          <i class="fas fa-plus mr-1"></i> Add Vital
        </button>
      </div>

      <table class="w-full bg-white rounded shadow overflow-hidden text-sm">
        <thead class="bg-gray-100 text-left">
          <tr>
            <th class="px-4 py-2">Date</th>
            <th class="px-4 py-2">Blood Pressure</th>
            <th class="px-4 py-2">Heart Rate</th>
            <th class="px-4 py-2">Temperature</th>
            <th class="px-4 py-2">BMI</th>
            <th class="px-4 py-2">Nurse</th>
          </tr>
        </thead>
        <tbody>
          <tr class="border-t">
            <td class="px-4 py-2">2025-05-12</td>
            <td class="px-4 py-2">127/80</td>
            <td class="px-4 py-2">120</td>
            <td class="px-4 py-2">37</td>
            <td class="px-4 py-2">23.5</td>
            <td class="px-4 py-2">Nurse Ayu</td>
          </tr>
          <!-- Add more rows as needed -->
        </tbody>
      </table>
    </div>

    <!-- Slide Form -->
    <div id="vitalForm" class="slide-form">
      <h3 class="text-xl font-bold mb-4">Add Vital Sign</h3>
      <form>
        <div class="mb-4">
          <label class="block text-sm font-medium">Blood Pressure</label>
          <input type="text" class="w-full border px-3 py-2 rounded" placeholder="e.g., 120/80" />
        </div>
        <div class="mb-4">
          <label class="block text-sm font-medium">Heart Rate</label>
          <input type="number" class="w-full border px-3 py-2 rounded" placeholder="e.g., 75" />
        </div>
        <div class="mb-4">
          <label class="block text-sm font-medium">Temperature (°C)</label>
          <input type="number" class="w-full border px-3 py-2 rounded" placeholder="e.g., 36.5" />
        </div>
        <div class="mb-4">
          <label class="block text-sm font-medium">BMI</label>
          <input type="number" class="w-full border px-3 py-2 rounded" placeholder="e.g., 22.5" />
        </div>
        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Save</button>
        <button type="button" onclick="toggleForm()" class="ml-2 text-gray-500">Cancel</button>
      </form>
    </div>

  </main>
</div>

<script>
  function toggleForm() {
    document.getElementById('vitalForm').classList.toggle('active');
  }
</script>



</div>
</body>
</html>

