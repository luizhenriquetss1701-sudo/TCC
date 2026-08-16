<?php
session_start();

$host = "localhost";
$usuario_db = "root";
$senha_db = "Lu1701#hen";
$banco = "codigo"; 

$conexao = new mysqli($host, $usuario_db, $senha_db, $banco);
if ($conexao->connect_error) {
    die("Erro na conexão: " . $conexao->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = $_POST['titulo'] ?? '';
    $categoria = $_POST['categoria'] ?? '';
    $id_usuario = $_POST['id_usuario'] ?? null;
    $local = $_POST['local'] ?? '';
    $prioridade = $_POST['prioridade'] ?? 'Média';
    $descricao_usuario = $_POST['descricao'] ?? '';
    $data_denuncias = date('Y-m-d'); 

    // Busca informações do usuário no condomínio
    $sql_user = "SELECT u.apartamento, u.id_condominio, c.bloco 
                 FROM usuarios u 
                 INNER JOIN condominio c ON u.id_condominio = c.id_condominio 
                 WHERE u.id_usuario = ? 
                 LIMIT 1";
                 
    $stmt_user = $conexao->prepare($sql_user);
    $stmt_user->bind_param("i", $id_usuario);
    $stmt_user->execute();
    $resultado = $stmt_user->get_result();
    
    $apartamento = "Não identificado";
    $bloco = "N/A";
    $id_condominio = $_SESSION['id_condominio'] ?? 1;

    if ($dados = $resultado->fetch_assoc()) {
        $apartamento = $dados['apartamento'];
        $bloco = $dados['bloco'];
        $id_condominio = $dados['id_condominio']; 
    }
    $stmt_user->close();

    // Query de inserção ajustada (sem o $$)
    $sql_insert = "INSERT INTO denuncias (titulo, descricao, local, categoria, prioridade, data_denuncias, id_usuario, id_condominio) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt_insert = $conexao->prepare($sql_insert);
    
    if (!$stmt_insert) {
        die("Erro ao preparar consulta: " . $conexao->error);
    }

    // Associa os parâmetros corretos
    $stmt_insert->bind_param("ssssssii", $titulo, $descricao_usuario, $local, $categoria, $prioridade, $data_denuncias, $id_usuario, $id_condominio);

    if ($stmt_insert->execute()) {
        echo "<script language='javascript' type='text/javascript'>
            alert('Denúncia registrada com sucesso!'); 
            window.location.href='DenunciasAdmin.php';
        </script>";
    } else {
        echo "Erro ao registrar: " . $stmt_insert->error;
    }

    $stmt_insert->close();
    $conexao->close();
}
?>