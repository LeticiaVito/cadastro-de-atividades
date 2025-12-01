
<?php
include 'conexao.php';

// Consulta os usuários cadastrados para preencher o <select>
$usuarios = $conn->query("SELECT id, nome FROM usuarios");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Tarefa</title>
    <link rel="stylesheet" href="estilo.css"> <!-- Arquivo CSS externo -->
</head>
<body>
    <!-- Cabeçalho com título e menu principal -->
    <header>
        <div class="titulo">Gerenciamento de Tarefas</div>
        <nav>
            <a href="cadastro_usuario.php">Cadastro de Usuário</a>
            <a href="cadastro_tarefa.php">Cadastro de Tarefas</a>
            <a href="gerenciar_tarefas.php">Gerenciar Tarefas</a>
        </nav>
    </header>

    <main>
        <h2>Cadastro de Tarefa</h2>

        <!-- Mensagem de sucesso, se vier parâmetro ok=1 na URL -->
        <?php if (isset($_GET['ok'])): ?>
            <p style="color: green; font-weight: bold;">
                cadastro concluído com sucesso
            </p>
        <?php endif; ?>

        <!-- Formulário de cadastro de tarefa -->
        <form action="processa_tarefa.php" method="POST">

            <!-- Descrição da tarefa -->
            <label for="descricao">Descrição:</label>
            <input type="text" name="descricao" id="descricao" required></textarea>

            <!-- Setor -->
            <label for="setor">Setor:</label>
            <input type="text" name="setor" id="setor" required>

            <!-- Usuário vinculado (lista vinda do banco) -->
            <label for="id_usuario">Usuário:</label>
            <select name="id_usuario" id="id_usuario" required>
                <option value="" disabled selected>Selecione o usuário</option>
                <?php while ($u = $usuarios->fetch_assoc()): ?>
                    <option value="<?= $u['id'] ?>">
                        <?= htmlspecialchars($u['nome']) ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <!-- Prioridade -->
            <label for="prioridade">Prioridade:</label>
            <select name="prioridade" id="prioridade" required>
                <option value="baixa" selected>Baixa</option>
                <option value="média">Média</option>
                <option value="alta">Alta</option>
            </select>

            <!-- Botão de envio -->
            <input type="submit" value="Cadastrar">
        </form>
    </main>
</body>
</html>