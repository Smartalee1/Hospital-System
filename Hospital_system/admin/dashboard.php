<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$stmt = $pdo->query("SELECT id, first_name, surname, dob, created_at FROM users WHERE role = 'user'");
$users = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Panel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="/hospital_system/assets/css/style.css"/>
</head>
<body style="background: url('/hospital_system/assets/images/admin-bg.jpg') center/cover fixed; color: white; min-height: 100vh;">

<!-- LOGOUT ON FAR RIGHT -->
<div style="background: #dc3545; color: white; padding: 15px 20px; position: fixed; top: 0; left: 0; right: 0; z-index: 9999; box-shadow: 0 4px 15px rgba(0,0,0,0.3); min-height: 70px;">
  <div style="display: flex; align-items: center; justify-content: space-between; max-width: 1200px; margin: 0 auto; height: 100%;">
    <div style="display: flex; align-items: center;">
      <img src="/hospital_system/assets/images/logo.png" alt="Logo" style="height: 45px; margin-right: 15px;">
      <div>
        <div style="font-weight: bold; font-size: 1.3rem;">KOF's Medical Center</div>
        <div style="font-size: 0.9rem; opacity: 0.9;">Admin Panel</div>
      </div>
    </div>
    <div>
      <a href="logout.php" 
         style="background: white; color: #dc3545; font-weight: bold; padding: 10px 25px; border-radius: 8px; text-decoration: none; font-size: 1rem; box-shadow: 0 2px 8px rgba(0,0,0,0.2); display: inline-block;">
        LOGOUT
      </a>
    </div>
  </div>
</div>

<!-- CONTENT BELOW NAVBAR -->
<div class="container" style="padding-top: 100px;">
  <h2 class="mb-4">Manage Users</h2>
  <table class="table table-bordered table-hover">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>DOB</th>
        <th>Registered</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($users as $user): ?>
      <tr>
        <td><?= $user['id'] ?></td>
        <td><?= htmlspecialchars($user['first_name'] . ' ' . $user['surname']) ?></td>
        <td><?= $user['dob'] ?></td>
        <td><?= $user['created_at'] ?></td>
        <td>
          <a href="delete_user.php?id=<?= $user['id'] ?>" 
             class="btn btn-danger btn-sm" 
             onclick="return confirm('Delete this user?')">Delete</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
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
</body>
</html>