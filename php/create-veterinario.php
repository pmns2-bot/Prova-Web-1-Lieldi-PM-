<?php
require_once 'db.php';
session_start();
require_once 'auth.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $crmv = $_POST['crmv'];
    $especialidade = $_POST['especialidade'];

    $stmt = $pdo->prepare("INSERT INTO veterinarios (nome, crmv, especialidade) VALUES (?, ?, ?)");

    if ($stmt->execute([$nome, $crmv, $especialidade])) {
        header('Location: index-veterinario.php');
        exit;
    } else {
        echo "Erro ao cadastrar veterinário.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adicionar Veterinário</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <h1>Sistema PetVet</h1>
        <nav>
            <ul>
                <li><a href="/index.php">Home</a></li>
                <li><a href="/php/index-veterinario.php">Listar Veterinários</a></li>
                <li><a href="/php/logout.php">Logout (<?= $_SESSION['username'] ?>)</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h2>Adicionar Veterinário</h2>

        <form method="POST">
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" required>

            <label for="crmv">CRMV:</label>
            <input type="text" id="crmv" name="crmv" required>

            <label for="especialidade">Especialidade:</label>
            <input type="text" id="especialidade" name="especialidade" required>

            <button type="submit">Salvar</button>
        </form>
    </main>
</body>
</html>
