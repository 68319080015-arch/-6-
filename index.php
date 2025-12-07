<?php
session_start();
// 💡 Path สำหรับ connect.php ต้องออกนอกโฟลเดอร์ admin 1 ขั้น
require_once "../connect.php"; 

// ==========================================================
// 🚨 โค้ด Guard: ป้องกันการเข้าถึงจากผู้ใช้ที่ไม่ใช่ Admin
// ==========================================================

// 1. ตรวจสอบว่ามี Session mem_id (ล็อกอินแล้ว) หรือไม่
if (!isset($_SESSION['mem_id'])) { 
    // Redirect กลับไปหน้า Login
    header("Location: ../login.php"); 
    exit();
}

// 2. ตรวจสอบว่าตำแหน่งเป็น 'admin' เท่านั้น
if ($_SESSION['position'] !== 'admin') { 
    // ถ้าไม่ใช่ admin ให้ส่งไปหน้าผู้ใช้งานทั่วไป
    header("Location: ../profile.php"); 
    exit();
}
// ==========================================================

// อ่าน page จาก URL สำหรับการสลับหน้า Home/Member
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// ========================
// ลบข้อมูลสมาชิก
// ========================
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    // ใช้ Prepared Statement เพื่อป้องกัน SQL Injection ในการลบ
    $stmt_delete = $con->prepare("DELETE FROM member WHERE mem_id = ?");
    $stmt_delete->bind_param("i", $id);
    $stmt_delete->execute();
    $stmt_delete->close();
    header("Location: index.php?page=member");
    exit();
}

// ========================
// เพิ่ม / แก้ไข สมาชิก
// ========================
if (isset($_POST['save_member'])) {
    $id = $_POST['id'];
    // ใช้ Prepared Statement สำหรับการเพิ่ม/แก้ไข เพื่อความปลอดภัยสูงสุด
    $fullname = $_POST['fullname'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $position = $_POST['position'];

    if (empty($id)) {
        // เพิ่มสมาชิกใหม่
        $default_password = password_hash('1234', PASSWORD_DEFAULT); 
        $stmt_insert = $con->prepare("INSERT INTO member(fullname, username, email, position, password) VALUES(?, ?, ?, ?, ?)");
        $stmt_insert->bind_param("sssss", $fullname, $username, $email, $position, $default_password);
        $stmt_insert->execute();
        $stmt_insert->close();
    } else {
        // อัพเดตสมาชิก (ไม่รวม password)
        $stmt_update = $con->prepare("UPDATE member SET fullname=?, username=?, email=?, position=? WHERE mem_id=?");
        $stmt_update->bind_param("ssssi", $fullname, $username, $email, $position, $id);
        $stmt_update->execute();
        $stmt_update->close();
    }

    header("Location: index.php?page=member");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - จัดการสมาชิก</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php?page=home">Navbar</a>
        <ul class="navbar-nav me-auto">
            <li class="nav-item">
                <a class="nav-link <?= $page=='home'?'active':'' ?>" href="index.php?page=home">Home</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $page=='member'?'active':'' ?>" href="index.php?page=member">Member</a>
            </li>
        </ul>

        <span class="navbar-text me-3 text-white">
            <?= $_SESSION['fullname'] ?>
        </span>
        <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
</nav>

<div class="container mt-4">

<?php if ($page == "home"): ?>

    <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">Dashboard</h5>
        </div>
        <div class="card-body">
            <h4>ยินดีต้อนรับ, **<?= $_SESSION['fullname'] ?>** (<?= $_SESSION['position'] ?>)</h4>
            <p>หน้า Home นี้จะถูกใช้สำหรับทำแดชบอร์ดสรุปข้อมูลต่างๆ ของระบบในภายหลัง</p>
        </div>
    </div>

<?php elseif ($page == "member"): ?>

    <div class="d-flex justify-content-between mb-3 align-items-center">
        <h3>สมาชิก</h3>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#memberModal"
            onclick="clearForm()">เพิ่มสมาชิก</button>
    </div>

    <table class="table table-striped table-hover border">
        <thead class="table-dark">
            <tr>
                <th>Mem id</th>
                <th>Username</th>
                <th>Fullname</th>
                <th>Email</th>
                <th>Position</th>
                <th>จัดการ</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // ดึงข้อมูลสมาชิก (ยกเว้น password)
            $sql = "SELECT mem_id, fullname, username, email, position FROM member ORDER BY mem_id DESC";
            $result = $con->query($sql);
            while ($row = $result->fetch_assoc()):
            ?>
            <tr>
                <td><?= $row['mem_id'] ?></td>
                <td><?= $row['username'] ?></td>
                <td><?= $row['fullname'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><?= $row['position'] ?></td>
                <td>
                    <button class="btn btn-primary btn-sm"
                        data-bs-toggle="modal" data-bs-target="#memberModal"
                        onclick="editData(
                            <?= $row['mem_id'] ?>, 
                            '<?= htmlspecialchars($row['fullname']) ?>', 
                            '<?= htmlspecialchars($row['username']) ?>',
                            '<?= htmlspecialchars($row['email']) ?>',
                            '<?= htmlspecialchars($row['position']) ?>'
                        )">
                        แก้ไข
                    </button>

                    <a class="btn btn-danger btn-sm"
                        onclick="return confirm('คุณต้องการลบข้อมูลสมาชิก ID: <?= $row['mem_id'] ?> นี้หรือไม่?')"
                        href="index.php?page=member&delete=<?= $row['mem_id'] ?>">
                        ลบ
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

<?php endif; ?>

</div>

<div class="modal fade" id="memberModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalTitle">ข้อมูลสมาชิก</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <input type="hidden" name="id" id="id">

                <div class="mb-3">
                    <label class="form-label">ชื่อ - นามสกุล</label>
                    <input type="text" name="fullname" id="fullname" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" id="username" class="form-control" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">ตำแหน่ง (Position)</label>
                    <select name="position" id="position" class="form-control" required>
                        <option value="admin">admin</option>
                        <option value="user">user</option>
                    </select>
                </div>
                
                <p class="text-danger small mt-3">** หมายเหตุ: การเพิ่มสมาชิกใหม่จะตั้ง Password เริ่มต้นเป็น "1234"</p>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                <button type="submit" name="save_member" class="btn btn-primary">บันทึก</button>
            </div>

        </form>
    </div>
</div>

<script>
// ฟังก์ชันสำหรับเคลียร์ฟอร์มเมื่อกดเพิ่มสมาชิก
function clearForm() {
    document.getElementById('id').value = "";
    document.getElementById('fullname').value = "";
    document.getElementById('username').value = "";
    document.getElementById('email').value = ""; 
    document.getElementById('position').value = "user"; // กำหนดค่าเริ่มต้น
    document.getElementById('modalTitle').innerText = "เพิ่มสมาชิกใหม่";
}

// ฟังก์ชันสำหรับใส่ข้อมูลเดิมลงในฟอร์มเมื่อกดแก้ไข
function editData(id, fullname, username, email, position) {
    document.getElementById('id').value = id;
    document.getElementById('fullname').value = fullname;
    document.getElementById('username').value = username;
    document.getElementById('email').value = email;
    document.getElementById('position').value = position;
    document.getElementById('modalTitle').innerText = "แก้ไขข้อมูลสมาชิก";
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>