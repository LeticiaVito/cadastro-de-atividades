<?php
// Inclui a conexão com o banco de dados
include 'conexao.php';

// Verifica se os dados foram enviados via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitiza e valida os dados recebidos
    $id_tarefa   = isset($_POST['id_tarefa']) ? (int) $_POST['id_tarefa'] : 0;
    $novo_status = isset($_POST['novo_status']) ? strtolower(trim($_POST['novo_status'])) : '';

    // Lista de status permitidos para evitar valores inválidos
    $status_permitidos = ['a fazer', 'fazendo', 'pronto'];

    if ($id_tarefa > 0 && in_array($novo_status, $status_permitidos)) {
        // Prepara a query para atualizar o status
        $stmt = $conn->prepare("UPDATE tarefa SET status = ? WHERE id_tarefa = ?");
        $stmt->bind_param("si", $novo_status, $id_tarefa);

        if ($stmt->execute()) {
            // Redireciona de volta para a página de gerenciamento
            header("Location: gerenciar_tarefas.php");
            exit;
        } else {
            echo "Erro ao atualizar status: " . $conn->error;
        }
    } else {
        echo "Dados inválidos para atualização.";
    }
} else {
    echo "Método de requisição inválido.";
}