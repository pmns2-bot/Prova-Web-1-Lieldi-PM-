<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema PetVet</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Sistema PetVet</h1>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li>Tutores:
                        <a href="/php/create-tutor.php">Adicionar</a> |
                        <a href="/php/index-tutor.php">Listar</a>
                    </li>
                    <li>Pets:
                        <a href="/php/create-pet.php">Adicionar</a> |
                        <a href="/php/index-pet.php">Listar</a>
                    </li>
                    <li>Veterinários:
                        <a href="/php/create-veterinario.php">Adicionar</a> |
                        <a href="/php/index-veterinario.php">Listar</a>
                    </li>
                    <li>Procedimentos:
                        <a href="/php/create-procedimento.php">Adicionar</a> |
                        <a href="/php/index-procedimento.php">Listar</a>
                    </li>
                    <li>Consultas:
                        <a href="/php/create-consulta.php">Adicionar</a> |
                        <a href="/php/index-consulta.php">Listar</a>
                    </li>
                    <li><a href="/php/logout.php">Logout (<?= $_SESSION['username'] ?>)</a></li>
                <?php else: ?>
                    <li><a href="/php/user-login.php">Login</a></li>
                    <li><a href="/php/user-register.php">Registrar</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <main>
        <h2>Bem-vindo ao Sistema PetVet</h2>
        <p>Este sistema permite gerenciar tutores, pets, veterinários, procedimentos e consultas de uma clínica veterinária.</p>
        <br>
        <p>Esta versão será usada como base para a avaliação prática da disciplina Desenvolvimento para Web I.</p>
        <p>Algumas funcionalidades serão entregues parcialmente implementadas para simular tarefas reais de manutenção e evolução de software.</p>

        <?php if (!isset($_SESSION['user_id'])): ?>
            <br>
            <p>Faça login para acessar as funcionalidades internas do sistema.</p>
        <?php endif; ?>
    </main>

    <footer>
        <p>&copy; 2026 - Sistema PetVet</p>
    </footer>
</body>
</html>
