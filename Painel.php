<?php
session_start();

if (!isset($_SESSION['id_condominio'])) {
    header('Location: login.php');
    exit;
}

$id_condominio = $_SESSION['id_condominio'];
$id_usuario_logado = $_SESSION['id_usuario'] ?? 1; 

$conn = new mysqli('localhost', 'root', 'Lu1701#hen', 'codigo');

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

$sql = "
    SELECT 
        COUNT(*) AS total,
        SUM(CASE WHEN d.status = 'pendente' THEN 1 ELSE 0 END) AS pendentes,
        SUM(CASE WHEN d.status = 'em andamento' THEN 1 ELSE 0 END) AS em_andamento,
        SUM(CASE WHEN d.status = 'resolvida' THEN 1 ELSE 0 END) AS resolvidas
    FROM denuncias d
    INNER JOIN usuarios u ON d.id_usuario = u.id_usuario
    WHERE u.id_condominio = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $id_condominio);
$stmt->execute();
$dados = $stmt->get_result()->fetch_assoc();

// Valores dinâmicos para a View (garante zero caso não haja registros)
$total_denuncias = $dados['total'] ?? 0;
$total_pendentes = $dados['pendentes'] ?? 0;
$total_andamento = $dados['em_andamento'] ?? 0;
$total_resolvidas = $dados['resolvidas'] ?? 0;

$stmt->close();
$conn->close();

// 3. Inclui o arquivo HTML (View) que vai exibir os dados
require_once 'PainelAdmin.php';