<?php
session_start();
include 'db.php';

if (!isset($_SESSION['role'])) {
header("Location: login.php");
exit();
}

$allowed_roles = ['Doctor', 'Specialist', 'Patient'];
if (!in_array($_SESSION['role'], $allowed_roles)) {
echo "Invalid role.";
exit();
}

$role = $_SESSION['role'];

if ($role === 'Doctor' || $role === 'Specialist') {
$docID = $_SESSION['docID'];
$docName = $_SESSION['docName'];
} elseif ($role === 'Patient') {
$patientID = $_SESSION['patientID'];
$patientName = $_SESSION['patientFullname'];
}

if (!isset($_GET['patientID'])) {
echo "No patient selected.";
exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>MyEHR Doctor </title>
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

</style>
<body class="body-bg">
<div class="layout">

<!-- Sidebar -->
<aside class="sidebar">
<img src="photo/MyEHRlogo.png" alt="Logo">
<nav class="nav-section"> 
    <ul class="nav-list">
    <li><a href="patientrecord.php" class="nav-item"><i class="fas fa-chart-line"></i> Patient Summary </a></li>
    <li><a href="medicalhistory.php" class="nav-item"><i class="fas fa-calendar-check"></i> Medical History </a></li>
    <li><a href="visit.php" class="nav-item"><i class="fas fa-calendar-check"></i> Visit </a></li>
    </ul>
</nav>

<div class="sidebar-footer">
    <a href="#" class="nav-item"><i class="fas fa-cog"></i> Back </a>
</div>
</aside>

<!-- Top Bar -->
<header class="topbar">
    <div class="welcome-message">
    <p class="welcome-text">Welcome, <?= htmlspecialchars($docName) ?></p>
    </div>
    <div class="search-container">
    <form action="searchpatient.php" method="GET">
        <input type="text" name="patientFullname" placeholder="Search Patient" class="search-input" required />
    </form>
    </div>
</header>

</div>
</body>
</html>

