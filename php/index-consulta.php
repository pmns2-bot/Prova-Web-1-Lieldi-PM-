<?php
require_once 'db.php';
session_start();
require_once 'auth.php';

$stmt = $pdo->query("SELECT consultas.*, pets.nome AS pet_nome, veterinarios.nome AS veterinario_nome, tutores.nome AS tutor_nome
                     FROM consultas
                     INNER JOIN pets ON consultas.pet_id = pets.id
                     INNER JOIN tutores ON pets.tutor_id = tutores.id
                     INNER JOIN veterinarios ON consultas.veterinario_id = veterinarios.id
                     ORDER BY consultas.data_hora DESC");
$consultas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listar Consultas</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <h1>Sistema PetVet</h1>
        <nav>
            <ul>
                <li><a href="/index.php">Home</a></li>
                <li><a href="/php/create-consulta.php">Adicionar Consulta</a></li>
                <li><a href="/php/index-pet.php">Listar Pets</a></li>
                <li><a href="/php/logout.php">Logout (<?= $_SESSION['username'] ?>)</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h2>Consultas Cadastradas</h2>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Data e Hora</th>
                    <th>Pet</th>
                    <th>Tutor</th>
                    <th>Veterinário</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($consultas as $consulta): ?>
                    <tr>
                        <td><?= $consulta['id'] ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($consulta['data_hora'])) ?></td>
                        <td><?= htmlspecialchars($consulta['pet_nome']) ?></td>
                        <td><?= htmlspecialchars($consulta['tutor_nome']) ?></td>
                        <td><?= htmlspecialchars($consulta['veterinario_nome']) ?></td>
                        <td><?= htmlspecialchars($consulta['status']) ?></td>
                        <td>
                            <a href="show-consulta.php?id=<?= $consulta['id'] ?>">Detalhes</a> |
                            <a href="edit-consulta.php?id=<?= $consulta['id'] ?>">Editar</a> |
                            <a href="delete-consulta.php?id=<?= $consulta['id'] ?>" onclick="return confirm('Deseja excluir esta consulta?')">Excluir</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>
</body>
</html>
