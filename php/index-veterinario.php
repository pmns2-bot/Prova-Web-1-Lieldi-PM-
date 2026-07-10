<?php
require_once 'db.php';
session_start();
require_once 'auth.php';

$stmt = $pdo->query("SELECT * FROM veterinarios ORDER BY nome");
$veterinarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listar Veterinários</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <h1>Sistema PetVet</h1>
        <nav>
            <ul>
                <li><a href="/index.php">Home</a></li>
                <li><a href="/php/create-veterinario.php">Adicionar Veterinário</a></li>
                <li><a href="/php/logout.php">Logout (<?= $_SESSION['username'] ?>)</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h2>Veterinários Cadastrados</h2>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>CRMV</th>
                    <th>Especialidade</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($veterinarios as $veterinario): ?>
                    <tr>
                        <td><?= $veterinario['id'] ?></td>
                        <td><?= htmlspecialchars($veterinario['nome']) ?></td>
                        <td><?= htmlspecialchars($veterinario['crmv']) ?></td>
                        <td><?= htmlspecialchars($veterinario['especialidade']) ?></td>
                        <td>
                            <a href="edit-veterinario.php?id=<?= $veterinario['id'] ?>">Editar</a> |
                            <a href="delete-veterinario.php?id=<?= $veterinario['id'] ?>" onclick="return confirm('Deseja excluir este veterinário?')">Excluir</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>
</body>
</html>
