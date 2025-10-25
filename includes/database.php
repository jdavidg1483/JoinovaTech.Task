<?php


$db = mysqli_connect(
    $_ENV['DB_HOST'], // getenv()
    $_ENV['DB_USER'], // getenv()
    $_ENV['DB_PASS'], // getenv()
    $_ENV['DB_NAME']  // getenv()
);

$db->set_charset('utf8');

if (!$db) {
    echo "Error: No se pudo conectar a MySQL.";
    echo "errno de depuración: " . mysqli_connect_errno();
    echo "error de depuración: " . mysqli_connect_error();
    exit;
}