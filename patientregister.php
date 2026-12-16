<?php
include 'db.php';
include 'header/adminheader.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $id = $_POST['patientID'];
  $fullname = $_POST['patientFullname'];
  $gender = $_POST['patientGender'];
  $dob = $_POST['patientDOB'];
  $address = $_POST['patientAddress'];
  $phone = $_POST['patientPhone'];
  $email = $_POST['patientEmail'];
  $password = $_POST['patientPassword'];

  $query = "INSERT INTO patient (patientID, patientFullname, patientGender, patientDOB, patientAddress, patientPhone, patientEmail, patientPassword)
        VALUES ('$id', '$fullname', '$gender', '$dob', '$address', '$phone', '$email', '$password')";

  if (mysqli_query($conn, $query)) {
    echo "<script>alert('Patient registered successfully'); window.location.href='patientregister.php';</script>";
  } else {
    echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Patient Registration</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f6f8;
      margin: 0;
      padding: 0;
    }

  .registration-form {
    max-width: 1000px;
    width: 95%;
    margin: 30px auto;
    background-color: white;
    padding: 2rem;
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  }

  .section-title {
  margin-top: 30px;
  margin-bottom: 10px;
  font-size: 25px;
  color:#8c52ff;
  border-bottom: 2px solid #e5e7eb;
  padding-bottom: 5px;
  font-weight: bold;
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
      font-size: 24px;
      margin-left: 15px;
      color: #374151;
    }

    .form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
    }

    label {
      display: block;
      margin-bottom: 5px;
      font-weight: 600;
    }

    input[type="text"],
    input[type="date"],
    input[type="tel"],
    input[type="email"],
    select {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }

    .button-group {
      text-align: right;
      margin-top: 30px;
    }

    .button {
      padding: 10px 20px;
      margin-left: 10px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }

    .btn-cancel {
      background-color: #e5e7eb;
    }

    .btn-submit {
      background-color: #10b981;
      color: white;
    }

    @media (max-width: 600px) {
      .form-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>

<main class="main-content">
  <div class="registration-form">
    <div class="header">
      <div class="icon">📋</div>
      <h1>Patient Registration</h1>
    </div>

    <form action="" method="POST">
        <!-- Contact Section -->
  <h3 class="section-title">DETAILS</h3>
  <div class="form-grid">
    <div>
      <label>Identification Card (IC)</label>
      <input type="text" name="patientID" required>
    </div>
    <div>
      <label>Full Name</label>
      <input type="text" name="patientFullname" required>
    </div>
    <div>
      <label>Gender</label>
      <select name="patientGender" required>
        <option value="">Select</option>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
      </select>
    </div>
    <div>
      <label>Date of Birth</label>
      <input type="date" name="patientDOB" required>
    </div>
    <div>
      <label>Address</label>
      <input type="text" name="patientAddress">
    </div>
    <div>
      <label>Phone Number</label>
      <input type="tel" name="patientPhone">
    </div>
  </div>



  <!-- Account Section -->
  <h3 class="section-title">ACCOUNT</h3>
  <div class="form-grid">
    <div>
      <label>Email</label>
      <input type="email" name="patientEmail">
    </div>
    <div>
      <label>Password</label>
      <input type="text" name="patientPassword">
    </div>
  </div>

  <div class="button-group">
    <button type="reset" class="button btn-cancel">Cancel</button>
    <button type="submit" class="button btn-submit">Register</button>
  </div>
</form>

  </div>
</main>

</body>
</html>
