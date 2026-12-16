<?php include 'header/patientheader.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Patient Video Meeting</title>
  <script src="https://cdn.jsdelivr.net/npm/peerjs@1.5.4/dist/peerjs.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <script src="js/room.js" defer></script>
</head>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f5f5f5;
      margin: 0;
      padding: 0;
    }

    main {
      padding: 60px 30px 30px 270px;
    }

    h2 {
      color: #047857; /* green-700 */
      font-weight: bold;
      font-size: 2.25rem;
      margin-bottom: 1rem;
      text-align: center;
    }

    .input-call {
      text-align: center;
      margin-bottom: 30px;
    }

    #peer-id-to-call {
      padding: 10px;
      font-size: 16px;
      width: 250px;
      border-radius: 6px;
      border: 1px solid #ccc;
    }

    #call-btn {
      padding: 10px 20px;
      background-color: #43a047;
      color: white;
      border: none;
      border-radius: 6px;
      font-weight: bold;
      cursor: pointer;
      margin-left: 10px;
    }

    #call-btn:hover {
      background-color: #2e7d32;
    }

    .video-container {
      width: 100%;
      max-width: 2000;
      margin: 0 auto;
      background: white;
      border-radius: 24px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.1);
      padding: 24px;
      display: flex;
      gap: 15px;
      justify-content: center;
      align-items: center;
      flex-wrap: wrap;
    }

    .video-box {
      flex: 1 1 45%;
      display: flex;
      flex-direction: column;
      align-items: center;
      position: relative;
    }

    .video-label {
      font-weight: bold;
      margin-bottom: 8px;
      font-size: 16px;
      color: #444;
    }

    video {
      width: 100%;
      height: auto;
      border: 4px solid #4caf50;
      border-radius: 12px;
      background-color: black;
    }

    .video-controls {
      margin-top: 10px;
    }

    .video-controls button {
      background-color: #e5e7eb;
      border: none;
      padding: 10px 14px;
      border-radius: 50%;
      font-size: 16px;
      margin: 0 5px;
      cursor: pointer;
      transition: background-color 0.3s;
    }

    .video-controls button:hover {
      background-color: #d1d5db;
    }

    .video-controls i {
      color: #374151;
    }

    #end-call {
  background-color: #dc2626;
}

#end-call:hover {
  background-color: #b91c1c;
}



  </style>
</head>

<body>
<main>
  <br><h2>MyEHR Video Call</h2>

  <div class="input-call">
    <input type="text" id="peer-id-to-call" placeholder="Enter room ID to call">
    <button id="call-btn">Call</button>
  </div>

  <div class="video-container">
    <div class="video-box">
      <div class="video-label">Your Video</div>
      <video id="local-video" autoplay muted playsinline></video>
      <div class="video-controls">
  <button id="toggle-mic" title="Toggle Mic"><i class="fas fa-microphone"></i></button>
  <button id="toggle-camera" title="Toggle Camera"><i class="fas fa-video"></i></button>
  <button id="end-call" title="End Call"><i class="fas fa-phone-slash"></i></button>
</div>

    </div>

    <div class="video-box">
      <div class="video-label">Doctor</div>
      <video id="remote-video" autoplay playsinline></video>
    </div>
  </div>

  
</main>
</body>
</html>
