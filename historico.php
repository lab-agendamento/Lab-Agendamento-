<?php
session_start();

// Lê o arquivo de histórico
if (file_exists("data/historico.json")) {
    $json = file_get_contents("data/historico.json");
    $historico = json_decode($json, true);
    
    if ($historico == null) {
        $historico = [];
    }
} else {
    $historico = [];
}

// Inverte o array para mostrar as reservas mais recentes primeiro
$historico = array_reverse($historico);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Histórico de Reservas - Sistema de Agendamento</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome para ícones -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    


    <style>
        .table-hover tbody tr:hover {
            background-color: rgba(255, 255, 255, 0.1) !important;
            cursor: pointer;
        }
        .protocolo-badge {
            font-family: monospace;
            font-size: 0.9rem;
            letter-spacing: 1px;
        }
        .card-stats {
            transition: transform 0.2s;
        }
        .card-stats:hover {
            transform: translateY(-5px);
        }
        .filtros-card {
            background: #2d2d2d;
            border: none;
        }
        .table-dark {
            background-color: #1a1a1a;
        }
        .table-dark th {
            border-bottom-color: #404040;
        }
    </style>
</head>

<body class="bg-dark text-light">

<div class="container mt-4 mb-5">
    
    <!-- CABEÇALHO -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
        <div>
            <h1>
                <i class="fas fa-history text-info"></i>
                Histórico de Reservas
            </h1>
            <p class="text-muted">
                <i class="fas fa-calendar-alt"></i>
                Data e hora: <?php echo date("d/m/Y H:i:s"); ?>
            </p>
        </div>
        <div>
            <a href="PI.php" class="btn btn-primary">
                <i class="fas fa-arrow-left"></i>
                Voltar para Reservas
            </a>
        </div>
    </div>

    <!-- CARDS DE ESTATÍSTICAS -->
    <?php 
    $totalReservas = count($historico);
    
    // Conta PCs únicos (verifica se existe a chave 'pc')
    $pcsUsados = [];
    foreach ($historico as $reserva) {
        if (isset($reserva['pc'])) {
            $pcsUsados[] = $reserva['pc'];
        }
    }
    $totalPcs = count(array_unique($pcsUsados));
    
    // Conta turmas únicas
    $turmasUnicas = [];
    foreach ($historico as $reserva) {
        if (isset($reserva['turma'])) {
            $turmasUnicas[] = $reserva['turma'];
        }
    }
    $totalTurmas = count(array_unique($turmasUnicas));
    ?>
    
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card bg-primary text-white card-stats">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Total de Reservas</h6>
                            <h2 class="mb-0"><?php echo $totalReservas; ?></h2>
                        </div>
                        <i class="fas fa-calendar-check fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-3">
            <div class="card bg-success text-white card-stats">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Computadores Usados</h6>
                            <h2 class="mb-0"><?php echo $totalPcs; ?></h2>
                        </div>
                        <i class="fas fa-computer fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-3">
            <div class="card bg-info text-white card-stats">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Turmas Diferentes</h6>
                            <h2 class="mb-0"><?php echo $totalTurmas; ?></h2>
                        </div>
                        <i class="fas fa-users fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- FILTROS -->
    <div class="card bg-secondary filtros-card mb-4">
        <div class="card-body">
            <h5 class="card-title">
                <i class="fas fa-filter"></i>
                Filtros
            </h5>
            <div class="row">
                <div class="col-md-4 mb-2">
                    <input type="text" id="filtroNome" class="form-control" placeholder="🔍 Filtrar por nome...">
                </div>
                <div class="col-md-4 mb-2">
                    <input type="text" id="filtroPC" class="form-control" placeholder="🔍 Filtrar por PC...">
                </div>
                <div class="col-md-4 mb-2">
                    <input type="text" id="filtroTurma" class="form-control" placeholder="🔍 Filtrar por turma...">
                </div>
            </div>
            <button class="btn btn-sm btn-outline-light mt-2" onclick="limparFiltros()">
                <i class="fas fa-eraser"></i> Limpar Filtros
            </button>
        </div>
    </div>

    <!-- TABELA DE HISTÓRICO -->
    <?php if (count($historico) > 0) { ?>
        <div class="table-responsive">
            <table class="table table-dark table-hover" id="tabelaHistorico">
                <thead>
                    <tr>
                        <th><i class="fas fa-hashtag"></i> Protocolo</th>
                        <th><i class="fas fa-computer"></i> PC</th>
                        <th><i class="fas fa-user"></i> Nome</th>
                        <th><i class="fas fa-graduation-cap"></i> Turma</th>
                        <th><i class="fas fa-clock"></i> Horário</th>
                        <th><i class="fas fa-calendar-day"></i> Data da Reserva</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($historico as $reserva) { ?>
                        <?php
                        // CORREÇÃO: Verifica se as chaves existem antes de usar
                        $protocolo = isset($reserva['protocolo']) ? $reserva['protocolo'] : (isset($reserva['protocol']) ? $reserva['protocol'] : 'N/A');
                        $pc = isset($reserva['pc']) ? $reserva['pc'] : 'N/A';
                        $nome = isset($reserva['nome']) ? $reserva['nome'] : 'N/A';
                        $turma = isset($reserva['turma']) ? $reserva['turma'] : 'N/A';
                        $horarioInicio = isset($reserva['horario_inicio']) ? $reserva['horario_inicio'] : 'N/A';
                        $horarioFim = isset($reserva['horario_fim']) ? $reserva['horario_fim'] : 'N/A';
                        $dataReserva = isset($reserva['data_reserva']) ? $reserva['data_reserva'] : 'N/A';
                        ?>
                        <tr>
                            <td>
                                <span class="badge bg-info protocolo-badge">
                                    <?php echo htmlspecialchars($protocolo); ?>
                                </span>
                            </td>
                            <td><strong><?php echo htmlspecialchars($pc); ?></strong></td>
                            <td><?php echo htmlspecialchars($nome); ?></td>
                            <td>
                                <span class="badge bg-secondary">
                                    <?php echo htmlspecialchars($turma); ?>
                                </span>
                            </td>
                            <td>
                                <i class="fas fa-play-circle text-success"></i>
                                <?php echo htmlspecialchars($horarioInicio); ?>
                                <i class="fas fa-arrow-right text-muted mx-1"></i>
                                <i class="fas fa-stop-circle text-danger"></i>
                                <?php echo htmlspecialchars($horarioFim); ?>
                            </td>
                            <td>
                                <i class="fas fa-calendar-alt text-info"></i>
                                <?php echo htmlspecialchars($dataReserva); ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        
        <!-- CONTADOR -->
        <div class="alert alert-info mt-3" id="contadorAlert">
            <i class="fas fa-info-circle"></i>
            Mostrando <strong id="totalVisivel"><?php echo count($historico); ?></strong> de 
            <strong><?php echo count($historico); ?></strong> reservas
        </div>
        
    <?php } else { ?>
        <!-- NENHUMA RESERVA ENCONTRADA -->
        <div class="alert alert-warning text-center">
            <i class="fas fa-exclamation-triangle fa-3x mb-3"></i>
            <h4>Nenhuma reserva encontrada!</h4>
            <p>Faça uma reserva no <a href="index.php" class="alert-link">sistema principal</a></p>
        </div>
    <?php } ?>

</div>

<!-- JavaScript para os filtros -->
<script>
    function filtrarTabela() {
        // Pega os valores dos filtros
        let filtroNome = document.getElementById('filtroNome').value.toLowerCase();
        let filtroPC = document.getElementById('filtroPC').value.toLowerCase();
        let filtroTurma = document.getElementById('filtroTurma').value.toLowerCase();
        
        // Pega todas as linhas da tabela
        let tabela = document.getElementById('tabelaHistorico');
        if (!tabela) return;
        
        let linhas = tabela.querySelectorAll('tbody tr');
        let totalVisivel = 0;
        
        // Para cada linha, verifica se passa nos filtros
        for (let linha of linhas) {
            let nome = linha.cells[2] ? linha.cells[2].textContent.toLowerCase() : '';
            let pc = linha.cells[1] ? linha.cells[1].textContent.toLowerCase() : '';
            let turma = linha.cells[3] ? linha.cells[3].textContent.toLowerCase() : '';
            
            // Verifica se atende a todos os filtros
            let mostraNome = nome.includes(filtroNome);
            let mostraPC = pc.includes(filtroPC);
            let mostraTurma = turma.includes(filtroTurma);
            
            if (mostraNome && mostraPC && mostraTurma) {
                linha.style.display = '';
                totalVisivel++;
            } else {
                linha.style.display = 'none';
            }
        }
        
        // Atualiza o contador
        let totalVisivelSpan = document.getElementById('totalVisivel');
        if (totalVisivelSpan) {
            totalVisivelSpan.textContent = totalVisivel;
        }
    }
    
    function limparFiltros() {
        document.getElementById('filtroNome').value = '';
        document.getElementById('filtroPC').value = '';
        document.getElementById('filtroTurma').value = '';
        filtrarTabela();
    }
    
    // Adiciona eventos aos filtros
    let filtroNome = document.getElementById('filtroNome');
    let filtroPC = document.getElementById('filtroPC');
    let filtroTurma = document.getElementById('filtroTurma');
    
    if (filtroNome) filtroNome.addEventListener('keyup', filtrarTabela);
    if (filtroPC) filtroPC.addEventListener('keyup', filtrarTabela);
    if (filtroTurma) filtroTurma.addEventListener('keyup', filtrarTabela);
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>