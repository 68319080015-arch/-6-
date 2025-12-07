<?php
session_start();
include 'connect.php'; 

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

// ตรวจสอบ Username และ Password
$stmt = $con->prepare("SELECT mem_id, fullname, email, username, position, password FROM member WHERE username = ?");

if (!$stmt) {
    die("Error preparing statement: " . $con->error);
}

$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$stmt->close(); 

if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();

    if (password_verify($password, $row['password'])) {
        
        // 💡 ตั้งค่า Session ที่สำคัญทั้งหมด
        $_SESSION['mem_id'] = $row['mem_id'];
        $_SESSION['fullname'] = $row['fullname'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['position'] = $row['position']; 

        // 💡 Redirect: Path ถูกต้องแล้ว
        if ($row['position'] == 'admin') {
            header('Location: admin/index.php'); // เข้าหน้า Admin
        } elseif ($row['position'] == 'user') {
            header('Location: profile.php'); // เข้าหน้า User
        }
        
        $con->close(); 
        exit(); 
        
    } else {
        $con->close(); 
        echo "<script>alert('รหัสผ่านไม่ถูกต้อง'); window.history.back();</script>";
        exit();
    }
} else {
    $con->close();
    echo "<script>alert('ไม่พบบัญชีผู้ใช้นี้'); window.history.back();</script>";
    exit();
}
?>