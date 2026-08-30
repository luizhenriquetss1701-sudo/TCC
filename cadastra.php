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

    $tipo_usuario  = $_POST['tipo_usuario'] ?? '';
    $nome          = trim($_POST['nome'] ?? '');
    $cpf           = trim($_POST['cpf'] ?? '');
    $email         = trim($_POST['email'] ?? '');
    $telefone      = trim($_POST['telefone'] ?? '');
    $apartamento   = trim($_POST['apartamento'] ?? '');
    $senha         = trim($_POST['senha'] ?? '');
    $id_condominio = $_SESSION['id_condominio'];

    if (!in_array($tipo_usuario, ['Morador', 'Administrador'], true)) {
        header('Location: MoradoresAdmin.php?erro=tipo_invalido');
        exit;
    }

    if (
        $nome === '' ||
        $apartamento === '' ||
        !ctype_digit($cpf) || strlen($cpf) !== 11 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($senha) < 6
    ) {
        header('Location: MoradoresAdmin.php?erro=dados_invalidos');
        exit;
    }

    // password_hash: nunca usar md5/sha1 para senha (sem salt, rápido de quebrar por força bruta)
    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (nome, senha, cpf, email, telefone, apartamento, tipo_usuario, id_condominio)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("sssssssi", $nome, $senhaHash, $cpf, $email, $telefone, $apartamento, $tipo_usuario, $id_condominio);

    // conexao.php tem mysqli_report(MYSQLI_REPORT_EXCEPTION) ativo, então
    // erros de execute() vêm como exception, não como retorno false.
    try {
        $stmt->execute();
        header('Location: MoradoresAdmin.php?sucesso=1');
    } catch (mysqli_sql_exception $e) {
        if ($conexao->errno === 1062) {
            header('Location: MoradoresAdmin.php?erro=cpf_email_ou_apartamento_duplicado');
        } else {
            error_log('Erro ao cadastrar usuário: ' . $e->getMessage());
            // TEMPORÁRIO PARA DEBUG — remover depois de identificar a causa
            header('Location: MoradoresAdmin.php?erro=erro_interno&debug=' . urlencode($e->getMessage()));
        }
    }

    $stmt->close();
    exit;
}

header('Location: MoradoresAdmin.php');
exit;
?>