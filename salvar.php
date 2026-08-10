<?php
$host = "localhost";
$usuario_db = "root";
$senha_db = "Lu1701#hen";
$banco = "codigo"; 

$conexao = new mysqli($host, $usuario_db, $senha_db, $banco);
if ($conexao->connect_error) {
    die("Erro na conexão: " . $conexao->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = $_POST['titulo'];
    $categoria = $_POST['categoria'];
    $id_usuario = $_POST['id_usuario'];
    $prioridade = $_POST['prioridade'];
    $descricao_usuario = $_POST['descricao'];
    $data_denuncias = date('Y-m-d'); 


    $sql_user = "SELECT u.apartamento, c.bloco 
                 FROM usuarios u 
                 INNER JOIN condominio c ON u.id_condominio = c.id_condominio 
                 WHERE u.id_usuario = ? 
                 LIMIT 1";
                 
    $stmt_user= $conexao->prepare($sql_user);
    $stmt_user->bind_param("i", $id_usuario);
    $stmt_user->execute();
    $resultado =$stmt_user->get_result();
    
    $apartamento ="Não identificado";
    $bloco = "N/A";

    if ($dados=$resultado->fetch_assoc()) {
        $apartamento= $dados['apartamento'];
        $bloco = $dados['bloco'];
    }
    $stmt_user->close();

    $descricao_final = "[PRIORIDADE: ". $prioridade ."]\n" .
                        "[LOCAL: Bloco " . $bloco. "- Apt". $apartamento . "]\n\n" .
                        "Relato: " . $descricao_usuario;

    
    $sql_insert = "INSERT INTO denuncias(titulo, descricao, categoria, data_denuncias, id_usuario) VALUES (?, ?, ?, ?, ?)";
    
    $stmt_insert = $conexao->prepare($sql_insert);
    $stmt_insert->bind_param("ssssi", $titulo, $descricao_final, $categoria, $data_denuncias, $id_usuario);

    if ($stmt_insert->execute()) {
        echo "<script language= 'javascript' type='text/javascript'>
    alert('Denúncia registrada com sucesso!'); window.location.href='PainelAdmin.html';</script>";
    } else {
        echo "Erro ao registrar: " . $stmt_insert->error;
    }

    $stmt_insert->close();
    $conexao->close();
}
?>
