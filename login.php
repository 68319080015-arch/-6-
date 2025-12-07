<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern Login Form</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        /* * 🎨 การปรับแต่งธีมสีฟ้า (Modern Blue Theme)
         */

        /* ใช้ตัวแปร CSS เพื่อกำหนดสีหลัก (ง่ายต่อการเปลี่ยน) */
        :root {
            --modern-blue: #0d6efd; /* สีฟ้าหลักของ Bootstrap */
            --modern-blue-dark: #0b5ed7; /* สีฟ้าเข้ม (สำหรับ hover) */
            --modern-blue-light: #f0f6ff; /* สีฟ้าอ่อน (สำหรับพื้นหลัง) */
        }

        body {
            /* * ใช้ Flexbox จัดการ์ดให้อยู่กึ่งกลางหน้าจอ
             * vh-100 = เต็มความสูงของหน้าจอ
             */
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background-color: var(--modern-blue-light); /* พื้นหลังสีฟ้าอ่อนๆ */
        }

        .login-card {
            /* * .rounded-4 = มุมโค้งมนที่ดูทันสมัย
             * border: 0 = เอาเส้นขอบการ์ดออก ให้เหลือแต่เงา
             */
            border: 0;
            border-radius: 1.25rem; /* .rounded-4 */
        }
        
        /* * ปุ่มสีฟ้าหลัก
         * เราใช้ .btn-primary ของ Bootstrap แต่ปรับแต่ง hover เล็กน้อย
         */
        .btn-primary {
            background-color: var(--modern-blue);
            border-color: var(--modern-blue);
        }

        .btn-primary:hover {
            background-color: var(--modern-blue-dark);
            border-color: var(--modern-blue-dark);
        }

        /* * ทำให้ Floating Label ดูชัดเจนขึ้น
         * และเปลี่ยนสีขอบ (border) และเงา (box-shadow) ตอน focus
         * ให้เป็นสีฟ้า
         */
        .form-control:focus {
            border-color: var(--modern-blue);
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }

        .form-floating > .form-control:focus ~ label {
            color: var(--modern-blue); /* เปลี่ยนสี label ตอน focus */
        }

        /*
         * ตกแต่ง Checkbox และ Links ให้เป็นสีฟ้า
         */
        .form-check-input:checked {
            background-color: var(--modern-blue);
            border-color: var(--modern-blue);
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
                
                <div class="card login-card shadow-lg">
                    <div class="card-body p-4 p-sm-5">
                        
                        <h2 class="card-title text-center mb-4 fw-bold">
                            <i class="bi bi-box-arrow-in-right me-2"></i>
                            เข้าสู่ระบบ
                        </h2>
                        
                        <form action="login_check.php" method="POST">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="floatingInput" placeholder="Username" required
                                name="username">
                                <label for="floatingInput">
                                    <i class="bi bi-person-circle"></i>
                                    Username
                                </label>
                            </div>
                            
                            <div class="form-floating mb-3">
                                <input type="password" class="form-control" id="floatingPassword" placeholder="Password" required
                                name="password">
                                <label for="floatingPassword">
                                    <i class="bi bi-lock-fill me-2"></i>
                                    Password
                                </label>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="" id="rememberMe">
                                    <label class="form-check-label" for="rememberMe">
                                        จำฉันไว้
                                    </label>
                                </div>
                                <a href="#" class="form-link">ลืมรหัสผ่าน?</a>
                            </div>
                            
                            <div class="d-grid mb-3">
                                <button class="btn btn-primary btn-lg fw-bold" href="login_check.php"type="submit">
                                    Login 
                                </button>
                            </div>
                            
                            <div class="text-center">
                                <small>ยังไม่มีบัญชี? <a href="register_form.php" class="form-link fw-bold">สมัครสมาชิก</a></small>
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