<?php

$conn = new mysqli("localhost", "root", "", "dbmotors");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$passwords = [
    1 => '123456',
    2 => '123456',
    3 => '123456',
    4 => '123456',
    5 => '123456'
];

foreach ($passwords as $id => $plain) {

    $hash = password_hash($plain, PASSWORD_BCRYPT);

    $stmt = $conn->prepare(
        "UPDATE users SET password = ? WHERE id = ?"
    );

    $stmt->bind_param("si", $hash, $id);
    $stmt->execute();

    echo "Usuario {$id} actualizado correctamente<br>";
}

echo "<br><strong>Proceso finalizado</strong>";