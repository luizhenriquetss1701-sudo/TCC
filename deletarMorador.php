<?php
session_start();

if (!isset($_SESSION['id_condominio'])) {
    header('Location: login.php');
    exit;
}

require_once 'conexao.php';
require_once 'csrf.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        header('Location: MoradoresAdmin.php?erro=sessao_invalida');
        exit;
    }

    $id_usuario    = (int)($_POST['id_usuario'] ?? 0);
    $id_condominio = $_SESSION['id_condominio'];

    if ($id_usuario <= 0) {
        header('Location: MoradoresAdmin.php?erro=morador_invalido');
        exit;
    }

    $sql = "DELETE FROM usuarios WHERE id_usuario = ? AND id_condominio = ? AND tipo_usuario = 'Morador'";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("ii", $id_usuario, $id_condominio);

    try {
        $stmt->execute();
        $afetadas = $stmt->affected_rows;
        header('Location: MoradoresAdmin.php?' . ($afetadas > 0 ? 'sucesso=deletado' : 'erro=morador_nao_encontrado'));
    } catch (mysqli_sql_exception $e) {
        error_log('Erro ao deletar morador: ' . $e->getMessage());
        header('Location: MoradoresAdmin.php?erro=erro_interno');
    }

    $stmt->close();
    exit;
}

header('Location: MoradoresAdmin.php');
exit;
?>