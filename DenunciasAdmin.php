<?php
session_start();

if (!isset($_SESSION['id_condominio'])) {
    header('Location: login.php');
    exit;
}
$id_usuario = $_SESSION['id_usuario'] ?? null;

$pdo = new PDO('mysql:host=localhost;dbname=codigo;charset=utf8', 'root', ''); 

$id_condominio = $_SESSION['id_condominio'];

$stmt = $pdo->prepare("
    SELECT 
        d.id_denuncias,
        d.titulo,
        d.descricao,
        d.local,
        d.categoria,
        d.prioridade,
        d.status,
        d.data_denuncias,
        u.apartamento,
        u.nome AS usuario_nome
    FROM denuncias d
    INNER JOIN usuarios u ON d.id_usuario = u.id_usuario
    WHERE d.id_condominio = :id_condominio
    ORDER BY d.id_denuncias DESC
");
$stmt->execute(['id_condominio' => $id_condominio]);
$denuncias = $stmt->fetchAll(PDO::FETCH_ASSOC);
$total_registros = count($denuncias);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Denúncias - Cond. Vista</title>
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
            <a href="DenunciasAdmin.php" class="nav-item active">
                <i class="fas fa-exclamation-triangle"></i> Denúncias
            </a>
            <a href="AlertasAdmin.php" class="nav-item">
                <i class="far fa-bell"></i> Alertas
            </a>
            <a href="EncomendasAdmin.php" class="nav-item">
                <i class="fas fa-box"></i> Encomendas
            </a>
            <a href="MoradoresAdmin.php" class="nav-item ">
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
                <h2>Denúncias</h2>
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

                <a href="DenunciasAdmin.php" class="notification">
                    <i class="far fa-bell"></i>
                </a>

                <a href="PerfilAdmin.php" class="avatar">
                    <i class="fas fa-user"></i>
                </a>
            </div>
        </header>

        <main class="content">
            <div class="section-header">
                <h3>Denúncias</h3>
                <span class="count-badge"><?= $total_registros ?> registros encontrados</span>
            </div>

            <div class="filter-bar">
                <div class="search-input">
                    <i class="fas fa-search"></i>
                    <input type="text" id="inputBusca" placeholder="Buscar por título, local, unidade...">
                </div>
                
                <select class="filter-select" id="selectStatus">
                    <option value="">Todos os status</option>
                    <option value="pendente">Pendente</option>
                    <option value="em andamento">Em Andamento</option>
                    <option value="resolvida">Resolvida</option>
                    <option value="rejeitada">Rejeitada</option>
                </select>
                
                <select class="filter-select" id="selectCategoria">
                    <option value="">Todas as categorias</option>
                    <option value="Iluminação">Iluminação</option>
                    <option value="Manutenção">Manutenção</option>
                    <option value="Limpeza">Limpeza</option>
                    <option value="Segurança">Segurança</option>
                    <option value="Convivência">Convivência</option>
                </select>
            </div>

            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>DENÚNCIA</th>
                            <th>CATEGORIA</th>
                            <th>LOCAL</th>
                            <th>PRIORIDADE</th>
                            <th>DATA</th>
                            <th>STATUS</th>
                            <th>AÇÃO</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($denuncias)): ?>
                            <tr>
                                <td colspan="8" style="text-align: center;">Nenhuma denúncia encontrada.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($denuncias as $d): ?>
                                <?php 
                                    $stringTextoBusca = strtolower($d['titulo'] . ' ' . $d['local'] . ' ' . $d['apartamento'] . ' ' . $d['usuario_nome']);
                                ?>
                                <tr data-busca="<?= htmlspecialchars($stringTextoBusca, ENT_QUOTES) ?>" 
                                    data-status="<?= htmlspecialchars($d['status'], ENT_QUOTES) ?>" 
                                    data-categoria="<?= htmlspecialchars($d['categoria'], ENT_QUOTES) ?>">
                                    
                                    <td class="id-cell">DEN-<?= str_pad($d['id_denuncias'], 3, '0', STR_PAD_LEFT) ?></td>
                                    <td>
                                        <div class="denuncia-title"><?= htmlspecialchars($d['titulo']) ?></div>
                                        <div class="denuncia-sub"><?= htmlspecialchars($d['apartamento']) ?> - <?= htmlspecialchars($d['usuario_nome']) ?></div>
                                    </td>
                                    <td>
                                        <span class="badge-category">
                                            <i class="fas fa-tag"></i> <?= htmlspecialchars($d['categoria']) ?>
                                        </span>
                                    </td>
                                    <td>
                                       <div class="denuncia-sub">
                                        <i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($d['local']) ?>
                                       </div>
                                    </td>
                                    <td>
                                       <?php
                                           $prio = strtolower($d['prioridade'] ?? 'Média');
                                           $classeColor = ($prio == 'alta') ? 'prio-alta' : (($prio == 'baixa') ? 'prio-baixa' : 'prio-media');
                                       ?>
                                       <span class="prioridade-tag <?= $classeColor ?>">
                                        <?= htmlspecialchars($d['prioridade'] ?? 'Média') ?>
                                       </span>
                                    </td>
                                    <td><?= date('d/m/Y', strtotime($d['data_denuncias'])) ?></td>
                                    <td>
                                        <span class="status-pill status-<?= str_replace(' ', '-', $d['status']) ?>">
                                            <?= ucfirst($d['status']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <select class="action-select" onchange="atualizarStatus(<?= $d['id_denuncias'] ?>, this.value, this)">
                                            <option value="pendente" <?= $d['status'] == 'pendente' ? 'selected' : '' ?>>Pendente</option>
                                            <option value="em andamento" <?= $d['status'] == 'em andamento' ? 'selected' : '' ?>>Em Andamento</option>
                                            <option value="resolvida" <?= $d['status'] == 'resolvida' ? 'selected' : '' ?>>Resolvida</option>
                                            <option value="rejeitada" <?= $d['status'] == 'rejeitada' ? 'selected' : '' ?>>Rejeitada</option>
                                        </select>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

   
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
                <textarea id="descricao" name="descricao" rows="4" placeholder="Descreva o problema com detalhes..." required></textarea>
            </div>
            
            <div class="modal-footer">
                <button type="button" id="btnCancelar" class="btn-cancelar">Cancelar</button>
                <button type="submit" class="btn-registrar">Registrar Denúncia</button>
            </div>
        </form>
    </dialog>

    <script>
        const modal = document.getElementById('modalDenuncia');
        const btnAbrir = document.getElementById('btnAbrir');
        const btnFechar = document.getElementById('btnFechar');
        const btnCancelar = document.getElementById('btnCancelar');

        if (btnAbrir && modal) {
            btnAbrir.addEventListener('click', () => modal.showModal());
            btnFechar.addEventListener('click', () => modal.close());
            btnCancelar.addEventListener('click', () => modal.close());
        }

        function atualizarStatus(id, novoStatus, selectElement) {
            const formData = new URLSearchParams();
            formData.append('id', id);
            formData.append('status', novoStatus);

            fetch('AtualizarStatus.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: formData.toString()
            })
            .then(response => response.json())
            .then(data => {
                if (data.sucesso) {
                    const linha = selectElement.closest('tr');
                    linha.dataset.status = novoStatus; 
                    const statusPill = linha.querySelector('.status-pill');
                    if (statusPill) {
                        statusPill.className = 'status-pill';
                        const statusClass = 'status-' + novoStatus.replace(/\s+/g, '-');
                        statusPill.classList.add(statusClass);
                        statusPill.textContent = novoStatus.charAt(0).toUpperCase() + novoStatus.slice(1);
                    }
                } else {
                    alert('Erro ao atualizar status: ' + (data.mensagem || 'Tente novamente.'));
                }
            })
            .catch(error => {
                console.error('Erro na requisição:', error);
                alert('Ocorreu um erro ao conectar com o servidor.');
            });
        }

        const inputBusca = document.getElementById('inputBusca');
        const selectStatus = document.getElementById('selectStatus');
        const selectCategoria = document.getElementById('selectCategoria');

        function aplicarFiltros() {
            const termo = inputBusca.value.trim().toLowerCase();
            const statusEscolhido = selectStatus.value;
            const categoriaEscolhida = selectCategoria.value;

            const linhas = document.querySelectorAll('.data-table tbody tr');

            linhas.forEach(linha => {
                if (!linha.dataset.busca) return; 

                const buscaLinha = linha.dataset.busca;
                const statusLinha = linha.dataset.status;
                const categoriaLinha = linha.dataset.categoria;

                const combinaBusca = !termo || buscaLinha.includes(termo);
                const combinaStatus = !statusEscolhido || statusLinha === statusEscolhido;
                const combinaCategoria = !categoriaEscolhida || categoriaLinha === categoriaEscolhida;

                if (combinaBusca && combinaStatus && combinaCategoria) {
                    linha.style.display = '';
                } else {
                    linha.style.display = 'none';
                }
            });
        }

        if (inputBusca) inputBusca.addEventListener('input', aplicarFiltros);
        if (selectStatus) selectStatus.addEventListener('change', aplicarFiltros);
        if (selectCategoria) selectCategoria.addEventListener('change', aplicarFiltros);
    </script>
</body>
</html>