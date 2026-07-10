<?php
require_once 'db.php';
session_start();
require_once 'auth.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT consultas.*, pets.nome AS pet_nome, pets.especie, pets.raca, tutores.nome AS tutor_nome, tutores.telefone, tutores.email, veterinarios.nome AS veterinario_nome, veterinarios.crmv, veterinarios.especialidade
                       FROM consultas
                       INNER JOIN pets ON consultas.pet_id = pets.id
                       INNER JOIN tutores ON pets.tutor_id = tutores.id
                       INNER JOIN veterinarios ON consultas.veterinario_id = veterinarios.id
                       WHERE consultas.id = ?");
$stmt->execute([$id]);
$consulta = $stmt->fetch(PDO::FETCH_ASSOC);

$stmt = $pdo->prepare("SELECT procedimentos.*, consulta_procedimentos.quantidade
                       FROM procedimentos
                       INNER JOIN consulta_procedimentos ON procedimentos.id = consulta_procedimentos.procedimento_id
                       WHERE consulta_procedimentos.consulta_id = ?
                       ORDER BY procedimentos.nome");
$stmt->execute([$id]);
$procedimentos = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = 0;
foreach ($procedimentos as $procedimento) {
    $total += $procedimento['valor'] * $procedimento['quantidade'];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalhes da Consulta</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <h1>Sistema PetVet</h1>
        <nav>
            <ul>
                <li><a href="/index.php">Home</a></li>
                <li><a href="/php/index-consulta.php">Listar Consultas</a></li>
                <li><a href="/php/edit-consulta.php?id=<?= $consulta['id'] ?>">Editar Consulta</a></li>
                <li><a href="/php/logout.php">Logout (<?= $_SESSION['username'] ?>)</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h2>Detalhes da Consulta</h2>

        <p><strong>ID:</strong> <?= $consulta['id'] ?></p>
        <p><strong>Data e Hora:</strong> <?= date('d/m/Y H:i', strtotime($consulta['data_hora'])) ?></p>
        <p><strong>Status:</strong> <?= htmlspecialchars($consulta['status']) ?></p>
        <p><strong>Descrição:</strong> <?= htmlspecialchars($consulta['descricao']) ?></p>

        <h3>Pet</h3>
        <p><strong>Nome:</strong> <?= htmlspecialchars($consulta['pet_nome']) ?></p>
        <p><strong>Espécie:</strong> <?= htmlspecialchars($consulta['especie']) ?></p>
        <p><strong>Raça:</strong> <?= htmlspecialchars($consulta['raca']) ?></p>

        <h3>Tutor</h3>
        <p><strong>Nome:</strong> <?= htmlspecialchars($consulta['tutor_nome']) ?></p>
        <p><strong>Telefone:</strong> <?= htmlspecialchars($consulta['telefone']) ?></p>
        <p><strong>E-mail:</strong> <?= htmlspecialchars($consulta['email']) ?></p>

        <h3>Veterinário</h3>
        <p><strong>Nome:</strong> <?= htmlspecialchars($consulta['veterinario_nome']) ?></p>
        <p><strong>CRMV:</strong> <?= htmlspecialchars($consulta['crmv']) ?></p>
        <p><strong>Especialidade:</strong> <?= htmlspecialchars($consulta['especialidade']) ?></p>

        <h3>Procedimentos</h3>
        <table>
            <thead>
                <tr>
                    <th>Procedimento</th>
                    <th>Valor Unitário</th>
                    <th>Quantidade</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($procedimentos as $procedimento): ?>
                    <tr>
                        <td><?= htmlspecialchars($procedimento['nome']) ?></td>
                        <td>R$ <?= number_format($procedimento['valor'], 2, ',', '.') ?></td>
                        <td><?= $procedimento['quantidade'] ?></td>
                        <td>R$ <?= number_format($procedimento['valor'] * $procedimento['quantidade'], 2, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <p><strong>Total:</strong> R$ <?= number_format($total, 2, ',', '.') ?></p>

        <br>
        <p><a href="export-consulta-pdf.php?id=<?= $consulta['id'] ?>">Gerar relatório em PDF</a></p>
    </main>
</body>
</html>
