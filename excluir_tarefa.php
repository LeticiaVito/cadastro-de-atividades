<?php
// Inclui a conexão com o banco de dados
include 'conexao.php';

// Verifica se os dados foram enviados via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitiza e valida o ID da tarefa
    $id_tarefa = isset($_POST['id_tarefa']) ? (int) $_POST['id_tarefa'] : 0;

    if ($id_tarefa > 0) {
        // Prepara a query para excluir a tarefa
        $stmt = $conn->prepare("DELETE FROM tarefa WHERE id_tarefa = ?");
        $stmt->bind_param("i", $id_tarefa);

        if ($stmt->execute()) {
            // Redireciona de volta para a página de gerenciamento
            header("Location: gerenciar_tarefas.php");
            exit;
        } else {
            echo "Erro ao excluir tarefa: " . $conn->error;
        }
    } else {
        echo "ID de tarefa inválido.";
    }
} else {
    echo "Método de requisição inválido.";
}
