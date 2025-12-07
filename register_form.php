<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สมัครสมาชิกใหม่</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        /* * 🎨 การปรับแต่งธีมสีฟ้า (Modern Blue Theme) */
        :root {
            --modern-blue: #0d6efd; 
            --modern-blue-dark: #0b5ed7; 
            --modern-blue-light: #f0f6ff; 
        }

        body {
            /* จัดการ์ดให้อยู่กึ่งกลางหน้าจอ */
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background-color: var(--modern-blue-light); 
        }

        .register-card {
            border: 0;
            border-radius: 1.25rem; /* มุมโค้งมนที่ทันสมัย */
        }
        
        /* ปรับสีปุ่มและลิงก์ตามธีม */
        .btn-primary {
            background-color: var(--modern-blue);
            border-color: var(--modern-blue);
        }

        .btn-primary:hover {
            background-color: var(--modern-blue-dark);
            border-color: var(--modern-blue-dark);
        }

        .form-control:focus {
            border-color: var(--modern-blue);
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }

        .form-floating > .form-control:focus ~ label {
            color: var(--modern-blue); 
        }

        .form-link {
            color: var(--modern-blue);
            text-decoration: none;
        }

        .form-link:hover {
            color: var(--modern-blue-dark);
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-11 col-sm-10 col-md-8 col-lg-6 col-xl-5 col-xxl-4">
                
                <div class="card register-card shadow-lg">
                    <div class="card-body p-4 p-sm-5">
                        
                        <h2 class="card-title text-center mb-4 fw-bold">
                            <i class="bi bi-person-plus-fill me-2"></i>
                            สมัครสมาชิก
                        </h2>
                        
                        <form action="register_process.php" method="POST">
                            
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="floatingFullName" placeholder="ชื่อ-นามสกุล" required
                                name="full_name">
                                <label for="floatingFullName">
                                    <i class="bi bi-person-badge me-1"></i>
                                    ชื่อ-นามสกุล
                                </label>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="floatingUsername" placeholder="Username" required
                                name="username">
                                <label for="floatingUsername">
                                    <i class="bi bi-person-circle me-1"></i>
                                    Username
                                </label>
                            </div>
                            
                            <div class="form-floating mb-3">
                                <input type="email" class="form-control" id="floatingEmail" placeholder="Email" required
                                name="email">
                                <label for="floatingEmail">
                                    <i class="bi bi-envelope-fill me-1"></i>
                                    Email
                                </label>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="password" class="form-control" id="floatingPassword" placeholder="รหัสผ่าน" required
                                name="password">
                                <label for="floatingPassword">
                                    <i class="bi bi-lock-fill me-2"></i>
                                    รหัสผ่าน
                                </label>
                            </div>

                            <div class="form-floating mb-4">
                                <input type="password" class="form-control" id="floatingConfirmPassword" placeholder="ยืนยันรหัสผ่าน" required
                                name="confirm_password">
                                <label for="floatingConfirmPassword">
                                    <i class="bi bi-lock-fill me-2"></i>
                                    ยืนยันรหัสผ่าน
                                </label>
                            </div>
                            
                            <div class="d-grid mb-3">
                                <button class="btn btn-primary btn-lg fw-bold" type="submit">
                                    สมัครสมาชิก
                                </button>
                            </div>
                            
                            <div class="text-center">
                                <small>มีบัญชีอยู่แล้ว? <a href="login.php" class="form-link fw-bold">เข้าสู่ระบบ</a></small>
                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>