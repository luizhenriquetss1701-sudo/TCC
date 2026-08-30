<?php
session_start();

if (!isset($_SESSION['id_condominio']) || !isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit;
}

require_once 'conexao.php';

$id_usuario = $_SESSION['id_usuario'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');

    // Validações básicas
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header('Location: PerfilAdmin.php?erro=email_invalido');
        exit;
    }

    if (strlen($telefone) < 10 || strlen($telefone) > 13) {
        header('Location: PerfilAdmin.php?erro=telefone_invalido');
        exit;
    }

    // Verifica se o e-mail já está em uso por OUTRO usuário
    $sqlCheck = "SELECT id_usuario FROM usuarios WHERE email = ? AND id_usuario != ?";
    $stmtCheck = $conexao->prepare($sqlCheck);
    $stmtCheck->bind_param("si", $email, $id_usuario);
    $stmtCheck->execute();
    $existe = $stmtCheck->get_result()->fetch_assoc();
    $stmtCheck->close();

    if ($existe) {
        header('Location: PerfilAdmin.php?erro=email_em_uso');
        exit;
    }

    $sql = "UPDATE usuarios SET email = ?, telefone = ? WHERE id_usuario = ?";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("ssi", $email, $telefone, $id_usuario);

    if ($stmt->execute()) {
        header('Location: PerfilAdmin.php?sucesso=1');
    } else {
        header('Location: PerfilAdmin.php?erro=falha_ao_salvar');
    }
    $stmt->close();
    exit;
}

header('Location: PerfilAdmin.php');
exit;