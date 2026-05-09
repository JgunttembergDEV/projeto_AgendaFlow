<?php include('db.php'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Agenda - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-4 card p-4 shadow">
                <h3 class="text-center">Acessar Agenda</h3>
                <form action="login_logica.php" method="POST">
                    <div class="mb-3">
                        <label>Login:</label>
                        <input type="text" name="login" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Senha:</label>
                        <input type="password" name="senha" class="form-control" required>
                    </div>
                    <button type="submit" name="entrar" class="btn btn-primary w-100">Entrar</button>
                    <hr>
                    <button type="submit" name="cadastrar" class="btn btn-outline-success w-100">Criar Novo Usuário</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>