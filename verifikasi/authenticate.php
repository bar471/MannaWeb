<?php
session_start();
include("../db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login    = $_POST['login'];
    $password = $_POST['password'];

 
    $sql  = "SELECT id, username, email, password FROM users WHERE username = ? OR email = ? LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $login, $login);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Verifikasi password
        if (password_verify($password, $user['password'])) {
            $_SESSION['loggedin'] = true;
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];

            header("Location: ../index.php");
            exit;
        } else {
            header("Location: Login.php?error=password_salah");
            exit;
        }
    } else {
        header("Location: Login.php?error=username_tidak_terdaftar");
        exit;
    }

    $stmt->close();
}

$conn->close();
?>
