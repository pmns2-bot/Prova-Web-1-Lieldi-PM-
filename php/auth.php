<?php
if (!isset($_SESSION['user_id'])) {
    header('Location: /php/user-login.php');
    exit;
}
?>
