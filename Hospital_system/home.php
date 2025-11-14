<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Hospital System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="/hospital-system/assets/css/style.css"/>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet"/>
  <style>
    .login-container {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.7)), url('/hospital_system/assets/images/home-bg.jpg');
      background-size: cover;
      background-position: center;
      color: white;
    }
    .logo-big {
      height: 100px;
      filter: drop-shadow(0 4px 12px rgba(0,0,0,0.4));
    }
    .btn-login {
      width: 280px;
      height: 70px;
      font-size: 1.3rem;
      font-weight: 600;
      border-radius: 15px;
      margin: 15px;
      transition: all 0.4s ease;
      box-shadow: 0 8px 20px rgba(0,0,0,0.3);
      position: relative;
      overflow: hidden;
    }
    .btn-login::after {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      width: 0;
      height: 0;
      background: rgba(255,255,255,0.3);
      border-radius: 50%;
      transform: translate(-50%, -50%);
      transition: width 0.6s, height 0.6s;
    }
    .btn-login:hover::after {
      width: 300px;
      height: 300px;
    }
    .btn-login:hover {
      transform: translateY(-8px) scale(1.05);
      box-shadow: 0 15px 30px rgba(0,0,0,0.4);
    }
    .hospital-name {
      font-size: 2.8rem;
      font-weight: 800;
      text-shadow: 0 4px 8px rgba(0,0,0,0.3);
    }
    .tagline {
      font-size: 1.2rem;
      opacity: 0.9;
      letter-spacing: 1px;
    }
  </style>
</head>
<body>

<div class="login-container text-center">
  <div>
    <!-- Logo: Fade + Zoom -->
    <img src="/hospital_system/assets/images/logo.png" alt="Logo" 
         class="logo-big mb-4 animate__animated animate__fadeInDown animate__delay-0.5s">

    <!-- Hospital Name: Slide Up -->
    <h1 class="hospital-name mb-3 animate__animated animate__slideInUp animate__delay-1s">
      KOF's Medical Center
    </h1>

    <!-- Tagline -->
    <p class="tagline mb-5 animate__animated animate__fadeIn animate__delay-1.5s">
      Healthcare with Compassion
    </p>

    <!-- Buttons: Bounce In -->
    <div>
      <a href="/hospital_system/user/login.php" 
         class="btn btn-primary btn-login animate__animated animate__bounceIn animate__delay-2s">
        User Login
      </a>
      <a href="/hospital_system/admin/login.php" 
         class="btn btn-danger btn-login animate__animated animate__bounceIn animate__delay-2.3s">
        Admin Login
      </a>
    </div>

    <p class="mt-5 text-white-50 animate__animated animate__fadeInUp animate__delay-3s">
      © 2025 KOF's Medical Center
    </p>
  </div>
</div>
<script>
  // Slide navbar down when page loads
  window.addEventListener('load', function() {
    setTimeout(function() {
      const navbar = document.querySelector('.navbar');
      if (navbar) {
        navbar.classList.add('scrolled');
      }
    }, 100);
  });

  // Add glow when scrolling
  window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar');
    if (navbar) {
      if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    }
  });
</script>

</body>
</html>