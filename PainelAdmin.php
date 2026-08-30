<?php
session_start();

if (!isset($_SESSION['id_condominio'])) {
    header('Location: login.php');
    exit;
}

$id_condominio = $_SESSION['id_condominio'];
$id_usuario_logado = $_SESSION['id_usuario'] ?? 1; 

$conn = new mysqli('localhost', 'root', '', 'codigo');

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}
$sql_alertas_urgentes = "
    SELECT id_alertas, titulo, data_limite, status
    FROM alertas
    WHERE id_condominio = ? AND status != 'resolvido'
    ORDER BY data_limite ASC
    LIMIT 3
    ";
    $stmt_alertas = $conn->prepare($sql_alertas_urgentes);
    $stmt_alertas->bind_param('i', $id_condominio);
    $stmt_alertas->execute();
    $alertas_urgentes = $stmt_alertas->get_result()-> fetch_all(MYSQLI_ASSOC);
    $stmt_alertas->close();

    $hoje_alertas = date('Y-m-d');

$sql = "
    SELECT 
        COUNT(*) AS total,
        SUM(CASE WHEN status = 'pendente' THEN 1 ELSE 0 END) AS pendentes,
        SUM(CASE WHEN status = 'em andamento' THEN 1 ELSE 0 END) AS em_andamento,
        SUM(CASE WHEN status = 'resolvida' THEN 1 ELSE 0 END) AS resolvidas
    FROM denuncias
    WHERE id_condominio = ?
";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $id_condominio);
$stmt->execute();
$dados = $stmt->get_result()->fetch_assoc();

$total_denuncias =$dados['total'] ?? 0;
$total_pendentes= $dados['pendentes'] ?? 0;
$total_andamento= $dados['em_andamento'] ?? 0;
$total_resolvidas = $dados['resolvidas'] ?? 0;
$stmt->close();
$sql_meses ="
select
month(data_denuncias) as mes,
count(*) as total
from denuncias 
where id_condominio = ? and year(data_denuncias) = 2026
group by month(data_denuncias)
";

$stmt_meses =$conn->prepare($sql_meses);
$stmt_meses->bind_param('i', $id_condominio);
$stmt_meses->execute();
$res_meses = $stmt_meses->get_result();
$denuncias_por_mes = array_fill(1, 12, 0);

while ($row = $res_meses->fetch_assoc()){
    $denuncias_por_mes[(int)$row['mes']]=(int)$row['total'];
}
$stmt_meses->close();

$max_escala = max(max($denuncias_por_mes), 12);
$mes_atual_num =(int)date('n');

$sql_recentes = "
     SELECT d.id_denuncias, d.titulo, d.categoria, d.status, d.data_denuncias, u.apartamento
     FROM denuncias d
     JOIN usuarios u ON u.id_usuario = d.id_usuario
     WHERE d.id_condominio =?
     ORDER BY d.data_denuncias DESC, d.id_denuncias DESC
     LIMIT 4
";
$stmt_recentes = $conn->prepare($sql_recentes);
$stmt_recentes->bind_param('i', $id_condominio);
$stmt_recentes->execute();
$denuncias_recentes = $stmt_recentes->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt_recentes->close();

$icones_categoria = [
    'Iluminação' => 'fa-lightbulb',
    'Manutenção' => 'fa-wrench',
    'Limpeza' => 'fa-broom',
    'Segurança' => 'fa-shield-alt',
    '~Convivência' => 'fa-users',
];

$status_config = [
    'pendente' =>['label' => 'Peneente', 'badge' => 'badge-pendente', 'dot' => 'dot-red'],
    'em andamento' =>['label' => 'Em Andamento', 'badge' => 'badge-andamento', 'dot' => 'dot-blue'],
    'resolvida' =>['label' => 'Resolvida', 'badge' => 'badge-resolvida', 'dot' => 'dot-green'],
    'rejeitada' =>['label' => 'Rejeitada', 'badge' => 'badge-rejeitada', 'dot' => 'dot-gray'],
];

