<?php
require_once 'db.php';
session_start();
require_once 'auth.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("DELETE FROM procedimentos WHERE id = ?");
$stmt->execute([$id]);

header('Location: index-procedimento.php');
exit;
?>
