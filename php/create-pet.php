<?php
require_once 'db.php';
session_start();
require_once 'auth.php';

$stmt = $pdo->query("SELECT * FROM tutores ORDER BY nome");
$tutores = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $especie = $_POST['especie'];
    $raca = $_POST['raca'];
    $data_nascimento = $_POST['data_nascimento'];
    $tutor_id = $_POST['tutor_id'];

    $stmt = $pdo->prepare("INSERT INTO pets (nome, especie, raca, data_nascimento, tutor_id) VALUES (?, ?, ?, ?, ?)");
    if ($stmt->execute([$nome, $especie, $raca, $data_nascimento, $tutor_id])) {
        header('Location: index-pet.php');
    } else {
        echo "Erro ao cadastrar pet.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Pet</title>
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
        <h2>Cadastrar Pet</h2>

        <form method="POST">
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" required>

            <label for="especie">Espécie:</label>
            <input type="text" id="especie" name="especie" required>

            <label for="raca">Raça:</label>
            <input type="text" id="raca" name="raca" required>

            <label for="data_nascimento">Data de Nascimento:</label>
            <input type="date" id="data_nascimento" name="data_nascimento" required>

            <label for="tutor">Tutor:</label>
            <select id="tutor" name="tutor" required>
                <option value="">Selecione um tutor</option>
                <?php foreach ($tutores as $tutor): ?>
                    <option value="<?= $tutor['id'] ?>"><?= htmlspecialchars($tutor['nome']) ?></option>
                <?php endforeach; ?>
            </select>

            <button type="submit">Cadastrar</button>
        </form>
    </main>
</body>
</html>
