<?php
session_start();
 
if (!isset($_SESSION['id_condominio'])) {
    header('Location: login.php');
    exit;
}
$id_usuario     = $_SESSION['id_usuario'] ?? null;
$id_condominio  = $_SESSION['id_condominio'];
 
require_once 'conexao.php';

$sql = "SELECT id_alertas, tipo, valor, titulo, descricao, notificado, data_limite, status
        FROM alertas
        WHERE id_condominio = ?
        ORDER BY data_limite ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $id_condominio);
$stmt->execute();
$result = $stmt->get_result();
 
$alertas   = [];
$ativos    = 0;
$resolvidos = 0;
$hoje      = date('Y-m-d');
 
while ($row = $result->fetch_assoc()) {
    $row['vencido'] = ($row['data_limite'] < $hoje && $row['status'] !== 'resolvido');
    $alertas[] = $row;
 
    if ($row['status'] === 'resolvido') {
        $resolvidos++;
    } else {
        $ativos++;
    }
}
$stmt->close();
 
// Mapeia tipo -> rótulo e classe de cor do badge
function badgeTipo($tipo)
{
    $map = [
        'multa' => ['label' => 'Multa', 'class' => 'badge-multa'],
        'prazo' => ['label' => 'Prazo', 'class' => 'badge-prazo'],
        'aviso' => ['label' => 'Aviso', 'class' => 'badge-aviso'],
    ];
    return $map[$tipo] ?? ['label' => ucfirst($tipo), 'class' => 'badge-aviso'];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alertas - Cond. Vista</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Roboto+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="alertas.css">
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
 
        <main class="conteudo">
            <section class="alertas-section">
                <div class="alertas-titulo-linha">
                    <div class="alertas-titulo">
                        <h3>Alertas e Prazos</h3>
                        <p>Multas, prazos e avisos do condomínio</p>
                    </div>
 
                    <button class="btn-add-alerta" id="btnAbrirAlerta" title="Novo alerta">
                        <i class="fas fa-plus"></i>
                    </button>
 
                    <dialog id="modalAlerta">
                        <div class="modal-header">
                            <h2>Novo Alerta</h2>
                            <button type="button" id="btnFecharAlerta" class="btn-fechar">&times;</button>
                        </div>
 
                        <form action="salvarAviso.php" method="POST">
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="tipo">TIPO</label>
                                    <select id="tipo" name="tipo" required>
                                        <option value="aviso" selected>Aviso</option>
                                        <option value="prazo">Prazo</option>
                                        <option value="multa">Multa</option>
                                    </select>
                                </div>
                                <div class="form-group" id="grupoValor" style="display:none;">
                                    <label for="valor">VALOR (R$)</label>
                                    <input type="number" id="valor" name="valor" step="0.01" min="0" placeholder="0,00">
                                </div>
                            </div>
 
                            <div class="form-group">
                                <label for="titulo_alerta">TÍTULO</label>
                                <input type="text" id="titulo_alerta" name="titulo" placeholder="Ex: Assembleia Geral Ordinária" required maxlength="200">
                            </div>
 
                            <div class="form-group">
                                <label for="descricao_alerta">DESCRIÇÃO</label>
                                <textarea id="descricao_alerta" name="descricao" rows="3" placeholder="Detalhes do alerta..." required></textarea>
                            </div>
 
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="notificado">NOTIFICAR</label>
                                    <input type="text" id="notificado" name="notificado" placeholder="Todos ou Ap 34" value="Todos" required maxlength="10">
                                </div>
                                <div class="form-group">
                                    <label for="data_limite">DATA LIMITE</label>
                                    <input type="date" id="data_limite" name="data_limite" required>
                                </div>
                            </div>
 
                            <div class="modal-footer">
                                <button type="button" id="btnCancelarAlerta" class="btn-cancelar">Cancelar</button>
                                <button type="submit" class="btn-registrar">Registrar Alerta</button>
                            </div>
                        </form>
                    </dialog>
                </div>
 
                <div class="alertas-tabs">
                    <button class="tab-btn active" data-tab="ativos">
                        Ativos <span class="tab-count"><?= $ativos ?></span>
                    </button>
                    <button class="tab-btn" data-tab="resolvidos">
                        Resolvidos <span class="tab-count"><?= $resolvidos ?></span>
                    </button>
                </div>
 
                <div class="alertas-grid">
                    <?php if (empty($alertas)): ?>
                        <p class="alertas-vazio">Nenhum alerta cadastrado.</p>
                    <?php endif; ?>
 
                    <?php foreach ($alertas as $alerta):
                        $tipoInfo   = badgeTipo($alerta['tipo']);
                        $abaAlerta  = $alerta['status'] === 'resolvido' ? 'resolvidos' : 'ativos';
                        $dataFmt    = date('d/m/Y', strtotime($alerta['data_limite']));
                    ?>
                        <article class="alerta-card" data-tab-item="<?= $abaAlerta ?>">
                            <div class="alerta-card-header">
                                <span class="badge <?= $tipoInfo['class'] ?>">
                                    <?= $tipoInfo['label'] ?>
                                    <?php if ($alerta['tipo'] === 'multa' && $alerta['valor'] !== null): ?>
                                        · R$ <?= number_format($alerta['valor'], 2, ',', '.') ?>
                                    <?php endif; ?>
                                </span>
 
                                <?php if ($alerta['vencido']): ?>
                                    <span class="badge badge-status vencido">Vencido</span>
                                <?php elseif ($alerta['status'] === 'resolvido'): ?>
                                    <span class="badge badge-status resolvido">Resolvido</span>
                                <?php else: ?>
                                    <span class="badge badge-status ativo">Ativo</span>
                                <?php endif; ?>
                            </div>
 
                            <h4 class="alerta-card-titulo"><?= htmlspecialchars($alerta['titulo']) ?></h4>
                            <p class="alerta-card-desc"><?= htmlspecialchars($alerta['descricao']) ?></p>
 
                            <div class="alerta-card-footer">
                                <div class="alerta-meta">
                                    <span><i class="fas fa-house"></i> <?= htmlspecialchars($alerta['notificado']) ?></span>
                                    <span><i class="far fa-calendar"></i> <?= $dataFmt ?></span>
                                </div>
 
                                <?php if ($alerta['status'] !== 'resolvido'): ?>
                                    <form action="ResolverAlerta.php" method="POST">
                                        <input type="hidden" name="id_alertas" value="<?= $alerta['id_alertas'] ?>">
                                        <button type="submit" class="btn-resolver">
                                            <i class="far fa-check-circle"></i> Resolver
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>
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

        const modalAlerta = document.getElementById('modalAlerta');
        const btnAbrirAlerta = document.getElementById('btnAbrirAlerta');
        const btnFecharAlerta = document.getElementById('btnFecharAlerta');
        const btnCancelarAlerta = document.getElementById('btnCancelarAlerta');
        const selectTipo = document.getElementById('tipo');
        const grupoValor = document.getElementById('grupoValor');
 
        if (btnAbrirAlerta && modalAlerta) {
            btnAbrirAlerta.addEventListener('click', () => modalAlerta.showModal());
            btnFecharAlerta.addEventListener('click', () => modalAlerta.close());
            btnCancelarAlerta.addEventListener('click', () => modalAlerta.close());
        }

        if (selectTipo && grupoValor) {
            const alternarValor = () => {
                grupoValor.style.display = (selectTipo.value === 'multa') ? 'block' : 'none';
            };
            selectTipo.addEventListener('change', alternarValor);
            alternarValor();
        }

        const tabButtons = document.querySelectorAll('.tab-btn');
        const cards = document.querySelectorAll('.alerta-card');
 
        tabButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                tabButtons.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
 
                const alvo = btn.dataset.tab;
                cards.forEach(card => {
                    card.style.display = (card.dataset.tabItem === alvo) ? '' : 'none';
                });
            });
        });

        cards.forEach(card => {
            card.style.display = (card.dataset.tabItem === 'ativos') ? '' : 'none';
        });
    </script>
</body>
 
</html>