$conn->close();

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel - Cond. Vista</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Roboto+Mono:wght@400;500&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="painel.css">
</head>
<body>

    <aside class="sidebar" id="sidebar">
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
            <a href="PainelAdmin.php" class="nav-item active">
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
                <h2>Painel</h2>
                <p id="data-extenso"></p>
              
            </div>
            <script>
                window.addEventListener('DOMContentLoaded', () => {
                    const elementoData = document.getElementById('data-extenso');
                    if (elementoData) {

                        const hoje = new Date();
                        const formatada = hoje.toLocaleDateString('pt-Br', {
                            weekday: 'long',
                            day: 'numeric',
                            month: 'long',
                            year: 'numeric'
                        });
                        document.getElementById('data-extenso').textContent = formatada;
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
                    <script>
                        const modal = document.getElementById('modalDenuncia');
                        const btnAbrir = document.getElementById('btnAbrir');
                        const btnFechar = document.getElementById('btnFechar');
                        const btnCancelar = document.getElementById('btnCancelar');

                        btnAbrir.addEventListener('click', () => modal.showModal());

                        btnFechar.addEventListener('click', () => modal.close());

                        btnCancelar.addEventListener('click', () => modal.close());
                    </script>


                    <form action="salvar.php" method="Post">
                        <input type="hidden" name="id_usuario" value="<?= htmlspecialchars($id_usuario_logado) ?>">

                        <div class="form-group">
                            <label for="titulo">TÍTULO</label>
                            <input type="text" id="titulo" name="titulo" placeholder="Descreva o problema brevemente"
                                required maxlength="300">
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
                                <label for="prioridade">PRIORIDADE (Salva no tyexto)</label>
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
                            <textarea id="descricao" name="descricao" rows="4"
                                placeholder="Descreva o problema com deralhes para facilitar o atendimento..."
                                required></textarea>
                        </div>
                        <div class="modal-footer">
                            <button type="button" id="btnCancelar" class="btn-cancelar">Cancelar</button>
                            <button type="submit"  class="btn-registrar">Registrar Denúncia</button>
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

        <main class="dashboard-content">


            <section class="summary-grid">
                <div class="card summary-card total">
                    <h3>TOTAL DE DENÚNCIAS</h3>
                    <div class="number">
                        <?= $total_denuncias ?>
                    </div>
                    <p>neste condomínio</p>
                </div>
                <div class="card summary-card pending">
                    <h3>PENDENTES</h3>
                    <div class="number">
                        <?= $total_pendentes ?>
                    </div>
                    <p>aguardando análise</p>
                </div>
                <div class="card summary-card progress">
                    <h3>EM ANDAMENTO</h3>
                    <div class="number">
                        <?= $total_andamento ?>
                    </div>
                    <p>sendo tratadas</p>
                </div>
                <div class="card summary-card resolved">
                    <h3>RESOLVIDAS</h3>
                    <div class="number">
                        <?= $total_resolvidas ?>
                    </div>
                    <p>concluídas</p>
                </div>
            </section>


            <section class="middle-grid">


                <div class="card">
                    <div class="card-header">
                        <div>
                            <h3>Denúncias por Mês</h3>
                            <p>Histórico de <?= date('Y') ?></p>
                        </div>
                        <i class="fas fa-chart-line" style="color: var(--text-muted)"></i>
                    </div>

                    <div class="chart-container">
                        <div class="y-axis">
                            <span><?= $max_escala?></span>
                            <span><?= round($max_escala * 0.75)?></span>
                            <span><?= round($max_escala * 0.50)?></span>
                            <span><?= round($max_escala * 0.25)?></span>
                            <span>0</span>
                        </div>
                        <div class="bars-area">
                              <?php
                            $nomes_meses= [
                                1 => 'Jan', 2 => 'Fev', 3 => 'Mar', 4 => 'Abr',
                                5 => 'Mai', 6 => 'Jun', 7 => 'Jul', 8 => 'Ago',
                                9 => 'Set', 10 => 'Out', 11 => 'Nov', 12 => 'Dez'
                            ];

                            for ($mes = 1; $mes <= 12; $mes++) {
                            $total_mes = $denuncias_por_mes[$mes];
                            $altura_porcentagem = $max_escala> 0 ? round(($total_mes/$max_escala)*100) : 0;
                            $is_current = ($mes === $mes_atual_num) ? 'current' :'';
                            
                            ?>
                            <div class="bar-group" title="<?= $total_mes?> denuncias(s) em <?= $nomes_meses[$mes]?>">
                                <div class="bar <?= $is_current?>" style="height: <?= $altura_porcentagem?>%;"></div>
                                <span class="x-axis-label"><?=$nomes_meses[$mes]?></span>
                            </div>
                            <?php 
                            } 
                            ?>
                     
                    </div>
                </div>
            </div>


                <div class="card">
                    <div class="card-header">
                        <h3>Resumo Rápido</h3>
                    </div>
                    <ul class="summary-list">
                        <li>
                            <div class="list-info">
                                <i class="far fa-bell"></i> Alertas ativos
                            </div>
                            <span class="list-value val-orange">3</span>
                        </li>
                        <li>
                            <div class="list-info">
                                <i class="fas fa-box"></i> Encomendas aguardando
                            </div>
                            <span class="list-value val-dark">3</span>
                        </li>
                        <li>
                            <div class="list-info">
                                <i class="fas fa-user-friends"></i> Moradores cadastrados
                            </div>
                            <span class="list-value val-green">48</span>
                        </li>
                        <li>
                            <div class="list-info">
                                <i class="fas fa-home"></i> Total de unidades
                            </div>
                            <span class="list-value val-dark">64</span>
                        </li>
                    </ul>
                </div>

            </section>

            <section class="middle-grid">
                <div class="card">
                    <div class="card-header">
                        <h3>Denúncias Recentes</h3>
                    </div>
                    <?php if (empty($denuncias_recentes)): ?>
                        <p class="empty-state">Nenhuma denúncia registrada ainda.</p>
                        <?php else: ?>
                            <?php foreach ($denuncias_recentes as $d):
                            $s = $status_config[$d['status']] ?? $status_config['pendente'];
                            $icone = $icones_categoria[$d['categoria']] ?? 'fa-exclamation-triangle';
                            $codigo = sprintf('DEN-%03d', $d['id_denuncias']);
                            $data_formatada =date('d/m/Y', strtotime($d['data_denuncias'])); 
                                ?>
                                <div class="denuncia-item">
                                    <div class="denuncia-icone"><i class="fas <?= $icone ?>"></i></div>
                                    <div class="denuncia-conteudo">
                                        <div class="denuncia-codigo">
                                            <?= $codigo?>
                                            <span class="dot <?= $s['dot']?>"></span>
                                        </div>
                                        <div class="denuncia-titulo"><?= htmlspecialchars($d['titulo'])?></div>
                                        <div class="denuncia-meta"><?= htmlspecialchars($d['apartamento'])?>.<?= $data_formatada?></div>
                                    </div>
                                    <span class="badge <?= $s['badge']?>"><?= $s['label']?></span>
                                </div>
                                <?php endforeach;?>
                            <?php endif;?>
                </div>
                 <div class="card">
                    <div class="card-header">
                        <h3>Alertas Urgentes</h3>
                    </div>
                    <ul class="alertas-urgentes-list">
                        <?php if (empty($alertas_urgentes)):?>
                            <p class="empty-state">Nenhuma alerta pemdente.</p>
                        <?php else: ?>
                          <?php foreach ($alertas_urgentes as $a):
                            $vencido = $a['data_limite'] < $hoje_alertas;
                          ?>
                          <li class="alerta-urgente-item">
                            <span class="alerta-urgente-titulo"><?=
                            htmlspecialchars($a['titulo'])?></span>
                             <span class="alerta-urgente-status <?= $vencido ? 'vencido' : 'no-prazo' ?>">
                        <?= $vencido ? 'Vencido' : 'No prazo · ' . date('d/m/Y', strtotime($a['data_limite'])) ?>
                    </span>
                   </li>
                 <?php endforeach; ?>
                 <?php endif; ?>
              </ul>
              </div>
            </section>

        </main>
    </div>

</body>

</html>