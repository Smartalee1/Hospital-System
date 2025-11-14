<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>User Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
 <link rel="stylesheet" href="/hospital_system/assets/css/style.css"/>
</head>
<body class="user-bg">
<nav class="navbar user-bg">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="/hospital_system/assets/images/logo.png" alt="Logo" class="logo-img me-4">
      <div>
        <div class="fw-bold">KOF's Medical Center</div>
        <small class="d-none d-md-inline text-white-50">Welcome, <?= htmlspecialchars($user['first_name']) ?>!</small>
      </div>
    </a>
    <a href="/hospital_system/logout.php" class="btn btn-light btn-sm">Logout</a>
  </div>
</nav>

<div class="container mt-5">
  <div class="card">
    <div class="card-header bg-success text-white">

      <h8>Your Profile</h8>
    </div>
    <div class="card-body">
      <p><strong>Name:</strong> <?= htmlspecialchars($user['first_name'] . ' ' . $user['surname']) ?></p>
      <p><strong>DOB:</strong> <?= $user['dob'] ?></p>
      <p><strong>Member Since:</strong> <?= $user['created_at'] ?></p>
    </div>
  </div>
  <div class="text-center mt-4">
  <a href="/hospital_system/home.php" class="btn btn-outline-secondary btn-sm">
    Back to Home
  </a>
</div>
</div>
<script>
  document.addEventListener("DOMContentLoaded", function() {
    const cards = document.querySelectorAll('.card, .table');
    cards.forEach((el, i) => {
      el.style.opacity = '0';
      el.style.transform = 'translateY(40px)';
      el.style.transition = all 0.7s ease ${i * 0.2}s;
      
      setTimeout(() => {
        el.style.opacity = '1';
        el.style.transform = 'translateY(0)';
      }, 150);
    });
  });
</script>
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