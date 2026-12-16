<?php include 'header/specialistheader.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Meeting Dashboard</title>
  <style>
    body {
      background: #f3f4f6;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      height: 100vh;
      margin: 0;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    main {
      background: white;
      max-width: 700px;
      width: 100%;
      padding: 30px 40px;
      border-radius: 12px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.1);
      text-align: center;
      margin-left: 200px;

    }
    .heading {
      font-size: 2rem;
      margin-bottom: 1rem;
      font-weight: 700;
    }
    .instruction {
      color: #4b5563;
      margin-bottom: 1.5rem;
      line-height: 1.5;
    }
    .instruction span {
      font-weight: 700;
      color: #2563eb;
    }
    .button-custom {
      background-color: #2563eb;
      color: white;
      font-weight: 700;
      padding: 12px 28px;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      font-size: 1rem;
      box-shadow: 0 4px 12px rgba(37, 99, 235, 0.5);
      transition: background-color 0.3s ease;
    }
    .button-custom:hover {
      background-color: #1d4ed8;
    }
  </style>
</head>
<body> 

  <main>
    <h1 class="heading">Specialist Meeting Dashboard</h1>
    <h1 class="text-lg font-bold">⚠️ READ FIRST ⚠️</h1>
    <p class="instruction">
      1) Press the <span>"Start Meeting"</span> button to start the meeting session.<br/>
      2)<span> Copy the meeting ID</span> that appears and send it to the patient at MEETING CODE. </br>

      <h1 class="text-lg font-bold"> <strong> Attention </strong> </h1>
      <p><strong>DO NOT SAVE THE RECORD BEFORE LEAVE THE MEETING !</strong> </p>
    </p><br>

    <button class="button-custom" onclick="openMeetingTab()">Start Meeting</button>
  </main>

    </div>
<script>
function openMeetingTab() {
  window.open("specialistmeeting.php?action=create", "_blank");
}
</script>

</body>
</html>
