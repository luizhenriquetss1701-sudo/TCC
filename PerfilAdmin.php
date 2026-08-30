<?php
session_start();

if (!isset($_SESSION['id_condominio'])) {
    header('Location: login.php');
    exit;
}
$id_usuario = $_SESSION['id_usuario'] ?? null;

require_once 'conexao.php';

$sql = "SELECT u.nome, u.email, u.telefone, u.apartamento, u.tipo_usuario,
               c.nome AS nome_condominio, c.bloco
        FROM usuarios u
        INNER JOIN condominio c ON u.id_condominio = c.id_condominio
        WHERE u.id_usuario = ?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$perfil = $stmt->get_result()->fetch_assoc();
$stmt->close();

function iniciais($nome) {
    $partes = explode(' ', trim($nome));
    $iniciais = strtoupper(mb_substr($partes[0], 0, 1));
    if (count($partes) > 1) {
        $iniciais .= strtoupper(mb_substr(end($partes), 0, 1));
    }
    return $iniciais;
}

?>


<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Conta - Cond. Vista</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Roboto+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="perfil.css">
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
            <a href="MoradoresAdmin.php" class="nav-item">
                <i class="fas fa-users"></i> Moradores
            </a>
            <a href="PerfilAdmin.php" class="nav-item active">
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
                <h2>Conta</h2>
                <p id="data-extenso"></p>
            </div>
            <script>
                window.addEventListener('DOMContentLoaded', () => {
                    const elementoData = document.getElementById('data-extenso');
                    if (elementoData) {
                        const hoje = new Date();
                        const formatada = hoje.toLocaleDateString('pt-BR', {
                            weekday: 'long',
                            day: 'numeric',
                            month: 'long',
                            year: 'numeric'
                        });
                        elementoData.textContent = formatada;
                    }
                });
            </script>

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
    

    <main class="perfil-content">
    <div class="perfil-heading">
        <h2>Meu Perfil</h2>
        <p>Informações pessoais e dados do condomínio</p>
    </div>

    <div class="perfil-card-top">
        <div class="perfil-avatar"><?= htmlspecialchars(iniciais($perfil['nome'])) ?></div>
        <div class="perfil-info-top">
            <h3><?= htmlspecialchars($perfil['nome']) ?></h3>
            <p>Apt <?= htmlspecialchars($perfil['apartamento']) ?> · Bloco <?= htmlspecialchars($perfil['bloco']) ?></p>
            
        </div>
        <button class="btn-editar" id="btnEditarPerfil"><i class="fas fa-pen"></i> Editar</button>
    </div>

    <div class="perfil-info-list">
        <div class="perfil-info-row">
            <div class="perfil-info-icone"><i class="fas fa-user"></i></div>
            <div>
                <p class="perfil-info-label">NOME COMPLETO</p>
                <p class="perfil-info-valor"><?= htmlspecialchars($perfil['nome']) ?></p>
            </div>
        </div>
        <div class="perfil-info-row">
            <div class="perfil-info-icone"><i class="fas fa-envelope"></i></div>
            <div>
                <p class="perfil-info-label">E-MAIL</p>
                <p class="perfil-info-valor"><?= htmlspecialchars($perfil['email']) ?></p>
            </div>
        </div>
        <div class="perfil-info-row">
            <div class="perfil-info-icone"><i class="fas fa-phone"></i></div>
            <div>
                <p class="perfil-info-label">TELEFONE</p>
                <p class="perfil-info-valor"><?= htmlspecialchars($perfil['telefone']) ?></p>
            </div>
        </div>
    </div>

    <div class="perfil-info-list">
        <h4 class="perfil-subtitulo"><i class="fas fa-building"></i> Dados do Condomínio</h4>
        <div class="perfil-info-row">
            <div class="perfil-info-icone"><i class="fas fa-home"></i></div>
            <div>
                <p class="perfil-info-label">CONDOMÍNIO</p>
                <p class="perfil-info-valor"><?= htmlspecialchars($perfil['nome_condominio']) ?></p>
            </div>
        </div>
        <div class="perfil-info-row">
            <div class="perfil-info-icone"><i class="fas fa-layer-group"></i></div>
            <div>
                <p class="perfil-info-label">BLOCO</p>
                <p class="perfil-info-valor"><?= htmlspecialchars($perfil['bloco']) ?></p>
            </div>
        </div>
    </div>
    <dialog id="modalEditarPerfil">
    <div class="modal-header">
        <h2>Editar Perfil</h2>
        <button id="btnFecharEdicao" class="btn-fechar">&times;</button>
    </div>

    <form action="EditarPerfil.php" method="POST">
        <div class="form-group">
            <label for="edit-email">E-MAIL</label>
            <input type="email" id="edit-email" name="email"
                   value="<?= htmlspecialchars($perfil['email']) ?>" required maxlength="256">
        </div>

        <div class="form-group">
            <label for="edit-telefone">TELEFONE</label>
            <input type="text" id="edit-telefone" name="telefone"
                   value="<?= htmlspecialchars($perfil['telefone']) ?>" required maxlength="13"
                   placeholder="11987654321">
        </div>

        <div class="modal-footer">
            <button type="button" id="btnCancelarEdicao" class="btn-cancelar">Cancelar</button>
            <button type="submit" class="btn-registrar">Salvar Alterações</button>
        </div>
    </form>
</dialog>
</main>
    
<script>
        window.addEventListener('DOMContentLoaded', () => {
            const elementoData = document.getElementById('data-extenso');
            if (elementoData) {
                const hoje = new Date();
                elementoData.textContent = hoje.toLocaleDateString('pt-BR', {
                    weekday: 'long',
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric'
                });
            }
        });
        const modalEditar = document.getElementById('modalEditarPerfil');
        const btnEditarPerfil = document.getElementById('btnEditarPerfil');
        const btnFecharEdicao = document.getElementById('btnFecharEdicao');
        const btnCancelarEdicao = document.getElementById('btnCancelarEdicao');

        if (btnEditarPerfil && modalEditar) {
            btnEditarPerfil.addEventListener('click', ()=> modalEditar.showModal());
            btnFecharEdicao.addEventListener('click', ()=> modalEditar.close());
            btnCancelarEdicao.addEventListener('click', ()=> modalEditar.close());
        }


       
        const modal = document.getElementById('modalDenuncia');
        const btnAbrir = document.getElementById('btnAbrir');
        const btnFechar = document.getElementById('btnFechar');
        const btnCancelar = document.getElementById('btnCancelar');

        if (btnAbrir && modal) {
            btnAbrir.addEventListener('click', () => modal.showModal());
            btnFechar.addEventListener('click', () => modal.close());
            btnCancelar.addEventListener('click', () => modal.close());
        }
    </script>
</body>
</html>