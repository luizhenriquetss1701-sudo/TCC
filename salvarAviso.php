<?php
session_start();
 
if (!isset($_SESSION['id_condominio'])) {
    header('Location: login.php');
    exit;
}
 
require_once 'conexao.php';
 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_condominio = $_SESSION['id_condominio'];
 
    $tipo       = $_POST['tipo'] ?? 'aviso';
    $titulo     = trim($_POST['titulo'] ?? '');
    $descricao  = trim($_POST['descricao'] ?? '');
    $notificado = trim($_POST['notificado'] ?? 'Todos');
    $data_limite = $_POST['data_limite'] ?? null;
    $valor      = ($tipo === 'multa' && $_POST['valor'] !== '') ? (float) $_POST['valor'] : null;
 
    if ($titulo !== '' && $descricao !== '' && $data_limite) {
        $sql = "INSERT INTO alertas (tipo, valor, titulo, descricao, notificado, data_limite, status, id_condominio)
                VALUES (?, ?, ?, ?, ?, ?, 'ativo', ?)";
        $stmt = $conexao->prepare($sql);
        $stmt->bind_param('sdssssi', $tipo, $valor, $titulo, $descricao, $notificado, $data_limite, $id_condominio);
        $stmt->execute();
        $stmt->close();
    }
}
 
header('Location: AlertasAdmin.php');
exit;
 