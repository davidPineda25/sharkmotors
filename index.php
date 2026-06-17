<?php
session_start();

require_once 'config/connection.php';

$conn = new mysqli("localhost", "root", "", "dbmotors");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$mail = trim($_POST['mail'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($mail) || empty($password)) {
    header("Location: views/login/login.php?error=1");
    exit();
}

$sql = "SELECT * FROM users WHERE mail = ?";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Error SQL: " . $conn->error);
}

$stmt->bind_param("s", $mail);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user && password_verify($password, $user['password'])) {

    $_SESSION['users'] = $user['name'];
    $_SESSION['rol']   = $user['rol'];
    $_SESSION['id']    = $user['id'];

    header("Location: views/dashboard/dashboard.php");
    exit();

} else {

    header("Location: views/login/login.php?error=1");
    exit();
}
?>