<?php
// connection.php
// Logica MySQL originale, non testata sul tuo container.

header("Content-Type: text/plain; charset=UTF-8");

$servername = getenv("DB_HOST") ?: "host.docker.internal";
$username = getenv("DB_USER") ?: "user";
$password = getenv("DB_PASS") ?: "pass";
$dbname = getenv("DB_NAME") ?: "labo";

// Create connection
$conn = new mysqli(
    $servername,
    $username,
    $password,
    $dbname
);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Connected successfully";
?>