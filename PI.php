<?php

// =====================================
// INICIA A SESSION
// =====================================

session_start();

// =====================================
// CRIA OS PCs
// =====================================

if (!isset($_SESSION['pcs'])) {
    $_SESSION['pcs'] = [
        "PC01" => null,
        "PC02" => null,
        "PC03" => null,
        "PC04" => null
    ];
}


// =====================================
// PC SELECIONADO
// =====================================

$pcSelecionado = null;

if (isset($_GET['pc'])) {
    $pcSelecionado = $_GET['pc'];
}


// =====================================
// AGENDAR
// =====================================

if (isset($_POST['agendar'])) {
    // Pega o PC
    $pc = $_POST['pc'];

    // Horários
    $inicio = $_POST['horario_inicio'];
    $fim = $_POST['horario_fim'];
    
    // Gera protocolo e data da reserva
    $protocolo = "LAB-" . rand(1000, 9999);
    $dataReserva = date("d/m/Y H:i:s");

    // =====================================
    // VALIDAÇÃO
    // =====================================

    if ($fim <= $inicio) {
        $mensagem = "Horário inválido.";
    } else {
        // =====================================
        // SALVA NA SESSION
        // =====================================
        $_SESSION['pcs'][$pc] = [
            "protocolo" => $protocolo,
            "nome" => $_POST['nome'],
            "turma" => $_POST['turma'],
            "horario_inicio" => $inicio,
            "horario_fim" => $fim,
            "data_reserva" => $dataReserva
        ];

        // =====================================
        // HISTÓRICO JSON
        // =====================================

        // Lê arquivo JSON
        if (file_exists("data/historico.json")) {
            $json = file_get_contents("data/historico.json");
            $historico = json_decode($json, true);
        } else {
            $historico = [];
        }

        // Proteção contra null
        if ($historico == null) {
            $historico = [];
        }

        // Adiciona nova reserva
        $historico[] = [
            "protocolo" => $protocolo,
            "pc" => $pc,
            "nome" => $_POST['nome'],
            "turma" => $_POST['turma'],
            "horario_inicio" => $inicio,
            "horario_fim" => $fim,
            "data_reserva" => $dataReserva
        ];

        // Converte array para JSON
        $jsonFinal = json_encode($historico, JSON_PRETTY_PRINT);

        // Salva no arquivo
        file_put_contents("data/historico.json", $jsonFinal);

        // Mensagem
        $mensagem = "Reserva realizada com sucesso.";
    }
}


// =====================================
// CANCELAR
// =====================================

