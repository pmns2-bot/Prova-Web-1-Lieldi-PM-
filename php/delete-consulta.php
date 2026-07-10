<?php
require_once 'db.php';
session_start();
require_once 'auth.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("DELETE FROM consultas WHERE id = ?");

if ($stmt->execute([$id])) {
    header('Location: index-consulta.php');
    exit;
} else {
    echo "Erro ao excluir consulta.";
}
?>
