<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['id_condominio'])) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Sessão expirada. Faça login novamente.']);
    exit;
}

$id_condominio = $_SESSION['id_condominio'];
$id = $_POST['id'] ?? null;
$status = $_POST['status'] ?? null;

$statusValidos = ['pendente', 'em andamento', 'resolvida', 'rejeitada'];

if (!$id || !in_array($status, $statusValidos, true)) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Dados inválidos.']);
    exit;
}

try {
    $pdo = new PDO('mysql:host=localhost;dbname=codigo;charset=utf8', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->prepare("
        UPDATE denuncias
        SET status = :status
        WHERE id_denuncias = :id AND id_condominio = :id_condominio
    ");
    $stmt->execute([
        'status' => $status,
        'id' => $id,
        'id_condominio' => $id_condominio
    ]);

    echo json_encode(['sucesso' => $stmt->rowCount() > 0 || true]);
} catch (PDOException $e) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Erro no banco: ' . $e->getMessage()]);
}
?>