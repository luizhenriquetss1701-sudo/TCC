<?php
session_start();

if (!isset($_SESSION['id_condominio'])) {
    header('Location: login.php');
    exit;
}
$id_usuario = $_SESSION['id_usuario'] ?? null;
$id_condominio = $_SESSION['id_condominio'];

require_once 'conexao.php';
require_once 'csrf.php';

// Filtros
$busca = trim($_GET['busca'] ?? '');
$bloco = trim($_GET['bloco'] ?? '');

$sql = "SELECT u.id_usuario, u.nome, u.email, u.telefone, u.apartamento, c.bloco
        FROM usuarios u
        INNER JOIN condominio c ON u.id_condominio = c.id_condominio
        WHERE u.tipo_usuario = 'Morador' AND u.id_condominio = ?";
$params = [$id_condominio];
$tipos = "i";

if ($busca !== '') {
    $sql .= " AND (u.nome LIKE ? OR u.apartamento LIKE ? OR u.email LIKE ?)";
    $like = "%$busca%";
    $params[] = $like; $params[] = $like; $params[] = $like;
    $tipos .= "sss";
}

if ($bloco !== '') {
    $sql .= " AND c.bloco = ?";
    $params[] = $bloco;
    $tipos .= "s";
}

$sql .= " ORDER BY u.nome";

$stmt = $conexao->prepare($sql);
$stmt->bind_param($tipos, ...$params);
$stmt->execute();
$moradores = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Total cadastrado (sem filtro)
$totalStmt = $conexao->prepare("SELECT COUNT(*) AS total FROM usuarios WHERE tipo_usuario = 'Morador' AND id_condominio = ?");
$totalStmt->bind_param("i", $id_condominio);
$totalStmt->execute();
$total = $totalStmt->get_result()->fetch_assoc()['total'];
$totalStmt->close();

// Lista de blocos para o filtro
$blocosStmt = $conexao->query("SELECT DISTINCT bloco FROM condominio ORDER BY bloco");
$blocos = $blocosStmt->fetch_all(MYSQLI_ASSOC);

function iniciais($nome) {
    $partes = explode(' ', trim($nome));
    $iniciais = strtoupper(mb_substr($partes[0], 0, 1));
    if (count($partes) > 1) {
        $iniciais .= strtoupper(mb_substr(end($partes), 0, 1));
    }
    return $iniciais;
}

$coresAvatar = ['#3b82f6', '#16a34a', '#7c3aed', '#db2777', '#ea580c', '#0891b2'];
$token = csrf_token();
?>


<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moradores - Cond. Vista</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Roboto+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="denuncias.css">
    <link rel="stylesheet" href="moradores.css">
</head>

