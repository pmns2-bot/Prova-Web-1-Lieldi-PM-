<?php
require_once 'db.php';
session_start();
require_once 'auth.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM pets WHERE id = ?");
$stmt->execute([$id]);
$pet = $stmt->fetch(PDO::FETCH_ASSOC);

$stmt = $pdo->query("SELECT * FROM tutores ORDER BY nome");
$tutores = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $especie = $_POST['especie'];
    $raca = $_POST['raca'];
    $data_nascimento = $_POST['data_nascimento'];
    $tutor_id = $_POST['tutor_id'];

    $stmt = $pdo->prepare("UPDATE pets SET nome = ?, especie = ?, raca = ?, data_nascimento = ?, tutor_id = ? WHERE id = ?");
    if ($stmt->execute([$nome, $especie, $raca, $data_nascimento, $tutor_id, $id])) {
        header('Location: index-pet.php');
    } else {
        echo "Erro ao atualizar pet.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Pet</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <h1>Sistema PetVet</h1>
        <nav>
            <ul>
                <li><a href="/index.php">Home</a></li>
                <li><a href="/php/index-pet.php">Listar Pets</a></li>
                <li><a href="/php/index-tutor.php">Listar Tutores</a></li>
                <li><a href="/php/logout.php">Logout (<?= $_SESSION['username'] ?>)</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h2>Editar Pet</h2>

        <form method="POST">
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($pet['nome']) ?>" required>

            <label for="especie">Espécie:</label>
            <input type="text" id="especie" name="especie" value="<?= htmlspecialchars($pet['especie']) ?>" required>

            <label for="raca">Raça:</label>
            <input type="text" id="raca" name="raca" value="<?= htmlspecialchars($pet['raca']) ?>" required>

            <label for="data_nascimento">Data de Nascimento:</label>
            <input type="date" id="data_nascimento" name="data_nascimento" value="<?= $pet['data_nascimento'] ?>" required>

            <label for="tutor">Tutor:</label>
            <select id="tutor" name="tutor" required>
                <option value="">Selecione um tutor</option>
                <?php foreach ($tutores as $tutor): ?>
                    <option value="<?= $tutor['id'] ?>" <?= $tutor['id'] == $pet['tutor_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($tutor['nome']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit">Atualizar</button>
        </form>
    </main>
</body>
</html>
