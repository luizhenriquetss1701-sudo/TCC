<?php
session_start();

if (!isset($_SESSION['id_condominio'])) {
    header('Location: login.php');
    exit;
}
$id_usuario = $_SESSION['id_usuario'] ?? null;
$id_condominio =$_SESSION['id_condominio'];

require_once 'conexao.php';

$sql = "SELECT e.id_encomenda, e.destinatario, e.unidade, e.data_chegada, 
               e.transportadora, e.descricao, e.status
        FROM encomenda e
        INNER JOIN usuarios u ON e.id_usuario = u.id_usuario
        WHERE u.id_condominio = ?
        ORDER BY e.data_chegada DESC";

$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $id_condominio);
$stmt->execute();
$resultado = $stmt->get_result();

$aguardando = [];
$retirados = [];

while ($row = $resultado->fetch_assoc()) {
    if ($row['status'] === 'retirado') {
        $retirados[] = $row;
    } else {
        $aguardando[] = $row;
    }
}
$stmt->close();

function formatarData($data) {
    $dt = DateTime::createFromFormat('Y-m-d', $data);
    return $dt ? $dt->format('d/m/y') : $data;
}

?>


<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Encomendas - Cond. Vista</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Roboto+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="encomenda.css">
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
            <a href="EncomendasAdmin.php" class="nav-item active">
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
                <h2>Encomendas</h2>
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

        <main class="encomendas-content">
            <div class="encomendas-heading">
                <h2>Encomendas</h2>
                <p>Controle de recebimento e retirada de pacotes</p>
            </div>

            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
                <div class="tabs">
                    <button class="tab-btn active" data-tab="aguardando">
                        Aguardando (<?= count($aguardando) ?>)
                    </button>
                    <button class="tab-btn" data-tab="retirados">
                        Retirados (<?= count($retirados) ?>)
                    </button>
                </div>

                <button class="btn-new" id="btnAbrirEncomenda">
                    <i class="fas fa-plus"></i> Nova Encomenda
                </button>
            </div>

            <dialog id="modalEncomenda">
                <div class="modal-header">
                    <h2>Nova Encomenda</h2>
                    <button type="button" id="btnFecharEncomenda" class="btn-fechar">&times;</button>
                </div>

                <form action="salvarEncomenda.php" method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="destinatario">DESTINATÁRIO</label>
                            <input type="text" id="destinatario" name="destinatario" placeholder="Nome do morador" required maxlength="100">
                        </div>
                        <div class="form-group">
                            <label for="unidade">UNIDADE</label>
                            <input type="text" id="unidade" name="unidade" placeholder="Ex: Apt 304" required maxlength="50">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="transportadora">TRANSPORTADORA</label>
                            <input type="text" id="transportadora" name="transportadora" placeholder="Ex: Correios, Jadlog..." required maxlength="50">
                        </div>
                        <div class="form-group">
                            <label for="data_chegada">CHEGADA</label>
                            <input type="date" id="data_chegada" name="data_chegada" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="descricao_encomenda">DESCRIÇÃO</label>
                        <textarea id="descricao_encomenda" name="descricao" rows="3" placeholder="Ex: Caixa média — Amazon" required></textarea>
                    </div>

                    <div class="modal-footer">
                        <button type="button" id="btnCancelarEncomenda" class="btn-cancelar">Cancelar</button>
                        <button type="submit" class="btn-registrar">Registrar Encomenda</button>
                    </div>
                </form>
            </dialog>

            <div class="table-wrapper tab-panel" id="tab-aguardando">
                <table class="encomendas-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>DESTINATÁRIO</th>
                            <th>UNIDADE</th>
                            <th>TRANSPORTADORA</th>
                            <th>CHEGADA</th>
                            <th>DESCRIÇÃO</th>
                            <th>AÇÃO</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($aguardando)): ?>
                        <tr>
                            <td colspan="7" class="empty-row">Nenhuma encomenda aguardando retirada.</td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($aguardando as $enc): ?>
                            <tr>
                                <td>ENC-<?= str_pad($enc['id_encomenda'], 3, '0', STR_PAD_LEFT) ?></td>
                                <td><strong><?= htmlspecialchars($enc['destinatario']) ?></strong></td>
                                <td><?= htmlspecialchars($enc['unidade']) ?></td>
                                <td><?= htmlspecialchars($enc['transportadora']) ?></td>
                                <td><?= formatarData($enc['data_chegada']) ?></td>
                                <td><?= htmlspecialchars($enc['descricao']) ?></td>
                                <td>
                                    <form action="ConfirmarEntrega.php" method="POST" class="form-retirada">
                                        <input type="hidden" name="id_encomenda" value="<?= $enc['id_encomenda'] ?>">
                                        <button type="submit" class="btn-retirada">
                                            <i class="fas fa-check"></i> Confirmar retirada
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="table-wrapper tab-panel hidden" id="tab-retirados">
                <table class="encomendas-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>DESTINATÁRIO</th>
                            <th>UNIDADE</th>
                            <th>TRANSPORTADORA</th>
                            <th>CHEGADA</th>
                            <th>DESCRIÇÃO</th>
                            <th>STATUS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($retirados)): ?>
                        <tr>
                            <td colspan="7" class="empty-row">Nenhuma encomenda retirada ainda.</td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($retirados as $enc): ?>
                            <tr>
                                <td>ENC-<?= str_pad($enc['id_encomenda'], 3, '0', STR_PAD_LEFT) ?></td>
                                <td><strong><?= htmlspecialchars($enc['destinatario']) ?></strong></td>
                                <td><?= htmlspecialchars($enc['unidade']) ?></td>
                                <td><?= htmlspecialchars($enc['transportadora']) ?></td>
                                <td><?= formatarData($enc['data_chegada']) ?></td>
                                <td><?= htmlspecialchars($enc['descricao']) ?></td>
                                <td><span class="badge-retirado">Retirado</span></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>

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
         const modalEncomenda = document.getElementById('modalEncomenda');
         const btnAbrirEncomenda = document.getElementById('btnAbrirEncomenda');
         const btnFecharEncomenda = document.getElementById('btnFecharEncomenda');
         const btnCancelarEncomenda = document.getElementById('btnCancelarEncomenda');

          if (btnAbrirEncomenda && modalEncomenda) {
           btnAbrirEncomenda.addEventListener('click', () => modalEncomenda.showModal());
           btnFecharEncomenda.addEventListener('click', () => modalEncomenda.close());
           btnCancelarEncomenda.addEventListener('click', () => modalEncomenda.close());
    }
        const tabButtons = document.querySelectorAll('.tab-btn');
    const tabPanels = {
        aguardando: document.getElementById('tab-aguardando'),
        retirados: document.getElementById('tab-retirados')
    };

    tabButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            tabButtons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            Object.keys(tabPanels).forEach(key => {
                tabPanels[key].classList.add('hidden');
            });
            tabPanels[btn.dataset.tab].classList.remove('hidden');
        });
    });
    </script>
</body>
</html>