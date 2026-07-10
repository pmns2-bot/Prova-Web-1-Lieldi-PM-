<?php
require_once 'db.php';
session_start();
require_once 'auth.php';

$stmt = $pdo->query("SELECT * FROM procedimentos ORDER BY nome");
$procedimentos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listar Procedimentos</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <h1>Sistema PetVet</h1>
        <nav>
            <ul>
                <li><a href="/index.php">Home</a></li>
                <li><a href="/php/create-procedimento.php">Adicionar Procedimento</a></li>
                <li><a href="/php/logout.php">Logout (<?= $_SESSION['username'] ?>)</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h2>Procedimentos Cadastrados</h2>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Valor</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($procedimentos as $procedimento): ?>
                    <tr>
                        <td><?= $procedimento['id'] ?></td>
                        <td><?= htmlspecialchars($procedimento['nome']) ?></td>
                        <td>R$ <?= number_format($procedimento['valor'], 2, ',', '.') ?></td>
                        <td>
                            <a href="edit-procedimento.php?id=<?= $procedimento['id'] ?>">Editar</a> |
                            <a href="delete-procedimento.php?id=<?= $procedimento['id'] ?>" onclick="return confirm('Deseja excluir este procedimento?')">Excluir</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>
</body>
</html>
