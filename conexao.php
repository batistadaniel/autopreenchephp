<?php
$host = "localhost";
$user = "root"; // ou o usuário do seu MySQL
$pass = "";     // senha do seu MySQL
$db = "escola";
$port = 3309; 

$conn = new mysqli($host, $user, $pass, $db, $port);

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}
?>
