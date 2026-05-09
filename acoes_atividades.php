<?php
include('db.php');

if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['usuario_id'];


if (isset($_GET['excluir'])) {
    $id = $_GET['excluir'];
    $sql = "DELETE FROM atividades WHERE id = '$id' AND usuario_id = '$user_id'";
    $conn->query($sql);
    header("Location: dashboard.php");
}

if (isset($_GET['status']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $novo_status = $_GET['status'];
    
    $sql = "UPDATE atividades SET status = '$novo_status' WHERE id = '$id' AND usuario_id = '$user_id'";
    $conn->query($sql);
    header("Location: dashboard.php");
}
?>