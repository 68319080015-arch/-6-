<?php
session_start();

// ตรวจสอบว่ามีการล็อกอินแล้วหรือไม่ (Guard Code)
if (!isset($_SESSION['mem_id'])) {
    // ใช้ header() เพื่อ Redirect ที่ดีกว่าการใช้ JavaScript
    header("Location: login.php");
    exit();
}

// 💡 (Optional) ถ้าเป็น admin ให้ส่งกลับไปหน้า admin
if (isset($_SESSION['position']) && $_SESSION['position'] === 'admin') { 
    header("Location: admin/index.php"); 
    exit();
}

// กำหนดตัวแปรสำหรับแสดงผลจาก Session
$fullname = $_SESSION['fullname'] ?? 'ผู้ใช้งาน';
$username = $_SESSION['username'] ?? 'ไม่ระบุ';
$email = $_SESSION['email'] ?? 'ไม่ระบุ';
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>โปรไฟล์สมาชิก - ยินดีต้อนรับ</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        .info-card {
            max-width: 600px;
            margin-top: 50px;
            border-radius: 1rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        .header-bg {
            background-color: #0d6efd; /* Primary blue */
            color: white;
            border-top-left-radius: 1rem;
            border-top-right-radius: 1rem;
            padding: 20px;
        }
        .profile-icon {
            font-size: 3rem;
            color: #0d6efd;
            background-color: #f0f6ff;
            border-radius: 50%;
            padding: 10px;
        }
        .info-label {
            font-weight: 500;
            color: #6c757d;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg bg-primary" data-bs-theme="dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">ระบบสมาชิก</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="profile.php">โปรไฟล์</a>
        </li>
        </ul>
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link fw-bold">สวัสดี, <?php echo htmlspecialchars($fullname); ?></a>
        </li>
        <li class="nav-item">
          <a class="nav-link btn btn-danger btn-sm text-white ms-2" href="logout.php">
            <i class="bi bi-box-arrow-right me-1"></i> Logout
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>
<div class="container d-flex justify-content-center">
    <div class="card info-card">
        <div class="header-bg text-center">
            <i class="bi bi-person-circle profile-icon mb-3"></i>
            <h3 class="fw-bold">ยินดีต้อนรับ</h3>
            <h4>**<?php echo htmlspecialchars($fullname); ?>**</h4>
        </div>

        <div class="card-body p-4">
            <h5 class="card-title mb-4 text-primary">ข้อมูลบัญชีของคุณ</h5>
            
            <div class="row mb-3">
                <div class="col-sm-4 info-label">ชื่อ-นามสกุล:</div>
                <div class="col-sm-8"><?php echo htmlspecialchars($fullname); ?></div>
            </div>

            <div class="row mb-3">
                <div class="col-sm-4 info-label">Username:</div>
                <div class="col-sm-8"><?php echo htmlspecialchars($username); ?></div>
            </div>

            <div class="row mb-3">
                <div class="col-sm-4 info-label">อีเมล:</div>
                <div class="col-sm-8"><?php echo htmlspecialchars($email); ?></div>
            </div>
            
            <?php if (isset($_SESSION['position'])): ?>
            <div class="row mb-3">
                <div class="col-sm-4 info-label">ตำแหน่ง:</div>
                <div class="col-sm-8 text-success fw-bold"><?php echo htmlspecialchars($_SESSION['position']); ?></div>
            </div>
            <?php endif; ?>

            <hr>
            <div class="text-end">
                 <a href="logout.php" class="btn btn-outline-danger">ออกจากระบบ</a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>