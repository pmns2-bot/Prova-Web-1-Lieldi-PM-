<?php
require_once 'db.php';
session_start();
require_once 'auth.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM consultas WHERE id = ?");
$stmt->execute([$id]);
$consulta = $stmt->fetch(PDO::FETCH_ASSOC);

$pets = $pdo->query("SELECT pets.*, tutores.nome AS tutor_nome
                    FROM pets
                    INNER JOIN tutores ON pets.tutor_id = tutores.id
                    ORDER BY pets.nome")->fetchAll(PDO::FETCH_ASSOC);

$veterinarios = $pdo->query("SELECT * FROM veterinarios ORDER BY nome")->fetchAll(PDO::FETCH_ASSOC);
$procedimentos = $pdo->query("SELECT * FROM procedimentos ORDER BY nome")->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->prepare("SELECT procedimento_id FROM consulta_procedimentos WHERE consulta_id = ?");
$stmt->execute([$id]);
$procedimentosConsulta = $stmt->fetchAll(PDO::FETCH_COLUMN);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pet_id = $_POST['pet_id'];
    $veterinario_id = $_POST['veterinario_id'];
    $data_hora = $_POST['data_hora'];
    $descricao = $_POST['descricao'];
    $status = $_POST['status'];
    $procedimentosSelecionados = $_POST['procedimentos'] ?? [];

    $stmt = $pdo->prepare("UPDATE consultas SET pet_id = ?, veterinario_id = ?, data_hora = ?, descricao = ?, status = ? WHERE id = ?");

    if ($stmt->execute([$pet_id, $veterinario_id, $data_hora, $descricao, $status, $id])) {
        foreach ($procedimentosSelecionados as $procedimento_id) {
            $stmtProcedimento = $pdo->prepare("INSERT INTO consulta_procedimentos (consulta_id, procedimento_id, quantidade) VALUES (?, ?, ?)");
            $stmtProcedimento->execute([$id, $procedimento_id, 1]);
        }

        header('Location: show-consulta.php?id=' . $id);
        exit;
    } else {
        echo "Erro ao atualizar consulta.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Consulta</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <h1>Sistema PetVet</h1>
        <nav>
            <ul>
                <li><a href="/index.php">Home</a></li>
                <li><a href="/php/index-consulta.php">Listar Consultas</a></li>
                <li><a href="/php/logout.php">Logout (<?= $_SESSION['username'] ?>)</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h2>Editar Consulta</h2>

        <form method="POST">
            <label for="pet_id">Pet:</label>
            <select id="pet_id" name="pet_id" required>
                <?php foreach ($pets as $pet): ?>
                    <option value="<?= $pet['id'] ?>" <?= $consulta['pet_id'] == $pet['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($pet['nome']) ?> - Tutor: <?= htmlspecialchars($pet['tutor_nome']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="veterinario_id">Veterinário:</label>
            <select id="veterinario_id" name="veterinario_id" required>
                <?php foreach ($veterinarios as $veterinario): ?>
                    <option value="<?= $veterinario['id'] ?>" <?= $consulta['veterinario_id'] == $veterinario['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($veterinario['nome']) ?> - <?= htmlspecialchars($veterinario['especialidade']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="data_hora">Data e Hora:</label>
            <input type="datetime-local" id="data_hora" name="data_hora" value="<?= date('Y-m-d\TH:i', strtotime($consulta['data_hora'])) ?>" required>

            <label for="status">Status:</label>
            <select id="status" name="status" required>
                <option value="Agendada" <?= $consulta['status'] == 'Agendada' ? 'selected' : '' ?>>Agendada</option>
                <option value="Realizada" <?= $consulta['status'] == 'Realizada' ? 'selected' : '' ?>>Realizada</option>
                <option value="Cancelada" <?= $consulta['status'] == 'Cancelada' ? 'selected' : '' ?>>Cancelada</option>
            </select>

            <label for="descricao">Descrição:</label>
            <textarea id="descricao" name="descricao" rows="4"><?= htmlspecialchars($consulta['descricao']) ?></textarea>

            <fieldset>
                <legend>Procedimentos</legend>
                <?php foreach ($procedimentos as $procedimento): ?>
                    <label>
                        <input type="checkbox" name="procedimentos[]" value="<?= $procedimento['id'] ?>" <?= in_array($procedimento['id'], $procedimentosConsulta) ? 'checked' : '' ?>>
                        <?= htmlspecialchars($procedimento['nome']) ?> - R$ <?= number_format($procedimento['valor'], 2, ',', '.') ?>
                    </label>
                <?php endforeach; ?>
            </fieldset>

            <button type="submit">Atualizar</button>
        </form>
    </main>
</body>
</html>
