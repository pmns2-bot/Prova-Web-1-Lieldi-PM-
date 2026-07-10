<?php
require_once 'db.php';
session_start();
require_once 'auth.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM procedimentos WHERE id = ?");
$stmt->execute([$id]);
$procedimento = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $valor = $_POST['valor'];

    $stmt = $pdo->prepare("UPDATE procedimentos SET nome = ?, valor = ? WHERE id = ?");

    if ($stmt->execute([$nome, $valor, $id])) {
        header('Location: index-procedimento.php');
        exit;
    } else {
        echo "Erro ao atualizar procedimento.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Procedimento</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <h1>Sistema PetVet</h1>
        <nav>
            <ul>
                <li><a href="/index.php">Home</a></li>
                <li><a href="/php/index-procedimento.php">Listar Procedimentos</a></li>
                <li><a href="/php/logout.php">Logout (<?= $_SESSION['username'] ?>)</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h2>Editar Procedimento</h2>

        <form method="POST">
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($procedimento['nome']) ?>" required>

            <label for="valor">Valor:</label>
            <input type="number" id="valor" name="valor" step="0.01" value="<?= $procedimento['valor'] ?>" required>

            <button type="submit">Atualizar</button>
        </form>
    </main>
</body>
</html>
