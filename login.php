<?php
session_start();

// 1. Processa a autenticação SOMENTE quando o formulário for enviado via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Conexão com o banco de dados
    $connect = mysqli_connect("localhost", "root", "Lu1701#hen", "codigo");

    if (!$connect) {
        die("Falha na conexão com o banco de dados: " . mysqli_connect_error());
    }

    // Pega e higieniza os campos sem gerar avisos (Warnings)
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $senhaInput = isset($_POST['senha']) ? $_POST['senha'] : '';

    if (!empty($email) && !empty($senhaInput)) {

        // Consulta preparada para segurança contra SQL Injection
        $stmt = $connect->prepare("SELECT id_usuario, nome, email, senha, id_condominio, tipo_usuario FROM usuarios WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado && $resultado->num_rows > 0) {
            $usuario = $resultado->fetch_assoc();

            // Valida MD5 ou password_hash do PHP
            $senhaValida = (md5($senhaInput) === $usuario['senha']) || password_verify($senhaInput, $usuario['senha']);

            if ($senhaValida) {
                // Salva dados cruciais do usuário na Sessão
                $_SESSION['id_usuario']    = $usuario['id_usuario'];
                $_SESSION['nome_usuario']  = $usuario['nome'];
                $_SESSION['id_condominio'] = $usuario['id_condominio'];
                $_SESSION['tipo_usuario']  = $usuario['tipo_usuario'];

                // Redireciona para o controlador principal do painel (painel.php)
                if ($usuario['tipo_usuario'] === 'Administrador') {
                    header("Location: painel.php");
                    exit();
                } else {
                    header("Location: PainelMord.php");
                    exit();
                }
            }
        }

        // Se e-mail/senha não baterem
        echo "<script>
            alert('Login e/ou Senha incorretos');
            window.location.href = 'login.php';
        </script>";
        exit();

    } else {
        echo "<script>
            alert('Por favor, preencha todos os campos!');
            window.location.href = 'login.php';
        </script>";
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
    <link rel="stylesheet" href="LogCad.css">
    <title>Login de Usuário</title>
</head>

<body>
    <main class="container">
        <form method="POST" action="login.php">
            <h1>Login</h1>
            <div class="input-box">
                <input placeholder="Email" name="email" id="email" type="text" required>
                <i class="bx bxs-user"></i>

            </div>
            <div class="input-box">
                <input placeholder="Senha" name="senha" id="senha" type="password" required>
                <i class="bx bxs-lock-alt"></i>
            </div>

            <button type="submit" class="btn" id="entrar" name="entrar">Entrar</button>

            <div class="register-link">
                <p>Não tem uma conta? <a>Fale com o síndico</a></p>
            </div>
        </form>


    </main>

</body>

</html>