<?php
// Importa a conexão com o banco
include 'conexao.php';

// Verifica se todos os campos foram enviados pelo formulário
if (isset($_POST['descricao'], $_POST['setor'], $_POST['id_usuario'], $_POST['prioridade'])) {
    
    // Armazena os dados recebidos em variáveis
    $descricao   = $_POST['descricao'];
    $setor       = $_POST['setor'];
    $id_usuario  = $_POST['id_usuario'];
    $prioridade  = $_POST['prioridade'];
    
    // Status inicial da tarefa sempre será "a fazer"
    $status = 'a fazer';
    
    // Data atual (aqui estamos pegando só a data, mas no banco já configuramos TIMESTAMP)
    $data_cadastro = date('Y-m-d');

    // Prepara a query para inserir a nova tarefa
    $stmt = $conn->prepare("
        INSERT INTO tarefa (id_usuario, descricao, setor, prioridade, status, data_cadastro) 
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    
    // "isssss" → significa: int, string, string, string, string, string
    $stmt->bind_param("isssss", $id_usuario, $descricao, $setor, $prioridade, $status, $data_cadastro);

    // Executa a query
    if ($stmt->execute()) {
        // Se deu certo, redireciona de volta com parâmetro ok=1
        header("Location: cadastro_tarefa.php?ok=1");
        exit; // Encerra o script
    } else {
        // Caso dê erro na execução
        echo "Erro ao cadastrar tarefa: " . $stmt->error;
    }

    // Fecha o statement
    $stmt->close();

} else {
    // Caso os campos não tenham sido enviados
    echo "Preencha todos os campos.";
}

// Fecha a conexão com o banco
$conn->close();