if (isset($_POST['cancelar'])) {
    $pc = $_POST['pc'];
    $_SESSION['pcs'][$pc] = null;
    $mensagem = "Reserva cancelada.";
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Agendamento</title>

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body class="bg-dark text-light">

<div class="container mt-4">
    <!-- TÍTULO -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="mb-0">
        Sistema de Agendamento
    </h1>
    <a href="historico.php" class="btn btn-info">
        <i class="fas fa-history"></i>
        Ver Histórico
    </a>
</div>
    
    <!-- DATA DO SISTEMA -->
    <p class="text-info">
        Data e hora do sistema:
        <?php echo date("d/m/Y H:i:s"); ?>
    </p>


    <!-- =====================================
         MENSAGEM
    ====================================== -->

    <?php if (isset($mensagem)) { ?>
        <div class="alert alert-info">
            <?php echo $mensagem; ?>
        </div>
    <?php } ?>

    <!-- =====================================
         LISTA DE PCs
    ====================================== -->

    <div class="row">
        <?php foreach ($_SESSION['pcs'] as $pc => $dados) { ?>
            <div class="col-6 col-md-3 mb-3">
                <div class="
                    border
                    p-4
                    rounded
                    text-center
                    <?php
                    if ($dados == null) {
                        echo "border-success";
                    } else {
                        echo "border-danger";
                    }
                    ?>
                ">
                    <h3 class="
                        <?php
                        if ($dados == null) {
                            echo "text-success";
                        } else {
                            echo "text-danger";
                        }
                        ?>
                    ">
                        <?php echo $pc; ?>
                    </h3>

                    <!-- DISPONÍVEL -->
                    <?php if ($dados == null) { ?>
                        <a
                            href="?pc=<?php echo $pc; ?>"
                            class="btn btn-success mt-2"
                        >
                            Reservar
                        </a>
                    <?php } else { ?>
                        <!-- RESERVADO -->
                        <button
                            class="btn btn-danger mt-2"
                            disabled
                        >
                            Reservado
                        </button>
                    <?php } ?>
                </div>
            </div>
        <?php } ?>
    </div>

    <hr>

    <!-- =====================================
         FORMULÁRIO
    ====================================== -->

    <?php if ($pcSelecionado != null) { ?>
        <h2>Novo Agendamento</h2>

        <form method="POST">
            <!-- PC escondido -->
            <input
                type="hidden"
                name="pc"
                value="<?php echo $pcSelecionado; ?>"
            >

            <!-- PC -->
            <div class="mb-3">
                <label class="form-label">
                    Computador
                </label>
                <input
                    type="text"
                    class="form-control"
                    value="<?php echo $pcSelecionado; ?>"
                    readonly
                >
            </div>

            <!-- Nome -->
            <div class="mb-3">
                <label class="form-label">
                    Nome
                </label>
                <input
                    type="text"
                    name="nome"
                    class="form-control"
                    required
                >
            </div>

            <!-- Turma -->
            <div class="mb-3">
                <label class="form-label">
                    Turma
                </label>
                <select
                    name="turma"
                    class="form-control"
                    required
                >
                    <option value="">Selecione a turma</option>
                    
                    <!-- REDES -->
                    <optgroup label="Redes">
                        <option>1º Redes A</option>
                        <option>1º Redes B</option>
                        <option>2º Redes A</option>
                        <option>2º Redes B</option>
                        <option>3º Redes A</option>
                        <option>3º Redes B</option>
                    </optgroup>
                    
                    <!-- LOGÍSTICA -->
                    <optgroup label="Logística">
                        <option>1º Logística A</option>
                        <option>1º Logística B</option>
                        <option>2º Logística A</option>
                        <option>2º Logística B</option>
                        <option>3º Logística A</option>
                        <option>3º Logística B</option>
                    </optgroup>
                    
                    <!-- ADMINISTRAÇÃO -->
                    <optgroup label="Administração">
                        <option>1º Administração A</option>
                        <option>1º Administração B</option>
                        <option>2º Administração A</option>
                        <option>2º Administração B</option>
                        <option>3º Administração A</option>
                        <option>3º Administração B</option>
                    </optgroup>
                </select>
            </div>

            <!-- Horário inicial -->
            <div class="mb-3">
                <label class="form-label">
                    Horário inicial
                </label>
                <input
                    type="time"
                    name="horario_inicio"
                    class="form-control"
                    required
                >
            </div>

            <!-- Horário final -->
            <div class="mb-3">
                <label class="form-label">
                    Horário final
                </label>
                <input
                    type="time"
                    name="horario_fim"
                    class="form-control"
                    required
                >
            </div>

            <!-- BOTÃO -->
            <button
                type="submit"
                name="agendar"
                class="btn btn-primary"
            >
                Agendar
            </button>
        </form>
    <?php } ?>

    <hr>

    <!-- =====================================
         RESERVAS
    ====================================== -->

    <h2>Reservas Atuais</h2>

    <?php foreach ($_SESSION['pcs'] as $pc => $dados) { ?>
        <?php if ($dados != null) { ?>
            <div class="card bg-secondary text-light mb-3">
                <div class="card-body">
                    <h4><?php echo $pc; ?></h4>

                    <p>
                        <strong>Nome:</strong>
                        <?php echo $dados['nome']; ?>
                    </p>

                    <p>
                        <strong>Turma:</strong>
                        <?php echo $dados['turma']; ?>
                    </p>

                    <p>
                        <strong>Horário:</strong>
                        <?php echo $dados['horario_inicio']; ?>
                        até
                        <?php echo $dados['horario_fim']; ?>
                    </p>

                    <!-- PROTOCOLO E DATA DENTRO DO CARD -->
                    <p>
                        <strong>Protocolo:</strong>
                        <?php echo $dados['protocolo']; ?>
                    </p>

                    <p>
                        <strong>Data da Reserva:</strong>
                        <?php echo $dados['data_reserva']; ?>
                    </p>

                    <!-- CANCELAR -->
                    <form method="POST">
                        <input
                            type="hidden"
                            name="pc"
                            value="<?php echo $pc; ?>"
                        >
                        <button
                            type="submit"
                            name="cancelar"
                            class="btn btn-warning"
                        >
                            Cancelar Reserva
                        </button>
                    </form>
                </div>
            </div>
        <?php } ?>
    <?php } ?>
</div>

</body>
</html>