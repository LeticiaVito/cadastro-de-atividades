<?php
include 'conexao.php';

$id_tarefa = $_GET['id_tarefa'] ?? null;

if ($id_tarefa) {
    $sql = "SELECT * FROM tarefa WHERE id_tarefa = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_tarefa);
    $stmt->execute();
    $result = $stmt->get_result();
    $tarefa = $result->fetch_assoc();
} else {
    echo "ID da tarefa não informado.";
    exit;
}

$usuarios = $conn->query("SELECT id, nome FROM usuario");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Tarefa</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <header>
        <div class="titulo">Gerenciamento de Tarefas</div>
        <nav>
            <a href="cadastro_usuario.php">Cadastro de Usuário</a>
            <a href="cadastro_tarefa.php">Cadastro de Tarefas</a>
            <a href="gerenciar_tarefas.php">Gerenciar Tarefas</a>
        </nav>
    </header>

    <main>
        <h2>Editar Tarefa</h2>
        <form action="atualizar_tarefa.php" method="POST">
            <input type="hidden" name="id_tarefa" value="<?= $tarefa['id_tarefa'] ?>">

            <label>Usuário:</label>
            <select name="id_usuario" required>
                <?php while ($u = $usuarios->fetch_assoc()): ?>
                    <option value="<?= $u['id'] ?>" <?= $u['id'] == $tarefa['id_usuario'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($u['nome']) ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label>Descrição:</label>
            <input type="text" name="descricao" value="<?= htmlspecialchars($tarefa['descricao']) ?>" required>

            <label>Setor:</label>
            <input type="text" name="setor" value="<?= htmlspecialchars($tarefa['setor']) ?>" required>

            <label>Prioridade:</label>
            <select name="prioridade" required>
                <option value="baixa" <?= $tarefa['prioridade'] == 'baixa' ? 'selected' : '' ?>>Baixa</option>
                <option value="média" <?= $tarefa['prioridade'] == 'média' ? 'selected' : '' ?>>Média</option>
                <option value="alta" <?= $tarefa['prioridade'] == 'alta' ? 'selected' : '' ?>>Alta</option>
            </select>

            <label>Status:</label>
            <select name="status" required>
                <option value="a fazer" <?= $tarefa['status'] == 'a fazer' ? 'selected' : '' ?>>A Fazer</option>
                <option value="fazendo" <?= $tarefa['status'] == 'fazendo' ? 'selected' : '' ?>>Fazendo</option>
                <option value="pronto" <?= $tarefa['status'] == 'pronto' ? 'selected' : '' ?>>Pronto</option>
            </select>

            <label>Data Cadastro:</label>
            <input type="date" name="data_cadastro" value="<?= $tarefa['data_cadastro'] ?>" required>

            <button type="submit">Atualizar</button>
        </form>
    </main>
</body>
</html>