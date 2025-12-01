<?php
// Conexão com o banco de dados
include 'conexao.php';

// Verifica se todos os campos esperados foram enviados via POST
if (
    isset($_POST['id_tarefa']) &&
    isset($_POST['id_usuario']) &&
    isset($_POST['descricao']) &&
    isset($_POST['setor']) &&
    isset($_POST['prioridade']) &&
    isset($_POST['status']) &&
    isset($_POST['data_cadastro'])
) {
    // Sanitização básica dos dados recebidos (trim para remover espaços extras)
    $id_tarefa = (int) $_POST['id_tarefa'];
    $id_usuario = (int) $_POST['id_usuario'];
    $descricao = trim($_POST['descricao']);
    $setor = trim($_POST['setor']);
    $prioridade = trim($_POST['prioridade']);
    $status = trim($_POST['status']);
    $data_cadastro = trim($_POST['data_cadastro']);

    // Validar valores permitidos para prioridade e status (evita dados inválidos)
    $prioridades_validas = ['baixa', 'média', 'alta'];
    $status_validos = ['a fazer', 'fazendo', 'pronto'];

    if (!in_array($prioridade, $prioridades_validas)) {
        die("Prioridade inválida.");
    }

    if (!in_array($status, $status_validos)) {
        die("Status inválido.");
    }

    // Validar formato da data (YYYY-MM-DD)
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $data_cadastro)) {
        die("Data inválida.");
    }

    // Preparar query segura para evitar SQL Injection
    $stmt = $conn->prepare("UPDATE tarefa SET id_usuario=?, descricao=?, setor=?, prioridade=?, status=?, data_cadastro=? WHERE id_tarefa=?");

    // Vincula os parâmetros (i = integer, s = string)
    $stmt->bind_param(
        "isssssi",
        $id_usuario,
        $descricao,
        $setor,
        $prioridade,
        $status,
        $data_cadastro,
        $id_tarefa
    );

    // Executa a query e verifica resultado
    if ($stmt->execute()) {
        echo "<script>alert('Cadastro atualizado com sucesso'); window.location.href='gerenciar_tarefas.php';</script>";
    } else {
        echo "Erro ao atualizar: " . $stmt->error;
    }

    // Fecha o statement
    $stmt->close();
} else {
    // Caso algum campo não tenha sido preenchido
    echo "Todos os campos devem ser preenchidos.";
}

// Fecha conexão com o banco
$conn->close();
?>