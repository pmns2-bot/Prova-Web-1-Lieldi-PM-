<?php
require_once 'db.php';
session_start();
require_once 'auth.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("DELETE FROM pets WHERE id = ?");
if ($stmt->execute([$id])) {
    header('Location: index-pet.php');
} else {
    echo "Erro ao excluir pet.";
}
?>
