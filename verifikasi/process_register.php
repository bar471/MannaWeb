<?php
include '../db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        header("Location: register.php?error=mismatch");
        exit;
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $checkSql = "SELECT id FROM users WHERE username = ? OR email = ?";
    $stmt = $conn->prepare($checkSql);
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        header("Location: register.php?error=user_exists");
        exit;
    } else {
        $insertSql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
        $stmt_insert = $conn->prepare($insertSql);
        $stmt_insert->bind_param("sss", $username, $email, $hashed_password);
        
        if ($stmt_insert->execute()) {
            echo "<script>alert('Pendaftaran berhasil! Silakan login.'); window.location.href='Login.php';</script>";
        } else {
            echo "<script>alert('Terjadi kesalahan saat pendaftaran.'); window.location.href='register.php';</script>";
        }
        $stmt_insert->close();
    }
    $stmt->close();
}
$conn->close();
?>