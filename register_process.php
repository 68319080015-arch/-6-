<?php
include 'connect.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // รับค่าและกำหนด position เริ่มต้นเป็น 'user'
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $full_name = trim($_POST['full_name']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $position = 'user'; 

    if (empty($username) || empty($email) || empty($full_name) || empty($password) || $password !== $confirm_password) {
        echo "<script>alert('กรุณากรอกข้อมูลให้ครบถ้วนและรหัสผ่านต้องตรงกัน'); window.history.back();</script>";
        exit;
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // ตรวจสอบ Username ซ้ำ
    $stmt_check = $con->prepare("SELECT username FROM member WHERE username = ?"); 
    $stmt_check->bind_param("s", $username); 
    $stmt_check->execute(); 
    $result = $stmt_check->get_result(); 

    if ($result->num_rows > 0) {
        $stmt_check->close(); 
        $con->close();
        echo "<script>alert('ชื่อผู้ใช้นี้มีอยู่แล้ว'); window.history.back();</script>";
        exit;
    }
    $stmt_check->close(); 

    // บันทึกข้อมูล
    $insert_sql = "INSERT INTO member (username, email, fullname, password, position) VALUES (?, ?, ?, ?, ?)"; 
    $stmt_insert = $con->prepare($insert_sql); 
    $stmt_insert->bind_param("sssss", $username, $email, $full_name, $hashed_password, $position); 

    if ($stmt_insert->execute()) {
        $stmt_insert->close();
        $con->close();
        echo "<script>alert('สมัครสมาชิกสำเร็จ!'); window.location='login.php';</script>"; 
    } else {
        $stmt_insert->close();
        $con->close();
        echo "<script>alert('เกิดข้อผิดพลาดในการบันทึกข้อมูล'); window.history.back();</script>";
    }

} else {
    header("Location: register_form.php");
    exit;
}
?>