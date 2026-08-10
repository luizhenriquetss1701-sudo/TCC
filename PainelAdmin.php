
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
                        <input type="hidden" name="id_usuario" value="1">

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
                            <label for="descricao">DESCRIÇÃO DETALHADA</label>
                            <textarea id="descricao" name="descricao" rows="4"
                                placeholder="Descreva o problema com deralhes para facilitar o atendimento..."
                                required></textarea>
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
                            <p>Histórico de 2026</p>
                        </div>
                        <i class="fas fa-chart-line" style="color: var(--text-muted)"></i>
                    </div>

                    <div class="chart-container">
                        <div class="y-axis">
                            <span>12</span>
                            <span>9</span>
                            <span>6</span>
                            <span>3</span>
                            <span>0</span>
                        </div>
                        <div class="bars-area">
                            <div class="bar-group">
                                <div class="bar" style="height: 33%;"></div>
                                <span class="x-axis-label">Jan</span>
                            </div>
                            <div class="bar-group">
                                <div class="bar" style="height: 58%;"></div>
                                <span class="x-axis-label">Fev</span>
                            </div>
                            <div class="bar-group">
                                <div class="bar" style="height: 41%;"></div>
                                <span class="x-axis-label">Mar</span>
                            </div>
                            <div class="bar-group">
                                <div class="bar" style="height: 75%;"></div>
                                <span class="x-axis-label">Abr</span>
                            </div>
                            <div class="bar-group">
                                <div class="bar current" style="height: 50%;"></div>
                                <span class="x-axis-label">Mai</span>
                            </div>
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
                </div>
                <div class="card">
                    <div class="card-header">
                        <h3>Alertas Urgentes</h3>
                    </div>
                </div>
            </section>

        </main>
    </div>

</body>

</html>