<body>

    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="logo-icon">
                <i class="fas fa-home text-white"></i>
            </div>
            <div class="logo-text">
                <h1>Cond. Vista</h1>
                <p>Denúncias Online</p>
            </div>
        </div>

        <nav class="sidebar-nav">
            <a href="PainelAdmin.php" class="nav-item">
                <i class="fas fa-th-large"></i> Painel
            </a>
            <a href="DenunciasAdmin.php" class="nav-item">
                <i class="fas fa-exclamation-triangle"></i> Denúncias
            </a>
            <a href="AlertasAdmin.php" class="nav-item">
                <i class="far fa-bell"></i> Alertas
            </a>
            <a href="EncomendasAdmin.php" class="nav-item">
                <i class="fas fa-box"></i> Encomendas
            </a>
            <a href="MoradoresAdmin.php" class="nav-item active">
                <i class="fas fa-users"></i> Moradores
            </a>
            <a href="PerfilAdmin.php" class="nav-item">
                <i class="fas fa-user"></i> Conta
            </a>
        </nav>

        <div class="sidebar-footer">
            v1.0.0 · Maio 2026
        </div>
    </aside>

    <div class="main-wrapper">

        <header class="topbar">
            <div class="topbar-title">
                <h2>Moradores</h2>
                <p id="data-extenso"></p>
            </div>

            <div class="topbar-actions">
                <button class="btn-new" id="btnAbrir">
                    <i class="fas fa-plus"></i> Nova Denúncia
                </button>

                <dialog id="modalDenuncia">
                    <div class="modal-header">
                        <h2>Nova Denúncia</h2>
                        <button id="btnFechar" class="btn-fechar">&times;</button>
                    </div>

                    <form action="salvar.php" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($token) ?>">
                        <input type="hidden" name="id_usuario" value="<?= htmlspecialchars($id_usuario) ?>">

                        <div class="form-group">
                            <label for="titulo">TÍTULO</label>
                            <input type="text" id="titulo" name="titulo" placeholder="Descreva o problema brevemente" required maxlength="300">
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="categoria">CATEGORIA</label>
                                <select id="categoria" name="categoria" required>
                                    <option value="Iluminação">Iluminação</option>
                                    <option value="Manutenção">Manutenção</option>
                                    <option value="Limpeza">Limpeza</option>
                                    <option value="Segurança">Segurança</option>
                                    <option value="Convivência">Convivência</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="prioridade">PRIORIDADE</label>
                                <select id="prioridade" name="prioridade" required>
                                    <option value="Baixa">Baixa</option>
                                    <option value="Média" selected>Média</option>
                                    <option value="Alta">Alta</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                          <label for="local">LOCAL</label>
                           <input type="text" id="local" name="local" placeholder="Ex: Bloco A, Garagem vaga 12..." required maxlength="100">
                        </div>

                        <div class="form-group">
                            <label for="descricao">DESCRIÇÃO DETALHADA</label>
                            <textarea id="descricao" name="descricao" rows="4" placeholder="Descreva o problema com detalhes para facilitar o atendimento..." required></textarea>
                        </div>
                        <div class="modal-footer">
                            <button type="button" id="btnCancelar" class="btn-cancelar">Cancelar</button>
                            <button type="submit" class="btn-registrar">Registrar Denúncia</button>
                        </div>
                    </form>
                </dialog>
                <a href="DenunciasAdmin.php" class="notification">
                    <i class="far fa-bell"></i>
                </a>

                <a href="PerfilAdmin.php" class="avatar">
                    <i class="fas fa-user"></i>
                </a>
            </div>
        </header>

        <main class="moradores-content">
            <div class="moradores-heading">
                <div>
                    <h2>Moradores</h2>
                    <p><?= (int)$total ?> cadastrados</p>
                </div>
                <button class="btn-cadastrar" id="btnCadastrarMorador">
                    <i class="fas fa-user-plus"></i> Cadastrar Morador
                </button>
            </div>

            <form class="moradores-filtros" method="GET">
                <div class="filtro-busca">
                    <i class="fas fa-search"></i>
                    <input type="text" name="busca" placeholder="Buscar por nome, unidade ou e-mail..."
                           value="<?= htmlspecialchars($busca) ?>">
                </div>
                <select name="bloco" onchange="this.form.submit()">
                    <option value="">Todos os blocos</option>
                    <?php foreach ($blocos as $b): ?>
                        <option value="<?= htmlspecialchars($b['bloco']) ?>" <?= $bloco === $b['bloco'] ? 'selected' : '' ?>>
                            Bloco <?= htmlspecialchars($b['bloco']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn-filtrar"><i class="fas fa-filter"></i></button>
            </form>

            <div class="moradores-tabela">
                <div class="tabela-header">
                    <span>MORADOR</span>
                    <span>UNIDADE</span>
                    <span>CONTATO</span>
                    <span>AÇÕES</span>
                </div>

                <?php if (empty($moradores)): ?>
                    <div class="tabela-vazia">Nenhum morador encontrado.</div>
                <?php endif; ?>

                <?php foreach ($moradores as $i => $m): ?>
                    <div class="tabela-linha">
                        <div class="col-morador">
                            <div class="morador-avatar" style="background-color: <?= $coresAvatar[$i % count($coresAvatar)] ?>">
                                <?= htmlspecialchars(iniciais($m['nome'])) ?>
                            </div>
                            <div>
                                <p class="morador-nome"><?= htmlspecialchars($m['nome']) ?></p>
                                <p class="morador-codigo">MOR-<?= str_pad($m['id_usuario'], 3, '0', STR_PAD_LEFT) ?></p>
                            </div>
                        </div>
                        <div class="col-unidade">
                            <p>Apt <?= htmlspecialchars($m['apartamento']) ?></p>
                            <p class="unidade-bloco">Bloco <?= htmlspecialchars($m['bloco']) ?></p>
                        </div>
                        <div class="col-contato">
                            <p><i class="far fa-envelope"></i> <?= htmlspecialchars($m['email']) ?></p>
                            <p><i class="fas fa-phone"></i> <?= htmlspecialchars($m['telefone']) ?></p>
                        </div>
                        <div class="col-acoes">
                            <form action="deletarMorador.php" method="POST"
                                  onsubmit="return confirm('Tem certeza que deseja deletar a conta de <?= htmlspecialchars(addslashes($m['nome'])) ?>? Essa ação não pode ser desfeita.');">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($token) ?>">
                                <input type="hidden" name="id_usuario" value="<?= $m['id_usuario'] ?>">
                                <button type="submit" class="btn-deletar">Deletar Conta</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </main>

        <dialog id="modalCadastrarMorador">
            <div class="modal-header">
                <h2>Cadastrar Conta</h2>
                <button id="btnFecharCadastro" class="btn-fechar">&times;</button>
            </div>

            <form action="cadastra.php" method="POST">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($token) ?>">

                <div class="form-group">
                    <label for="cad-tipo">TIPO DE CONTA</label>
                    <select id="cad-tipo" name="tipo_usuario" required>
                        <option value="Morador" selected>Morador</option>
                        <option value="Administrador">Administrador</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="cad-nome">NOME COMPLETO</label>
                    <input type="text" id="cad-nome" name="nome" required maxlength="100">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="cad-cpf">CPF</label>
                        <input type="text" id="cad-cpf" name="cpf" required maxlength="11" pattern="\d{11}" title="Somente números, 11 dígitos" placeholder="Somente números">
                    </div>
                    <div class="form-group">
                        <label for="cad-apartamento">APARTAMENTO</label>
                        <input type="text" id="cad-apartamento" name="apartamento" required maxlength="10">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="cad-email">E-MAIL</label>
                        <input type="email" id="cad-email" name="email" required maxlength="256">
                    </div>
                    <div class="form-group">
                        <label for="cad-telefone">TELEFONE</label>
                        <input type="text" id="cad-telefone" name="telefone" required maxlength="13" placeholder="11987654321">
                    </div>
                </div>
                <div class="form-group">
                    <label for="cad-senha">SENHA PROVISÓRIA</label>
                    <input type="password" id="cad-senha" name="senha" required minlength="6">
                </div>
                <div class="modal-footer">
                    <button type="button" id="btnCancelarCadastro" class="btn-cancelar">Cancelar</button>
                    <button type="submit" class="btn-registrar">Cadastrar</button>
                </div>
            </form>
        </dialog>

    </div>

<script>
    window.addEventListener('DOMContentLoaded', () => {
        const elementoData = document.getElementById('data-extenso');
        if (elementoData) {
            const hoje = new Date();
            elementoData.textContent = hoje.toLocaleDateString('pt-BR', {
                weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
            });
        }
    });

    const modal = document.getElementById('modalDenuncia');
    const btnAbrir = document.getElementById('btnAbrir');
    const btnFechar = document.getElementById('btnFechar');
    const btnCancelar = document.getElementById('btnCancelar');

    if (btnAbrir && modal) {
        btnAbrir.addEventListener('click', () => modal.showModal());
        btnFechar.addEventListener('click', () => modal.close());
        btnCancelar.addEventListener('click', () => modal.close());
    }

    const modalCadastrar = document.getElementById('modalCadastrarMorador');
    const btnCadastrarMorador = document.getElementById('btnCadastrarMorador');
    const btnFecharCadastro = document.getElementById('btnFecharCadastro');
    const btnCancelarCadastro = document.getElementById('btnCancelarCadastro');

    if (btnCadastrarMorador && modalCadastrar) {
        btnCadastrarMorador.addEventListener('click', () => modalCadastrar.showModal());
        btnFecharCadastro.addEventListener('click', () => modalCadastrar.close());
        btnCancelarCadastro.addEventListener('click', () => modalCadastrar.close());
    }
</script>
</body>
</html>