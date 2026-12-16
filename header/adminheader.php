<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}
$adminName = isset($_SESSION['adminName']) ? $_SESSION['adminName'] : 'admin';
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>MyEHR Admin </title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<style>

    .admin-icon {
  font-size: 28px;
  color: white;
  background-color: #71B4A7;
  padding: 10px;
  border-radius: 50%;
  border: 2px solid #fff;
  }
    /* General */
    body.body-bg {
    background-color:rgb(247, 234, 255);
      font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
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
    height: 70px;
    background: linear-gradient(90deg, #a076f7, #c3afff);
    padding: 16px 24px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    z-index: 1001;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
  }

  .welcome-message {
    display: flex;
    align-items: center;
    gap: 10px;
    color: white;
    font-size: 22px;
    font-weight: bold;
    text-decoration: none; /* buang underline */
  }

  .welcome-message i {
    font-size: 26px;
    color: white;
  }

  .admin-profile {
    display: flex;
    align-items: center;
    gap: 12px;
    transition: transform 0.2s ease;
  }

  .admin-profile:hover {
    transform: scale(1.05);
  }

  .admin-text {
    text-align: right;
    color: white;
  }

  .admin-role {
    font-size: 16px;
    font-weight: 500;
    color: white;
  }

  .admin-profile i {
    font-size: 28px;
    color: white;
  }

    /* Content */
    .main-content {
    margin-left: 250px; 
    margin-top: 70px;  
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

</style>
<body class="body-bg">
  <div class="layout">

<aside class="sidebar">
<img src="photo/MyEHRlogo.png" alt="Logo">
<nav class="nav-section"> 
<ul class="nav-list">
<li><a href="admindashboard.php" class="nav-item"><i class="fas fa-chart-line"></i> Dashboard</a></li>
<li>
<button
    onclick="toggleListMenu()"
    class="nav-item flex justify-between items-center w-full"
  >
    <span><i class="fas fa-user-plus"></i> Register Patient</span>
    <i id="list-chevron" class="fas fa-chevron-down text-sm transition-transform duration-200"></i>
  </button>
  <ul id="list-submenu" class="hidden flex flex-col pl-8 mt-1 space-y-1 text-gray-700">
    <li>
      <a href="patientregister.php" class="nav-item hover:bg-green-100 rounded">Add Patient</a>
    </li>
    <li>
      <a href="adminpatientlist.php" class="nav-item hover:bg-green-100 rounded">List of Patient</a>
    </li>
</ul>
</li>
<li>
<button
    onclick="toggleRecommendMenu()"
    class="nav-item flex justify-between items-center w-full"
  >
    <span><i class="fas fa-calendar-check"></i> Appointment</span>
    <i id="recommend-chevron" class="fas fa-chevron-down text-sm transition-transform duration-200"></i>
  </button>
  <ul id="recommend-submenu" class="hidden flex flex-col pl-8 mt-1 space-y-1 text-gray-700">
    <li>
      <a href="appointment.php" class="nav-item hover:bg-green-100 rounded">View Appointment</a>
    </li>
    <li>
      <a href="adminviewrequest.php" class="nav-item hover:bg-green-100 rounded">Appointment Requests</a>
    </li>
</ul>
</li>
<li><a href="admintelehealth.php" class="nav-item"><i class="fas fa-video"></i> Telehealth Request</a></li>
<li><a href="usermanagement.php" class="nav-item"><i class="fas fa-users-cog"></i> User Management</a></li>
</ul>
</nav>

<script>
function toggleRecommendMenu() {
  const submenu = document.getElementById('recommend-submenu');
  const chevron = document.getElementById('recommend-chevron');
  submenu.classList.toggle('hidden');
  chevron.classList.toggle('rotate-180'); // icon turun naik
}
function toggleListMenu() {
  const submenu = document.getElementById('list-submenu');
  const chevron = document.getElementById('list-chevron');
  submenu.classList.toggle('hidden');
  chevron.classList.toggle('rotate-180'); // icon turun naik
}
</script>

<div class="sidebar-footer">
<a href="login.php" class="nav-item"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>
</aside>



<!-- Top Bar -->
<header class="topbar">
  <div class="welcome-message">
    <i class="fas fa-hand-sparkles"></i>
    <p>Hello, Welcome <?= htmlspecialchars($adminName) ?>!</p>
  </div>

  <div class="admin-profile">
    <div class="admin-text">
      <p class="admin-role">Role: Admin</p>
    </div>
    <i class="fas fa-user-shield admin-icon"></i>
  </div>
</header>


</div>
</body>
</html>

