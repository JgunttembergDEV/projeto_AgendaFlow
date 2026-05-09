<?php
session_start(); // Essencial para saber quem está logado
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_agenda";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}
?>