<?php
session_start();

// Conexión a DB
$conn = new mysqli("localhost", "root", "", "dbmotors");

$passwords = [
    1 => 'admin123',
    2 => 'mecanico123',
    3 => 'mecanico123',
    4 => 'visor123',
    5 => 'admin123',
];

$mail     = $_POST['mail'];
$password = $_POST['password'];

foreach ($passwords as $id => $plain) {
    $hash = password_hash($plain, PASSWORD_BCRYPT);
    $conn->query("UPDATE users SET password = '$hash' WHERE id = $id");
    echo "Usuario $id actualizado<br>";
}
// Consulta
$sql    = "SELECT * FROM users WHERE mail = ?";
$stmt   = $conn->prepare($sql);
$stmt->bind_param("s", $mail);
$stmt->execute();
$result = $stmt->get_result();
$user   = $result->fetch_assoc();

// Validar contraseña
if ($user && $password === $user['password'])  {
    $_SESSION['user'] = $user['name'];
    $_SESSION['rol']  = $user['rol'];
    $_SESSION['id']   = $user['id'];

    // ← Esta línea es la clave
    header("Location: dashboard.php");
    exit();
} else {
    header("Location: views/login.php?error=1");
    exit();
}
?>