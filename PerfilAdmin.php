
<?php
session_start();

if (!isset($_SESSION['id_condominio'])) {
    header('Location: login.php');
    exit;
}
$id_usuario = $_SESSION['id_usuario'] ?? null;
?>


<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alertas - Cond. Vista</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Roboto+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="denuncias.css">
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
            <a href="AlertasAdmin.php" class="nav-item active">
                <i class="far fa-bell"></i> Alertas
            </a>
            <a href="EncomendasAdmin.php" class="nav-item">
                <i class="fas fa-box"></i> Encomendas
            </a>
            <a href="PerfilAdmin.php" class="nav-item">
                <i class="fas fa-user"></i> Conta
            </a>
            <a href="AdicionarConAdmin.php" class="nav-item">
                <i class="fas fa-plus"></i> Adicionar Conta
            </a>
        </nav>

        <div class="sidebar-footer">
            v1.0.0 · Maio 2026
        </div>
    </aside>

    <div class="main-wrapper">

        <header class="topbar">
            <div class="topbar-title">
                <h2>Alertas</h2>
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
    </div>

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