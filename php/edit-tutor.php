<?php
require_once 'db.php';
session_start();
require_once 'auth.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM tutores WHERE id = ?");
$stmt->execute([$id]);
$tutor = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $telefone = $_POST['telefone'];
    $email = $_POST['email'];

    $stmt = $pdo->prepare("UPDATE tutores SET nome = ?, telefone = ?, email = ? WHERE id = ?");

    if ($stmt->execute([$nome, $telefone, $email, $id])) {
        header('Location: index-tutor.php');
        exit;
    } else {
        echo "Erro ao atualizar tutor.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Tutor</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <h1>Sistema PetVet</h1>
        <nav>
            <ul>
                <li><a href="/index.php">Home</a></li>
                <li><a href="/php/index-tutor.php">Listar Tutores</a></li>
                <li><a href="/php/logout.php">Logout (<?= $_SESSION['username'] ?>)</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h2>Editar Tutor</h2>

        <form method="POST">
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($tutor['nome']) ?>" required>

            <label for="telefone">Telefone:</label>
            <input type="text" id="telefone" name="telefone" value="<?= htmlspecialchars($tutor['telefone']) ?>" required>

            <label for="email">E-mail:</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($tutor['email']) ?>" required>

            <button type="submit">Atualizar</button>
        </form>
    </main>
</body>
</html>
