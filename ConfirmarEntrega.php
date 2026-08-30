<?php
session_start();

if (!isset($_SESSION['id_condominio'])) {
    header('Location: login.php');
    exit;
}

require_once 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['id_encomenda'])) {

    $id_encomenda = (int) $_POST['id_encomenda'];
    $id_condominio = $_SESSION['id_condominio'];

    $sql = "UPDATE encomenda e 
            INNER JOIN usuarios u ON e.id_usuario = u.id_usuario 
            SET e.status = 'retirado' 
            WHERE e.id_encomenda = ? AND u.id_condominio = ?";

    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("ii", $id_encomenda, $id_condominio);
    $stmt->execute();
    $stmt->close();
}

header('Location: EncomendasAdmin.php');
exit;
?>