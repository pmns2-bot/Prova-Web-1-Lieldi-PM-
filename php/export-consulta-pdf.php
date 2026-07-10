<?php
require_once 'db.php';
session_start();
require_once 'auth.php';
require '../vendor/autoload.php';

use Dompdf\Dompdf;

// -----------------------------------------------------------------------------
// Relatório de Consulta Veterinária
// -----------------------------------------------------------------------------
// Este arquivo foi deixado propositalmente como esqueleto para a avaliação.
// A missão dos alunos é completar a busca dos dados, montar o HTML do relatório
// e gerar o PDF com as informações completas da consulta.
//
// Referência: relatório de turma em PDF do projeto crud-basico-06.
// -----------------------------------------------------------------------------

// 1. Obter o ID da consulta pela URL
$id = $_GET['id'] ?? null;

if (!$id) {
    echo "Consulta não informada.";
    exit;
}

// 2. TODO: Buscar os dados principais da consulta
// A consulta deve trazer, pelo menos:
// - dados da consulta: data_hora, descricao e status
// - dados do pet: nome, especie e raca
// - dados do tutor: nome, telefone e email
// - dados do veterinário: nome, crmv e especialidade
//
// Dica: será necessário usar JOIN entre consultas, pets, tutores e veterinarios.

/*
Exemplo de estrutura esperada:

$stmt = $pdo->prepare("SELECT ... FROM consultas ... WHERE consultas.id = ?");
$stmt->execute([$id]);
$consulta = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$consulta) {
    echo "Consulta não encontrada.";
    exit;
}
*/

// 3. TODO: Buscar os procedimentos vinculados à consulta
// A busca deve trazer:
// - nome do procedimento
// - valor unitário
// - quantidade
// - subtotal, calculado com valor * quantidade

/*
Exemplo de estrutura esperada:

$stmt = $pdo->prepare("SELECT ... FROM consulta_procedimentos ... WHERE consulta_id = ?");
$stmt->execute([$id]);
$procedimentos = $stmt->fetchAll(PDO::FETCH_ASSOC);
*/

// 4. TODO: Calcular o valor total da consulta
// O total deve ser a soma dos subtotais dos procedimentos.

$total = 0;

// 5. Criar o conteúdo HTML do PDF
// Os alunos devem substituir este HTML provisório pelo relatório completo.
$html = '
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Consulta Veterinária</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        h1 { font-size: 18px; }
        h2 { font-size: 15px; margin-top: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .total { margin-top: 20px; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Relatório de Consulta Veterinária</h1>

    <p>Este arquivo é apenas um esqueleto.</p>
    <p>Complete a busca dos dados da consulta, do pet, do tutor, do veterinário e dos procedimentos.</p>

    <h2>Dados que devem aparecer no relatório</h2>
    <ul>
        <li>Data e hora da consulta</li>
        <li>Status da consulta</li>
        <li>Descrição ou observações</li>
        <li>Nome, espécie e raça do pet</li>
        <li>Nome, telefone e e-mail do tutor</li>
        <li>Nome, CRMV e especialidade do veterinário</li>
        <li>Tabela de procedimentos com quantidade, valor unitário e subtotal</li>
        <li>Valor total da consulta</li>
    </ul>
</body>
</html>';

// 6. Inicializar o Dompdf
$dompdf = new Dompdf();

// 7. Carregar o HTML
$dompdf->loadHtml($html);

// 8. Definir papel e orientação
$dompdf->setPaper('A4', 'portrait');

// 9. Renderizar o PDF
$dompdf->render();

// 10. Enviar o PDF para o navegador
$dompdf->stream('consulta_' . $id . '.pdf', array("Attachment" => false));
?>
