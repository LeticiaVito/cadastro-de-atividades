<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8"> 
    <title>Cadastro de Usuário</title>
    <link rel="stylesheet" href="estilo.css"> 
</head>
<body>
   
    <header>
        <div class="titulo">Gerenciamento de Tarefas</div>
        <nav>
            <!-- Menu principal (obrigatório na prova) -->
            <a href="cadastro_usuario.php">Cadastro de Usuário</a>
            <a href="cadastro_tarefa.php">Cadastro de Tarefas</a>
            <a href="gerenciar_tarefas.php">Gerenciar Tarefas</a>
        </nav>
    </header>

    <main>
        <h2>Cadastro de Usuário</h2>

        <!-- Se o parâmetro "ok" existir na URL, exibe a mensagem de sucesso -->
        <?php if (isset($_GET['ok'])): ?>
            <p style="color: green; font-weight: bold;">
                cadastro concluído com sucesso
            </p>
        <?php endif; ?>

        <!-- Formulário de cadastro -->
        <!-- action: envia os dados para "processa_cadastro.php" -->
        <!-- method POST: os dados não aparecem na URL -->
        <form action="processa_cadastro.php" method="POST">

            <!-- Campo Nome (obrigatório) -->
            <label for="nome">Nome:</label>
            <input type="text" name="nome" id="nome" required>

            <!-- Campo Email (obrigatório e validado como e-mail) -->
            <label for="email">E-mail:</label>
            <input type="email" name="email" id="email" required>

            <!-- Botão de envio -->
            <input type="submit" value="Cadastrar">
        </form>
    </main>
</body>
</html>
