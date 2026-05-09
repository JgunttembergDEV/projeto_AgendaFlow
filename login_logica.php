<?php
include('db.php');

if (isset($_POST['cadastrar'])) {
    $login = mysqli_real_escape_string($conn, $_POST['login']);
    $senha_pura = $_POST['senha'];
    $senha_cripto = password_hash($senha_pura, PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (login, senha) VALUES ('$login', '$senha_cripto')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Usuário cadastrado com sucesso!'); window.location.href='index.php';</script>";
    } else {
        echo "Erro ao cadastrar: " . $conn->error;
    }
}

if (isset($_POST['entrar'])) {
    $login = mysqli_real_escape_string($conn, $_POST['login']);
    $senha_pura = $_POST['senha'];

    $sql = "SELECT * FROM usuarios WHERE login = '$login'";
    $resultado = $conn->query($sql);

    if ($resultado->num_rows > 0) {
        $usuario = $resultado->fetch_assoc();
        
        
        if (password_verify($senha_pura, $usuario['senha'])) {
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_login'] = $usuario['login'];
            
            header("Location: dashboard.php"); 
        } else {
            echo "<script>alert('Senha incorreta!'); window.location.href='index.php';</script>";
        }
    } else {
        echo "<script>alert('Usuário não encontrado!'); window.location.href='index.php';</script>";
    }
}
?>