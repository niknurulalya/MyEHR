<?php include 'header/adminheader.php';?>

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

    /* User Management Cards */
.user-cards {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 1.5rem;
}

.user-card {
  text-align: center;
  background: linear-gradient(to bottom right, #fdfbfb, #ebedee);
  padding: 30px 20px;
  border-radius: 1rem;
  box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  text-decoration: none;
  min-height: 300px;
}

.user-card:hover {
  transform: scale(1.04);
  box-shadow: 0 10px 24px rgba(0, 0, 0, 0.15);
}

.card-admin {
  background: linear-gradient(135deg, #c3aed6, #e0c3fc);
}

.card-provider {
  background: linear-gradient(135deg, #89f7fe, #66a6ff);
}

.card-patient {
  background: linear-gradient(135deg, #fbc2eb, #a6c1ee);
}

.user-card-img {
  width: 120px;
  margin: 0 auto 16px;
}

.user-card-title {
  font-size: 1.4rem;
  font-weight: 600;
  color: #2f2f2f;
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


    <!-- Main Content -->
    <main class="main-content">

      <!-- Dashboard Content -->
      <div class="content-container">

        <div class="content-form">
  <div class="container">
        <div class="header">
          <div class="header-left">
            <div class="icon">👨🏼‍💻</div>
            <h1>User Management</h1>
          </div>
        </div>

        <div class="user-cards">
          <!-- Admin Card -->
            <a href="manageadmin.php" class="user-card card-admin">
            <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Healthcare Provider" class="user-card-img" />
            <h3 class="user-card-title">Admin</h3>
            </a>

            <!-- Healthcare Provider Card -->
            <a href="managehealthcare.php" class="user-card card-provider">
            <img src="https://cdn-icons-png.flaticon.com/512/3774/3774299.png" alt="Healthcare Provider" class="user-card-img" />
            <h3 class="user-card-title">Healthcare Provider</h3>
            </a>

            <!-- Patient Card -->
            <a href="managepatient.php" class="user-card card-patient">
            <img src="https://cdn-icons-png.flaticon.com/512/5674/5674381.png" alt="Patient" class="user-card-img" />
            <h3 class="user-card-title">Patient</h3>
            </a>
        </div>
        </div>


      </div>
    </main>
  </div>
</body>
</html>

