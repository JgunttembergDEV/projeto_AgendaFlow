<?php
include('db.php');

$user_id = $_SESSION['usuario_id'];
$sql = "SELECT id, nome as title, data_inicio as start, data_termino as end, status FROM atividades WHERE usuario_id = '$user_id'";
$res = $conn->query($sql);

$eventos = [];

while($row = $res->fetch_assoc()) {
    $cor = '#f0ad4e'; //pendente
    if($row['status'] == 'concluida') $cor = '#28a745'; 
    if($row['status'] == 'cancelada') $cor = '#6c757d'; 
    
    $row['color'] = $cor;
    $eventos[] = $row;
}

echo json_encode($eventos);
?>