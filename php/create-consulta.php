<?php
require_once 'db.php';
session_start();
require_once 'auth.php';

$pets = $pdo->query("SELECT pets.*, tutores.nome AS tutor_nome
                    FROM pets
                    INNER JOIN tutores ON pets.tutor_id = tutores.id
                    ORDER BY pets.nome")->fetchAll(PDO::FETCH_ASSOC);

$veterinarios = $pdo->query("SELECT * FROM veterinarios ORDER BY nome")->fetchAll(PDO::FETCH_ASSOC);
$procedimentos = $pdo->query("SELECT * FROM procedimentos ORDER BY nome")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pet_id = $_POST['pet_id'];
    $veterinario_id = $_POST['veterinario_id'];
    $data_hora = $_POST['data_hora'];
    $descricao = $_POST['descricao'];
    $status = $_POST['status'];
    $procedimentosSelecionados = $_POST['procedimentos'] ?? [];

    $stmt = $pdo->prepare("INSERT INTO consultas (pet_id, veterinario_id, data_hora, descricao, status) VALUES (?, ?, ?, ?, ?)");

    if ($stmt->execute([$pet_id, $veterinario_id, $data_hora, $descricao, $status])) {
        $consulta_id = $pdo->lastInsertId();

        foreach ($procedimentosSelecionados as $procedimento_id) {
            $stmtProcedimento = $pdo->prepare("INSERT INTO consulta_procedimentos (consulta_id, procedimento_id, quantidade) VALUES (?, ?, ?)");
            $stmtProcedimento->execute([$procedimento_id, $consulta_id, 1]);
        }

        header('Location: index-consulta.php');
        exit;
    } else {
        echo "Erro ao cadastrar consulta.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adicionar Consulta</title>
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
        <h2>Adicionar Consulta</h2>

        <form method="POST">
            <label for="pet_id">Pet:</label>
            <select id="pet_id" name="pet_id" required>
                <option value="">Selecione um pet</option>
                <?php foreach ($pets as $pet): ?>
                    <option value="<?= $pet['id'] ?>">
                        <?= htmlspecialchars($pet['nome']) ?> - Tutor: <?= htmlspecialchars($pet['tutor_nome']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="veterinario_id">Veterinário:</label>
            <select id="veterinario_id" name="veterinario_id" required>
                <option value="">Selecione um veterinário</option>
                <?php foreach ($veterinarios as $veterinario): ?>
                    <option value="<?= $veterinario['id'] ?>">
                        <?= htmlspecialchars($veterinario['nome']) ?> - <?= htmlspecialchars($veterinario['especialidade']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="data_hora">Data e Hora:</label>
            <input type="datetime-local" id="data_hora" name="data_hora" required>

            <label for="status">Status:</label>
            <select id="status" name="status" required>
                <option value="Agendada">Agendada</option>
                <option value="Realizada">Realizada</option>
                <option value="Cancelada">Cancelada</option>
            </select>

            <label for="descricao">Descrição:</label>
            <textarea id="descricao" name="descricao" rows="4"></textarea>

            <fieldset>
                <legend>Procedimentos</legend>
                <?php foreach ($procedimentos as $procedimento): ?>
                    <label>
                        <input type="checkbox" name="procedimentos[]" value="<?= $procedimento['id'] ?>">
                        <?= htmlspecialchars($procedimento['nome']) ?> - R$ <?= number_format($procedimento['valor'], 2, ',', '.') ?>
                    </label>
                <?php endforeach; ?>
            </fieldset>

            <button type="submit">Cadastrar</button>
        </form>
    </main>
</body>
</html>
