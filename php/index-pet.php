<?php
require_once 'db.php';
session_start();
require_once 'auth.php';

$stmt = $pdo->query("SELECT pets.*, tutores.nome AS tutor_nome FROM pets INNER JOIN tutores ON pets.tutor_id = tutores.id ORDER BY pets.nome");
$pets = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listar Pets</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <h1>Sistema PetVet</h1>
        <nav>
            <ul>
                <li><a href="/index.php">Home</a></li>
                <li><a href="/php/create-pet.php">Adicionar Pet</a></li>
                <li><a href="/php/index-tutor.php">Listar Tutores</a></li>
                <li><a href="/php/logout.php">Logout (<?= $_SESSION['username'] ?>)</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h2>Pets Cadastrados</h2>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Espécie</th>
                    <th>Raça</th>
                    <th>Data de Nascimento</th>
                    <th>Tutor</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pets as $pet): ?>
                    <tr>
                        <td><?= $pet['id'] ?></td>
                        <td><?= htmlspecialchars($pet['nome']) ?></td>
                        <td><?= htmlspecialchars($pet['especie']) ?></td>
                        <td><?= htmlspecialchars($pet['raca']) ?></td>
                        <td><?= $pet['data_nascimento'] ?></td>
                        <td><?= htmlspecialchars($pet['tutor_nome']) ?></td>
                        <td>
                            <a href="edit-pet.php?id=<?= $pet['id'] ?>">Editar</a> |
                            <a href="delete-pet.php?id=<?= $pet['id'] ?>" onclick="return confirm('Deseja excluir este pet?')">Excluir</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>
</body>
</html>
