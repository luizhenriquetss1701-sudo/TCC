<?php
session_start();
 
if (!isset($_SESSION['id_condominio'])) {
    header('Location: login.php');
    exit;
}
 
require_once __DIR__ . '/conn.php';
 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_usuario = $_SESSION['id_usuario'];
    $destinatario = trim($_POST['destinatario'] ?? '');
    $unidade = trim($_POST['unidade'] ?? '');
    $transportadora = trim($_POST['transportadora'] ?? '');
    $data_chegada = $_POST['data_chegada'] ?? '';
    $descricao = trim($_POST['descricao'] ?? '');
 
    if ($destinatario !== '' && $unidade !== '' && $transportadora !== '' && $data_chegada !== '' && $descricao !== '') {
        $sql = "INSERT INTO encomenda (destinatario, unidade, data_chegada, transportadora, descricao, status, id_usuario)
                VALUES (?, ?, ?, ?, ?, 'aguardando retirada', ?)";
 
        $stmt = $conexao->prepare($sql);
        $stmt->bind_param("sssssi", $destinatario, $unidade, $data_chegada, $transportadora, $descricao, $id_usuario);
        $stmt->execute();
        $stmt->close();
    }
}
 
header('Location: EncomendasAdmin.php');
exit;
?>