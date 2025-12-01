<?php
// Importa a conexão com o banco de dados
include 'conexao.php';

// Verifica se os campos "nome" e "email" foram enviados via POST
if (isset($_POST['nome'], $_POST['email'])) {
    // Armazena os valores em variáveis locais
    $nome = $_POST['nome'];
    $email = $_POST['email'];

    // Validação de e-mail (verifica se está no formato correto)
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        
        // Prepara o comando SQL para inserir o usuário no banco
        // Os "?" são placeholders para os valores que serão passados depois
        $stmt = $conn->prepare("INSERT INTO usuarios (nome, email) VALUES (?, ?)");
        
        // "ss" significa que os dois parâmetros são strings (nome e email)
        $stmt->bind_param("ss", $nome, $email);

        // Executa o comando
        if ($stmt->execute()) {
            // Se deu certo, redireciona para a tela de cadastro com parâmetro ok=1
            // Isso fará aparecer a mensagem "cadastro concluído com sucesso"
            header("Location: cadastro_usuario.php?ok=1");
            exit; // Encerra o script depois do redirecionamento
        } else {
            // Se ocorreu erro na inserção, exibe o motivo
            echo "Erro ao cadastrar usuário: " . $stmt->error;
        }

        // Fecha o statement (boa prática)
        $stmt->close();
    } else {
        // Caso o e-mail não seja válido
        echo "E-mail inválido.";
    }
} else {
    // Caso os campos não tenham sido enviados
    echo "Preencha todos os campos.";
}

// Fecha a conexão com o banco
$conn->close();