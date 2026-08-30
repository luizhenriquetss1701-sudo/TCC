<?php
session_start();

if (!isset($_SESSION['id_condominio'])) {
    header('Location: login.php');
    exit;
}

require_once 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_alertas'])) {
    $id_alertas    = (int) $_POST['id_alertas'];
    $id_condominio = $_SESSION['id_condominio'];

    $sql = "UPDATE alertas SET status = 'resolvido' WHERE id_alertas = ? AND id_condominio = ?";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param('ii', $id_alertas, $id_condominio);
    $stmt->execute();
    $stmt->close();
}

header('Location: AlertasAdmin.php');
exit;