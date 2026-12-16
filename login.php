<?php
session_start();
include('db.php'); 


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  
  $role = $_POST['role'];
  $email = $_POST['email'];
  $password = $_POST['password'];

  // Check the selected role and validate login based on that
  if ($role == 'admin') {
      $query = "SELECT * FROM admin WHERE adminEmail = ? AND adminPassword = ?";
      $stmt = $conn->prepare($query);
      $stmt->bind_param("ss", $email, $password);
      $stmt->execute();
      $result = $stmt->get_result();

      if ($result->num_rows > 0) {
          // Valid admin login
          $_SESSION['role'] = 'admin';
          $_SESSION['email'] = $email;
          $_SESSION['adminID'] = $row['adminID'];        // <-- TAMBAH INI
          $_SESSION['adminName'] = $row['adminName'];    // <-- Optional, kalau nak guna nama
          header('Location: admindashboard.php');
      } else {
          $error = 'Invalid Admin credentials';
      }
  } elseif ($role == 'nurse') {
      $query = "SELECT * FROM nurse WHERE nurseEmail = ? AND nursePassword = ?";
      $stmt = $conn->prepare($query);
      $stmt->bind_param("ss", $email, $password);
      $stmt->execute();
      $result = $stmt->get_result();

      if ($result->num_rows > 0) {
          // Valid nurse login
          $_SESSION['role'] = 'nurse';
          $_SESSION['email'] = $email;
          $_SESSION['nurseID'] = $row['nurseID'];        // <-- TAMBAH INI
          $_SESSION['nurseName'] = $row['nurseName'];    // <-- Optional, kalau nak guna nama
          header('Location: nursedashboard.php');
      } else {
          $error = 'Invalid Nurse credentials';
      }
    } elseif ($role == 'patient') {
        $query = "SELECT * FROM patient WHERE patientEmail = ? AND patientPassword = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ss", $email, $password);
        $stmt->execute();
        $result = $stmt->get_result();

              if ($result->num_rows > 0) {
        // Valid patient login
        $row = $result->fetch_assoc();
        $_SESSION['role'] = 'patient';
        $_SESSION['email'] = $email;
        $_SESSION['patientID'] = $row['patientID'];
        $_SESSION['patientFullname'] = $row['patientFullname']; // <-- TAMBAH INI
        header('Location: patientdashboard.php');
    } else {
            $error = 'Invalid Patient credentials';
        }
    } elseif ($role == 'doctor' || $role == 'specialist') {
  $query = "SELECT * FROM doctor WHERE docEmail = ? AND docPassword = ?";
  $stmt = $conn->prepare($query);
  $stmt->bind_param("ss", $email, $password);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows > 0) {
      $row = $result->fetch_assoc();
      if (strtolower($row['roles']) === strtolower($role)) {
          $_SESSION['role'] = $row['roles'];
          $_SESSION['email'] = $email;
          $_SESSION['docID'] = $row['docID'];        // <-- TAMBAH INI
          $_SESSION['docName'] = $row['docName'];    // <-- Optional, kalau nak guna nama


          if ($row['roles'] == 'Doctor') {
              header('Location: doctordashboard.php');
          } elseif ($row['roles'] == 'Specialist') {
              header('Location: specialistdashboard.php');
          }
      } else {
          $error = 'Incorrect role selected for this account.';
      }
  } else {
      $error = 'Invalid Doctor/Specialist credentials';
  }
}

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<head>
<title>Login Page</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
</head>
<style>

  .input-style {
  width: 100%;
  padding: 12px 14px;
  border: 1px solid #ccc;
  border-radius: 10px;
  margin-bottom: 1rem;
  font-size: 14px;
  transition: 0.3s;
  box-sizing: border-box;
}

