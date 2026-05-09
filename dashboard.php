<?php
include('db.php');

if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['usuario_id'];

if (isset($_POST['salvar_atividade'])) {
    $nome = $_POST['nome'];
    $desc = $_POST['descricao'];
    $inicio = $_POST['data_inicio'];
    $fim = $_POST['data_termino'];
    
    $sql = "INSERT INTO atividades (usuario_id, nome, descricao, data_inicio, data_termino) 
            VALUES ('$user_id', '$nome', '$desc', '$inicio', '$fim')";
    
    $conn->query($sql);
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Minha Agenda - Atividades</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark p-3">
        <span class="navbar-brand">Minha Agenda Eletrônica</span>
        <div class="text-white">
            Olá, <strong><?php echo $_SESSION['usuario_login']; ?></strong>! 
            <a href="logout.php" class="btn btn-danger btn-sm ms-3">Sair</a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <!-- Formuário de Cadastro -->
            <div class="col-md-4">
                <div class="card p-3 shadow-sm border-0">
                    <h4 class="mb-3">Nova Atividade</h4>
                    <form method="POST">
                        <div class="mb-2">
                            <label class="form-label">Nome:</label>
                            <input type="text" name="nome" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Descrição:</label>
                            <textarea name="descricao" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Início:</label>
                            <input type="datetime-local" name="data_inicio" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Término:</label>
                            <input type="datetime-local" name="data_termino" class="form-control" required>
                        </div>
                        <button type="submit" name="salvar_atividade" class="btn btn-success w-100 mt-2 shadow-sm">Cadastrar</button>
                    </form>
                </div>
            </div>

            <!-- Tabela de Atividades -->
            <div class="col-md-8">
                <div class="card p-3 shadow-sm border-0">
                    <h4 class="mb-3">Minhas Atividades</h4>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Atividade</th>
                                    <th>Início</th>
                                    <th>Status</th>
                                    <th class="text-center">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $resultado = $conn->query("SELECT * FROM atividades WHERE usuario_id = '$user_id' ORDER BY data_inicio ASC");
                                while($row = $resultado->fetch_assoc()):
                                    $cor = 'bg-warning'; // pendente
                                    if($row['status'] == 'concluida') $cor = 'bg-success';
                                    if($row['status'] == 'cancelada') $cor = 'bg-secondary';
                                ?>
                                <tr>
                                    <td>
                                        <strong><?php echo $row['nome']; ?></strong><br>
                                        <small class="text-muted"><?php echo $row['descricao']; ?></small>
                                    </td>
                                    <td><?php echo date('d/m H:i', strtotime($row['data_inicio'])); ?></td>
                                    <td>
                                        <span class="badge <?php echo $cor; ?> shadow-sm">
                                            <?php echo ucfirst($row['status']); ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group shadow-sm">
                                            <button type="button" class="btn btn-sm btn-outline-info dropdown-toggle" data-bs-toggle="dropdown">
                                                Status
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item" href="acoes_atividades.php?id=<?php echo $row['id']; ?>&status=pendente">Pendente</a></li>
                                                <li><a class="dropdown-item" href="acoes_atividades.php?id=<?php echo $row['id']; ?>&status=concluida">Concluída</a></li>
                                                <li><a class="dropdown-item" href="acoes_atividades.php?id=<?php echo $row['id']; ?>&status=cancelada">Cancelada</a></li>
                                            </ul>
                                            
                                            <!-- Excluir -->
                                            <a href="acoes_atividades.php?excluir=<?php echo $row['id']; ?>" 
                                               class="btn btn-sm btn-outline-danger" 
                                               onclick="return confirm('Deseja realmente excluir?')">
                                               Excluir
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4 mb-5">
            <div class="col-12">
                <div class="card p-4 shadow-sm border-0">
                    <h4>Visualização em Calendário</h4>
                    <div id="calendar"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts Necessários (Bootstrap JS para o menu de Status funcionar) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Importando FullCalendar (JS e CSS) -->
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js'></script>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
      initialView: 'dayGridMonth',
      locale: 'pt-br', 
      buttonText: {
        today: 'Hoje',
        month: 'Mês',
        week: 'Semana',
        day: 'Dia'
      },

      headerToolbar: {
        left: 'prev,next today',
        center: 'title',
        right: 'dayGridMonth,timeGridWeek,timeGridDay'
      },
      
      events: 'eventos.php',
      height: 600,
      
      eventClick: function(info) {
        alert('Atividade: ' + info.event.title + '\nStatus: ' + info.event.extendedProps.status);
      }
    });
    calendar.render();
  });
</script>

<style>
  #calendar {
    background: white;
    padding: 10px;
    border-radius: 8px;
  }
  .fc-event { cursor: pointer; };
  .fc-header-toolbar {
    margin-bottom: 1.5em !important;
  }
</style>
</body>
</html>