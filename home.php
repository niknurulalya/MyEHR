<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>MyEHR - Home</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: 'Inter', sans-serif;
    }

    body {
      background-color: #f3f8fc;
      color: #333;
      line-height: 1.6;
    }

    nav {
      background: linear-gradient(to right, #8c52ff, #5ce1e6);
      padding: 1rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 100;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    nav h1 {
      font-size: 1.8rem;
      background: linear-gradient(to right, #fff, #eee);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    nav a {
      margin-left: 1.5rem;
      text-decoration: none;
      color: white;
      font-weight: 600;
      transition: color 0.3s;
    }

    nav a:hover {
      color: #222;
    }

    nav a.login-btn {
      background-color: #ffffff;
      color: #8c52ff;
      padding: 0.5rem 1rem;
      border-radius: 8px;
      transition: background 0.3s;
    }

    .hero {
      background: linear-gradient(to right, #5ce1e6, #8c52ff);
      color: white;
      height: 75vh;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding: 2rem;
    }

    .hero-content h2 {
      font-size: 3rem;
      margin-bottom: 1rem;
    }

    .hero-content p {
      font-size: 1.2rem;
      margin-bottom: 1.5rem;
    }

    .hero-content a {
      background-color: white;
      color: #8c52ff;
      padding: 0.7rem 1.5rem;
      text-decoration: none;
      border-radius: 8px;
      font-weight: bold;
      transition: background 0.3s;
    }

    .hero-content a:hover {
      background-color: #f3f3f3;
    }

    .section {
      padding: 4rem 2rem;
      max-width: 1200px;
      margin: auto;
    }

    .section h3 {
      text-align: center;
      font-size: 2rem;
      margin-bottom: 2.5rem;
      color: #8c52ff;
    }

    .icon-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      gap: 2rem;
      justify-items: center;
      text-align: center;
    }

    .icon-feature {
      display: flex;
      flex-direction: column;
      align-items: center;
      background: white;
      padding: 1.5rem;
      border-radius: 16px;
      box-shadow: 0 4px 16px rgba(0, 0, 0, 0.05);
      transition: transform 0.3s ease;
    }

    .icon-feature:hover {
      transform: translateY(-5px);
    }

    .icon-box {
      background-color: #8c52ff;
      color: white;
      width: 70px;
      height: 70px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      font-size: 28px;
      margin-bottom: 1rem;
    }

    .label {
      font-size: 1rem;
      font-weight: 600;
      color: #333;
      margin-bottom: 0.4rem;
    }

    .icon-feature p {
      font-size: 0.9rem;
      color: #555;
    }

    .user-access-cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 2rem;
      margin-top: 2rem;
      justify-items: center;
      text-align: center;
    }

    .access-card {
      background-color: #fff;
      border-radius: 16px;
      padding: 2rem 1.5rem;
      box-shadow: 0 0 20px rgba(0,0,0,0.05);
      transition: transform 0.3s, box-shadow 0.3s;
      cursor: pointer;
    }

    .access-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 24px rgba(0,0,0,0.1);
    }

    .access-card i {
      font-size: 40px;
      color: #8c52ff;
      margin-bottom: 1rem;
    }

    .access-card h4 {
      font-size: 1.3rem;
      color: #333;
      margin-bottom: 0.5rem;
    }

    .access-card p {
      font-size: 0.95rem;
      color: #555;
    }

    .cta {
      background: linear-gradient(to right, #8c52ff, #5ce1e6);
      color: white;
      text-align: center;
      padding: 3rem 2rem;
      border-radius: 12px;
      margin-top: 4rem;
    }

    .cta h4 {
      font-size: 2rem;
      margin-bottom: 1rem;
    }

    .cta a {
      background-color: white;
      color: #8c52ff;
      padding: 0.6rem 1.2rem;
      border-radius: 6px;
      text-decoration: none;
      font-weight: 600;
      transition: background 0.3s;
    }

    .cta a:hover {
      background-color: #f0f0f0;
    }

    footer {
      background-color: #222;
      color: white;
      text-align: center;
      padding: 1rem;
      margin-top: 4rem;
      font-size: 0.9rem;
    }

    @media (max-width: 600px) {
      .hero-content h2 {
        font-size: 2rem;
      }
      .cta h4 {
        font-size: 1.5rem;
      }
    }

    html {
  scroll-behavior: smooth;
}

    .specialties {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 2rem;
      padding: 3rem 2rem;
      background: #fff;
    }

    .specialty-box {
      background: #f0f5ff;
      border-radius: 12px;
      padding: 2rem;
      text-align: center;
      transition: transform 0.3s;
    }

    .specialty-box:hover {
      transform: translateY(-5px);
    }

    .specialty-box i {
      font-size: 2rem;
      color: #8c52ff;
      margin-bottom: 1rem;
    }

    .specialty-box h4 {
      color: #333;
      margin-bottom: 0.5rem;
    }

    .specialty-box p {
      font-size: 0.95rem;
      color: #555;
    }
    .timeline-step {
      display: flex;
      align-items: center;
      gap: 1rem;
      margin-bottom: 1.5rem;
    }

    .timeline-step div:first-child {
      background: #8c52ff;
      color: white;
      width: 40px;
      height: 40px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: bold;
    }

    details summary {
      font-weight: bold;
      font-size: 1rem;
      cursor: pointer;
      padding: 1rem;
      background: #e8f0ff;
      border-radius: 8px;
      margin-bottom: 0.5rem;
    }

    details p {
      padding: 0.5rem 1rem 1rem;
    }

    .cta {
      background: linear-gradient(to right, #8c52ff, #5ce1e6);
      color: white;
      text-align: center;
      padding: 3rem 2rem;
      border-radius: 12px;
      margin-top: 4rem;
    }

    .cta h4 {
      font-size: 2rem;
      margin-bottom: 1rem;
    }

    .cta a {
      background-color: white;
      color: #8c52ff;
      padding: 0.6rem 1.2rem;
      border-radius: 6px;
      text-decoration: none;
      font-weight: 600;
      transition: background 0.3s;
    }

    .cta a:hover {
      background-color: #f0f0f0;
    }

  </style>
</head>
<body>

  <nav>
    <h1>MyEHR</h1>
    <div>
      <a href="home.php">Home</a>
      <a href="#access" class="login-btn">Login</a>

    </div>
  </nav>

  <section class="hero">
    <div class="hero-content">
      <h2>Your Health Records, Anytime Anywhere</h2>
      <p>Modern EHR platform designed to simplify your healthcare experience.</p>
      <a href="#features">Learn More</a>
    </div>
  </section>

  <section class="section" id="features">
    <h3>Key Features</h3>
    <div class="icon-grid">

      <div class="icon-feature">
        <div class="icon-box">
          <i class="fas fa-chart-line"></i>
        </div>
        <div class="label">Dashboard</div>
        <p>Lihat ringkasan kesihatan dan laporan penting secara pantas.</p>
      </div>

      <div class="icon-feature">
        <div class="icon-box">
          <i class="fas fa-calendar-alt"></i>
        </div>
        <div class="label">Appointment</div>
        <p>Tempah dan semak janji temu anda dengan mudah.</p>
      </div>

      <div class="icon-feature">
        <div class="icon-box">
          <i class="fas fa-notes-medical"></i>
        </div>
        <div class="label">Medical Records</div>
        <p>Akses dan kemaskini rekod kesihatan anda bila-bila masa.</p>
      </div>

      <div class="icon-feature">
        <div class="icon-box">
          <i class="fas fa-video"></i>
        </div>
        <div class="label">Telehealth</div>
        <p>Berhubung dengan doktor secara maya tanpa perlu hadir ke klinik.</p>
      </div>

    </div>
  </section>


  <section class="specialties" id="specialties">
    <div class="specialty-box">
      <i class="fas fa-brain"></i>
      <h4>Psikiatrik</h4>
      <p>Rawatan profesional untuk kesihatan mental dan emosi.</p>
    </div>
    <div class="specialty-box">
      <i class="fas fa-apple-alt"></i>
      <h4>Dietetik</h4>
      <p>Pakar pemakanan yang membantu gaya hidup sihat.</p>
    </div>
    <div class="specialty-box">
      <i class="fas fa-allergies"></i>
      <h4>Dermatology</h4>
      <p>Rawatan kulit, rambut dan kuku secara profesional.</p>
    </div>
    <div class="specialty-box">
      <i class="fas fa-user-md"></i>
      <h4>Family Physicians</h4>
      <p>Penjagaan menyeluruh untuk seluruh keluarga.</p>
    </div>
  </section>

<section class="section" id="access">
  <h3>Choose Your Access</h3>
    <div class="user-access-cards">
      <div class="access-card" onclick="window.location.href='loginadmin.php'">
        <i class="fas fa-user-shield"></i>
        <h4>Admin</h4>
        <p>Manage system users, appointments, and master data securely.</p>
      </div>

      <div class="access-card" onclick="window.location.href='loginhealthcare.php'">
        <i class="fas fa-user-md"></i>
        <h4>Healthcare Provider</h4>
        <p>Access patient records, manage consultations, and monitor treatments.</p>
      </div>

      <div class="access-card" onclick="window.location.href='loginpatient.php'">
        <i class="fas fa-user"></i>
        <h4>Patient</h4>
        <p>View health records, book appointments, and consult online.</p>
      </div>
    </div>
  </section>

  <section class="section" id="testimonials">
  <h3>What Our Users Say</h3>
  <div class="user-access-cards">
    <div class="access-card">
      <i class="fas fa-user-circle"></i>
      <h4>Sarah, Patient</h4>
      <p>“Sangat mudah untuk semak janji temu dan bercakap dengan doktor tanpa pergi ke klinik.”</p>
    </div>
    <div class="access-card">
      <i class="fas fa-user-md"></i>
      <h4>Dr. Amir, Specialist</h4>
      <p>“Sistem rekod kesihatan ini membantu saya pantau rawatan pesakit dengan lebih cepat dan tepat.”</p>
    </div>
  </div>
</section>

<section class="section" id="how-it-works">
    <h3>How It Works</h3>
    <div class="timeline-step">
      <div>1</div>
      <div><strong>Register an Account</strong><br><small>Choose your role and sign up quickly.</small></div>
    </div>
    <div class="timeline-step">
      <div>2</div>
      <div><strong>Update Health Profile</strong><br><small>Add your medical records and info securely.</small></div>
    </div>
    <div class="timeline-step">
      <div>3</div>
      <div><strong>Access Anytime</strong><br><small>View appointments, consult doctors, and more.</small></div>
    </div>
  </section>

  <section class="section" id="faq">
    <h3>Frequently Asked Questions</h3>
    <details>
      <summary>What is MyEHR?</summary>
      <p>MyEHR is an electronic health record system for storing and accessing medical information securely online.</p>
    </details>
    <details>
      <summary>Is my data secure?</summary>
      <p>Yes, we use encryption and security standards to ensure all your health data is protected.</p>
    </details>
    <details>
      <summary>Who can use this system?</summary>
      <p>Patients, healthcare providers (doctors, specialists), and administrators.</p>
    </details>
  </section>



  <section class="cta">
    <h4>Ready to Experience Digital Healthcare?</h4>
    <p>Lets Go and simplify your medical records journey.</p>
  </section>

  <footer>
    &copy; 2025 MyEHR. All Rights Reserved.
  </footer>

</body>
</html>