.input-style:focus {
  border-color: #8c52ff;
  box-shadow: 0 0 10px rgba(140, 82, 255, 0.25);
}

    body, html {
      margin: 0;
      padding: 0;
      height: 100%;
      background: linear-gradient(135deg, #8c52ff, #5ce1e6);
      font-family: 'Poppins', sans-serif;
      overflow: hidden;
      position: relative;
    }

    .blob1, .blob2 {
      position: absolute;
      border-radius: 50%;
      filter: blur(100px);
      opacity: 0.6;
      z-index: 0;
    }

    .blob1 {
      top: -150px;
      left: -150px;
      width: 400px;
      height: 400px;
      background: linear-gradient(135deg, #8c52ff, #5ce1e6);
    }

    .blob2 {
      bottom: -150px;
      right: -150px;
      width: 400px;
      height: 400px;
      background: linear-gradient(135deg, #5ce1e6, #8c52ff);
    }

    .container {
      display: flex;
      flex-direction: row;
      width: 95%;
      max-width: 960px;
      margin: auto;
      margin-top: 100px;
      position: relative;
      z-index: 1;
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 16px 40px rgba(0, 0, 0, 0.15);
      background: #fff;
    }

    .left-section {
      flex: 1;
      background: linear-gradient(135deg, #5ce1e6,rgb(248, 255, 255), #8c52ff);
      color: white;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      padding: 2rem;
    }

    .left-section img {
      width: 350px;
    }

   .left-section h1 {
    font-size: 2.5rem;
    font-weight: bold;
    text-align: center;
    color: #333;
    -webkit-text-stroke: 1px #fff;
    margin-top: -50px;
    }

    .right-section {
      flex: 1.3;
      padding: 3rem;
    }

    .login-box h2 {
      text-align: center;
      margin-bottom: 2rem;
      color: #333;
    }

    form label {
      font-weight: 500;
      margin: 10px 0 5px;
      display: block;
    }

    .role-options {
      display: flex;
      justify-content: space-between;
      margin-bottom: 1.5rem;
    }

    .role-options label {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 14px;
    }

    form input[type="email"],
    form input[type="password"] {
      width: 100%;
      padding: 12px 14px;
      border: 1px solid #ccc;
      border-radius: 10px;
      margin-bottom: 1rem;
      font-size: 14px;
      transition: 0.3s;
    }

    form input:focus {
      border-color: #8c52ff;
      box-shadow: 0 0 10px rgba(140, 82, 255, 0.25);
    }

    form button {
      width: 100%;
      padding: 14px;
      background: #8c52ff;
      border: none;
      border-radius: 10px;
      color: white;
      font-weight: 600;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s;
    }

    form button:hover {
      background: #6b38cc;
    }

    .error {
      color: red;
      font-size: 0.9rem;
      text-align: center;
      margin-top: 1rem;
    }

    @media (max-width: 768px) {
      .container {
        flex-direction: column;
        margin-top: 2vh;
      }

      .left-section, .right-section {
        flex: none;
        width: 100%;
        text-align: center;
        padding: 2rem;
      }

      .left-section img {
        width: 120px;
      }

      .role-options {
        flex-direction: column;
        align-items: flex-start;
      }
    }

</style>

<div class="container">
<!-- LEFT SECTION -->
<div class="left-section">
  <img src="photo/MyEHRlogo.png" alt="Logo">
  <h1>Welcome to MyEHR</h1>
</div>

<!-- RIGHT SECTION -->
<div class="right-section">
  <div class="login-box">
    <h2>Login</h2>
    <form method="post" action="login.php">
<label for="role">Login As</label>
<select id="role" name="role" class="input-style" required>
    <option value="">-- Select Role --</option>
    <option value="admin">Admin</option>
    <option value="doctor">Doctor</option>
    <option value="specialist">Specialist</option>
    <option value="nurse">Nurse</option>
    <option value="patient">Patient</option>
</select>

<label for="email">Email</label>
<div style="position: relative;">
  <input type="email" id="email" name="email" placeholder="you@example.com" class="input-style" required />
  <i class="fa fa-envelope" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); color: #aaa;"></i>
</div>

<label for="password">Password</label>
<input type="password" id="password" name="password" placeholder="Password" class="input-style" required>

<button type="submit">Login</button>
<?php if (isset($error)) { echo '<div class="error" style="color:red; text-align:center;">' . $error . '</div>'; } ?>
</form>

  </div>
</div>
</div>

</body>
</html>
