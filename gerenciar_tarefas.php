<?php
// Inclui o arquivo de conexão com o banco de dados
include 'conexao.php';

// Consulta todas as tarefas junto com o nome do usuário responsável
$sql = "SELECT t.id_tarefa, t.descricao, t.setor, t.prioridade, t.status, u.nome AS usuarios
        FROM tarefa t
        JOIN usuarios u ON t.id_usuario = u.id";
$result = $conn->query($sql);

// Cria um array para armazenar as tarefas separadas por status
$tarefas = [
    "a fazer" => [],
    "fazendo" => [],
    "pronto"  => []
];

// Percorre o resultado da consulta e organiza as tarefas no array por status
while ($row = $result->fetch_assoc()) {
    // Garante que o status existe no array antes de adicionar
    if (isset($tarefas[$row['status']])) {
        $tarefas[$row['status']][] = $row;
    }
}

// Define rótulos amigáveis para exibição no título das colunas
$rotulos = [
    "a fazer" => "A Fazer",
    "fazendo" => "Fazendo",
    "pronto"  => "Pronto"
];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciamento de Tarefas</title>
    <!-- Importa o arquivo de estilos -->
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <!-- Cabeçalho com título e menu de navegação -->
    <header>
        <div class="titulo">Gerenciamento de Tarefas</div>
        <nav>
            <a href="cadastro_usuario.php">Cadastro de Usuário</a>
            <a href="cadastro_tarefa.php">Cadastro de Tarefas</a>
            <a href="gerenciar_tarefas.php">Gerenciar Tarefas</a>
        </nav>
    </header>

    <main>
        <h2>Tarefas</h2>

        <!-- Container principal das colunas -->
        <div class="tarefas-container">
            <?php foreach ($tarefas as $status => $lista): ?>
                
                <!-- Cada coluna representa um status -->
                <section class="coluna" aria-label="<?= $rotulos[$status] ?>">
                    <h3><?= $rotulos[$status] ?></h3>

                    <!-- Caso não haja tarefas neste status -->
                    <?php if (empty($lista)): ?>
                        <p class="sem-tarefas">Nenhuma tarefa nesta coluna</p>
                    <?php endif; ?>

                    <!-- Lista de tarefas da coluna -->
                    <?php foreach ($lista as $t): ?>
                        <article class="tarefa" data-prioridade="<?= htmlspecialchars($t['prioridade']) ?>">
                            
                            <!-- Descrição e detalhes da tarefa -->
                            <strong><?= htmlspecialchars($t['descricao']) ?></strong>
                            <p><strong>Setor:</strong> <?= htmlspecialchars($t['setor']) ?></p>
                            <p><strong>Prioridade:</strong> <?= ucfirst(htmlspecialchars($t['prioridade'])) ?></p>
                            <p><strong>Vinculado a:</strong> <?= htmlspecialchars($t['usuario']) ?></p>

                            <!-- Botões de ação -->
                            <div class="acoes">
                                <!-- Botão Editar -->
                                <form action="editar_tarefa.php" method="GET" style="display:inline;">
                                    <input type="hidden" name="id_tarefa" value="<?= $t['id_tarefa'] ?>">
                                    <button type="submit" aria-label="Editar tarefa">Editar</button>
                                </form>

                                <!-- Botão Excluir -->
                                <form action="excluir_tarefa.php" method="POST" 
                                      onsubmit="return confirm('Confirmar exclusão?')" style="display:inline;">
                                    <input type="hidden" name="id_tarefa" value="<?= $t['id_tarefa'] ?>">
                                    <button type="submit" aria-label="Excluir tarefa">Excluir</button>
                                </form>

                                <!-- Alterar status (apenas se não estiver em 'pronto') -->
                                <?php if ($status === 'a fazer' || $status === 'fazendo'): ?>
                                    <p><strong>Alterar status:</strong></p>
                                    <form action="atualizar_status.php" method="POST" style="display:inline;">
                                        <input type="hidden" name="id_tarefa" value="<?= $t['id_tarefa'] ?>">
                                        <!-- Define o próximo status com base no status atual -->
                                        <input type="hidden" name="novo_status" 
                                               value="<?= $status === 'a fazer' ? 'fazendo' : 'pronto' ?>">
                                        <button type="submit">
                                            <?= $status === 'a fazer' ? 'Mover para Fazendo' : 'Mover para Pronto' ?>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </section>
            <?php endforeach; ?>
        </div>
    </main>
</body>
</html>
