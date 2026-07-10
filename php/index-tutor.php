<?php
require_once 'db.php';
session_start();
require_once 'auth.php';

$stmt = $pdo->query("SELECT * FROM tutores ORDER BY nome");
$tutores = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listar Tutores</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <h1>Sistema PetVet</h1>
        <nav>
            <ul>
                <li><a href="/index.php">Home</a></li>
                <li><a href="/php/create-tutor.php">Adicionar Tutor</a></li>
                <li><a href="/php/index-pet.php">Listar Pets</a></li>
                <li><a href="/php/logout.php">Logout (<?= $_SESSION['username'] ?>)</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h2>Tutores Cadastrados</h2>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Telefone</th>
                    <th>E-mail</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tutores as $tutor): ?>
                    <tr>
                        <td><?= $tutor['id'] ?></td>
                        <td><?= htmlspecialchars($tutor['nome']) ?></td>
                        <td><?= htmlspecialchars($tutor['telefone']) ?></td>
                        <td><?= htmlspecialchars($tutor['email']) ?></td>
                        <td>
                            <a href="edit-tutor.php?id=<?= $tutor['id'] ?>">Editar</a> |
                            <a href="delete-tutor.php?id=<?= $tutor['id'] ?>" onclick="return confirm('Deseja excluir este tutor?')">Excluir</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>
</body>
</html>
