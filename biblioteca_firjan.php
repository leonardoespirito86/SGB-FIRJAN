<?php
// biblioteca_firjan.php
session_start();

if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header("Location: index.html");
    exit;
}

// 1. INCLUSÃO DO BANCO DE DADOS
include('conexao.php');

// 2. AUTOMAÇÃO: ATUALIZA EVENTOS VENCIDOS PARA "REALIZADO"
$sqlAutomacao = "UPDATE evento SET id_status = 4 WHERE data_realizacao < CURDATE() AND id_status != 4 AND data_realizacao IS NOT NULL";
$conexao->query($sqlAutomacao);

// 3. CONSULTAS PARA OS CONTADORES GERAIS (HERO)
$totais = [
    'eventos' => $conexao->query("SELECT COUNT(*) as c FROM evento")->fetch_assoc()['c'] ?? 0,
    'eixos'   => $conexao->query("SELECT COUNT(*) as c FROM eixo")->fetch_assoc()['c'] ?? 0,
    
    // ➔ REFINAMENTO: Conta estritamente os eventos do id_eixo 5 (Cinebiblioteca)
    'cine'    => $conexao->query("SELECT COUNT(*) as c FROM evento WHERE id_eixo = 5")->fetch_assoc()['c'] ?? 0
];

// ====================================================================================
// ➔ NOVA CONSULTA: PUXAR OS EVENTOS DE CINEBIBLIOTECA PARA OS CARDS
// ====================================================================================
// Busca diretamente pelo id_eixo = 5
$sqlCineCards = "SELECT id_evento, atividade, objetivo, data_realizacao 
                 FROM evento 
                 WHERE id_eixo = 5
                 ORDER BY data_realizacao DESC LIMIT 4";
$resultCine = $conexao->query($sqlCineCards);
$listaCine = [];

if ($resultCine) {
    while ($row = $resultCine->fetch_assoc()) {
        $listaCine[] = $row;
    }
}
// ====================================================================================

// ====================================================================================
// ➔ NOVA CONSULTA: EVENTOS EM DESTAQUE (ÚLTIMOS 3 CADASTRADOS)
// ====================================================================================
$sqlDestaques = "SELECT e.id_evento, e.atividade, e.objetivo, e.data_realizacao, 
                        ex.descricao AS eixo, s.descricao AS status, pa.descricao AS publico
                 FROM evento e
                 LEFT JOIN eixo ex ON e.id_eixo = ex.id_eixo
                 LEFT JOIN status_evento s ON e.id_status = s.id_status
                 LEFT JOIN publico_alvo pa ON e.id_publico_alvo = pa.id_publico_alvo
                 ORDER BY e.data_realizacao DESC LIMIT 3";
                 
$resultDestaques = $conexao->query($sqlDestaques);
$listaDestaques = [];

if ($resultDestaques) {
    while ($row = $resultDestaques->fetch_assoc()) {
        $listaDestaques[] = $row;
    }
}
// ====================================================================================

// 4. CONSULTAS POR STATUS (DASHBOARD)
$statusCount = [
    'planejar'  => $conexao->query("SELECT COUNT(*) as c FROM evento WHERE id_status = 1")->fetch_assoc()['c'] ?? 0,
    'planejado' => $conexao->query("SELECT COUNT(*) as c FROM evento WHERE id_status = 2")->fetch_assoc()['c'] ?? 0,
    'andamento' => $conexao->query("SELECT COUNT(*) as c FROM evento WHERE id_status = 3")->fetch_assoc()['c'] ?? 0,
    'realizado' => $conexao->query("SELECT COUNT(*) as c FROM evento WHERE id_status = 4")->fetch_assoc()['c'] ?? 0,
];

// 5. CONSULTAS POR EIXO TEMÁTICO
$eixoCount = [
    'eixo1' => $conexao->query("SELECT COUNT(*) as c FROM evento WHERE id_eixo = 1")->fetch_assoc()['c'] ?? 0,
    'eixo2' => $conexao->query("SELECT COUNT(*) as c FROM evento WHERE id_eixo = 2")->fetch_assoc()['c'] ?? 0,
    'eixo3' => $conexao->query("SELECT COUNT(*) as c FROM evento WHERE id_eixo = 3")->fetch_assoc()['c'] ?? 0,
    'eixo4' => $conexao->query("SELECT COUNT(*) as c FROM evento WHERE id_eixo = 4")->fetch_assoc()['c'] ?? 0,
];

// ====================================================================================
// ➔ LOGIC DA CENTRAL DE NOTIFICAÇÕES (DIFERENCIAL 2)
// Calcula a diferença em dias entre o evento e o dia de hoje (DATEDIFF)
// ====================================================================================
$sqlAlertas = "SELECT id_evento, atividade, data_realizacao, 
                      DATEDIFF(data_realizacao, CURDATE()) as dias_restantes 
               FROM evento 
               WHERE id_status != 4 
               AND data_realizacao IS NOT NULL 
               AND data_realizacao BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 15 DAY)
               ORDER BY data_realizacao ASC";
               
$resultAlertas = $conexao->query($sqlAlertas);
$listaAlertas = [];

if ($resultAlertas) {
    while ($row = $resultAlertas->fetch_assoc()) {
        $listaAlertas[] = $row; // Não precisa mais do IF no PHP, o banco já fez o trabalho duro!
    }
}
$totalAlertas = count($listaAlertas);
// ====================================================================================
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="estilos/style.css">
<script src="scripts/script.js"></script>
<title>Biblioteca SENAI SAPUCAÍ</title>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;800&family=Barlow:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>
<body>

<div class="header-logo">
  <a href="#" class="logo-wrap">
    <div class="logo-firjan">Firjan</div>
    <div class="logo-linhas">
      <span></span><span></span><span></span>
    </div>
    <div class="logo-sub">
      <span>SGB-Firjan/SENAI</span>
      <span>Sistema Gestão de Biblioteca</span>
    </div>
  </a>

    <div class="notif-container" data-html2canvas-ignore>
      <button type="button" class="btn-notif" onclick="toggleNotificacoes(event)" title="Central de Alertas e Prazos">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
          <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
        </svg>
        <?php if ($totalAlertas > 0): ?>
          <span class="notif-badge"><?php echo $totalAlertas; ?></span>
        <?php endif; ?>
      </button>
      
      <div id="notifDropdown" class="notif-dropdown">
        <div class="notif-header">
          <h4>🔔 Alertas de Prazos</h4>
          <span class="notif-count"><?php echo $totalAlertas; ?> Críticos</span>
        </div>
        <div class="notif-body">
          <?php if ($totalAlertas === 0): ?>
            <div class="notif-vazia">Nenhum prazo crítico para os próximos 15 dias.</div>
          <?php else: ?>
            <?php foreach ($listaAlertas as $alerta): 
              $dataFormatada = date('d/m/Y', strtotime($alerta['data_realizacao']));
              $dias = $alerta['dias_restantes'];
              
              if ($dias < 0) {
                  $classeTag = 'notif-atrasado';
                  $textoPrazo = 'Atrasado há ' . abs($dias) . ' dias';
              } elseif ($dias === 0) {
                  $classeTag = 'notif-hoje';
                  $textoPrazo = 'É hoje!';
              } else {
                  $classeTag = 'notif-urgente';
                  $textoPrazo = 'Faltam ' . $dias . ' dias';
              }
            ?>
              <div class="notif-item">
                <div class="notif-info">
                  <span class="notif-titulo" title="<?php echo htmlspecialchars($alerta['atividade']); ?>">
                    <?php echo htmlspecialchars($alerta['atividade']); ?>
                  </span>
                  <span class="notif-data">Prazo: <?php echo $dataFormatada; ?></span>
                </div>
                <span class="notif-tag <?php echo $classeTag; ?>"><?php echo $textoPrazo; ?></span>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <div class="user-profile-box">
      <div class="user-avatar-circle">
        <?php echo strtoupper(substr($_SESSION['user_nome'], 0, 1)); ?>
      </div>
      
      <div class="user-info-text">
        <span class="user-welcome">Olá, bem-vindo(a)</span>
        <span class="user-name" title="<?php echo $_SESSION['user_nome'] . ' ' . $_SESSION['user_sobrenome']; ?>">
          <?php echo $_SESSION['user_nome']; ?>
        </span>
        <span class="user-role"><?php echo $_SESSION['user_cargo']; ?></span>
      </div>
      
      <a href="sair.php" class="btn-logout-modern" title="Sair do Sistema">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
        </svg>
        <span>Sair</span>
      </a>
    </div>
  </div>
</div> 

<nav>
  <div class="nav-links">
    <a href="#" class="active">Início</a>
    <a href="#dashboard">Dashboard</a>
    <a href="#eixos">Eixos</a>
    <a href="#eventos">Eventos</a>
    <a href="#cinebiblioteca">Cinebiblioteca</a>    
    <a href="painel_eventos.php">Painel</a>
    <div class="nav-sep"></div>    
    <a href="cadastro_evento.php" class="nav-btn-new">+ Cadastrar Evento</a>

    <button type="button" class="btn-dark-mode" id="btnDarkMode" onclick="toggleDarkMode()" title="Alternar Modo Escuro">
      <svg id="icon-lua" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="display: block;">
        <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
      </svg>
      <svg id="icon-sol" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="display: none;">
        <circle cx="12" cy="12" r="5"></circle>
        <line x1="12" y1="1" x2="12" y2="3"></line>
        <line x1="12" y1="21" x2="12" y2="23"></line>
        <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
        <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
        <line x1="1" y1="12" x2="3" y2="12"></line>
        <line x1="21" y1="12" x2="23" y2="12"></line>
        <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
        <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
      </svg>
    </button>
  </div>  
</nav>

<section class="hero">
  <div class="hero-pattern"></div>
  <div class="hero-wave"></div>
  <div class="hero-content">
    <div class="hero-eyebrow">Sistema de Gestão — 2026</div>
    <h1><span class="underline">SGB</span><br>SENAI SAPUCAÍ</h1>
    <p>Plataforma de controle e acompanhamento de atividades, eventos culturais e ações de promoção da leitura realizadas pela equipe ao longo do ano letivo.</p>
    <div class="hero-actions">
      <a href="#eventos" class="btn-primary">
        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        Ver Eventos
      </a>
      <a href="#dashboard" class="btn-outline">
        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
        Painel de Status
      </a>
    </div>
  </div>
  <div class="hero-stats">
    <div class="stat-card">
      <div class="num"><?php echo $totais['eventos']; ?></div>
      <div class="label">Eventos Cadastrados</div>
    </div>
    <div class="stat-card">
      <div class="num"><?php echo $totais['eixos']; ?></div>
      <div class="label">Eixos Temáticos</div>
    </div>
    <div class="stat-card">
      <div class="num"><?php echo $totais['cine']; ?></div>
      <div class="label">Sessões Cinebiblioteca</div>
    </div>
  </div>
</section>

<section class="dash-bg" id="dashboard">
  <div class="section-header">
    <div>
      <div class="section-eyebrow">Métricas em Tempo Real</div>
      <div class="section-title">Status dos Eventos</div>
    </div>
  </div>
  <div class="dash-grid">
    <div class="dash-card d-realizado">
      <div class="dash-label">Realizados</div>
      <div class="dash-num"><?php echo $statusCount['realizado']; ?></div>
      <div class="dash-sub">Eventos concluídos</div>
    </div>
    <div class="dash-card d-planejado">
      <div class="dash-label">Planejados</div>
      <div class="dash-num"><?php echo $statusCount['planejado']; ?></div>
      <div class="dash-sub">Prontos para acontecer</div>
    </div>
    <div class="dash-card d-andamento">
      <div class="dash-label">Em Andamento</div>
      <div class="dash-num"><?php echo $statusCount['andamento']; ?></div>
      <div class="dash-sub">Ocorrendo atualmente</div>
    </div>
    <div class="dash-card d-planejar">
      <div class="dash-label">A Planejar</div>
      <div class="dash-num"><?php echo $statusCount['planejar']; ?></div>
      <div class="dash-sub">Aguardando estruturação</div>
    </div>
  </div>
</section>

<section class="eixos-bg" id="eixos">
  <div class="section-header">
    <div>
      <div class="section-eyebrow">Estrutura</div>
      <div class="section-title">Eixos Temáticos</div>
    </div>
  </div>
  <div class="eixos-grid">
    <div class="eixo-card">
      <div class="eixo-icon">📚</div>
      <h3>Competência em Informação</h3>
      <p>Letramento informacional, normas ABNT, pesquisa acadêmica e uso ético da informação.</p>
      <div class="eixo-count"><?php echo $eixoCount['eixo1']; ?> <span>eventos</span></div>
    </div>
    <div class="eixo-card">
      <div class="eixo-icon">📖</div>
      <h3>Promoção da Leitura</h3>
      <p>Murais digitais, indicações literárias mensais, clubes de leitura e rodas de conversa.</p>
      <div class="eixo-count"><?php echo $eixoCount['eixo2']; ?> <span>eventos</span></div>
    </div>
    <div class="eixo-card">
      <div class="eixo-icon">🎬</div>
      <h3>Ações Culturais e de Convivência</h3>
      <p>Cinebiblioteca, oficinas, informativos e atividades de exploração artística do espaço.</p>
      <div class="eixo-count"><?php echo $eixoCount['eixo3']; ?> <span>eventos</span></div>
    </div>
    <div class="eixo-card">
      <div class="eixo-icon">⚙️</div>
      <h3>Gestão da Biblioteca</h3>
      <p>Planos de atividades, estudos de usuários, inventário do acervo e avaliações institucionais.</p>
      <div class="eixo-count"><?php echo $eixoCount['eixo4']; ?> <span>eventos</span></div>
    </div>
  </div>
</section>

<section id="eventos">
  <div class="section-header">
    <div>
      <div class="section-eyebrow">Calendário <?php echo date('Y'); ?></div>
      <div class="section-title">Eventos em Destaque</div>
    </div>
    <a href="painel_eventos.php" class="section-link">Ver todos ›</a>
  </div>
  
  <div class="eventos-grid">
    <?php if (empty($listaDestaques)): ?>
        <div style="color: var(--cinza-med); font-size: 14px;">Nenhum evento em destaque no momento.</div>
    <?php else: ?>
        <?php foreach ($listaDestaques as $evento): 
            $dataEv = !empty($evento['data_realizacao']) ? date('d/m/Y', strtotime($evento['data_realizacao'])) : 'A definir';
            
            // Define a cor da tag de status dinamicamente
            $classeStatus = 'tag-planejar';
            if ($evento['status'] === 'Realizado') $classeStatus = 'tag-realizado';
            if ($evento['status'] === 'Planejado') $classeStatus = 'tag-planejado';
            if ($evento['status'] === 'Em Andamento') $classeStatus = 'tag-andamento';
        ?>
        <div class="evento-card">
          <div class="evento-card-top"></div>
          <div class="evento-card-body">
            <div class="evento-tags">
              <span class="tag tag-eixo"><?php echo htmlspecialchars($evento['eixo'] ?? 'Sem Eixo'); ?></span>
              <span class="tag <?php echo $classeStatus; ?>"><?php echo htmlspecialchars($evento['status'] ?? '-'); ?></span>
            </div>
            <h3><?php echo htmlspecialchars($evento['atividade']); ?></h3>
            <p><?php echo htmlspecialchars($evento['objetivo'] ?? 'Sem descrição detalhada.'); ?></p>
          </div>
          <div class="evento-card-footer">
            <span class="evento-data">
              <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
              <?php echo $dataEv; ?>
            </span>
            <span class="evento-publico"><?php echo htmlspecialchars($evento['publico'] ?? 'Geral'); ?></span>
          </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
    </div>
</section>

<section class="cinebib-bg" id="cinebiblioteca">
  <div class="section-header">
    <div>
      <div class="section-eyebrow" style="color:rgba(255,255,255,.5)">Sessões Cadastradas</div>
      <div class="section-title" style="color:#fff">Cinebiblioteca</div>
    </div>
    <a href="painel_eventos.php" class="section-link" style="color:rgba(255,255,255,.6)">Ver todas no painel ›</a>
  </div>
  
  <div class="cinebib-grid">
    <?php if (count($listaCine) === 0): ?>
        <div style="color: rgba(255,255,255,0.6); padding: 20px; font-size: 14px;">
            Nenhuma sessão cadastrada para este eixo no momento.
        </div>
    <?php else: ?>
        <?php foreach ($listaCine as $index => $cine): 
            $num = str_pad($index + 1, 2, '0', STR_PAD_LEFT);
            $dataCine = !empty($cine['data_realizacao']) ? date('d/m/Y', strtotime($cine['data_realizacao'])) : 'Data a definir';
        ?>
        <div class="cine-card">
          <div class="cine-num"><?php echo $num; ?></div>
          <div class="cine-info">
            <div class="cine-data"><?php echo $dataCine; ?> · Ação Cultural</div>
            <div class="cine-title"><?php echo htmlspecialchars($cine['atividade']); ?></div>
            <div class="cine-desc"><?php echo htmlspecialchars($cine['objetivo'] ?? 'Sem descrição detalhada.'); ?></div>
          </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
  </div>
</section>

<footer>
  <div class="footer-grid">
    <div class="footer-brand">
      <div class="footer-logo-text">Firjan</div>
      <p>SIBRAB-Firjan/SENAI - Sistema Inteligente de Registro de Atividades da Biblioteca.<br>Desenvolvido como projeto acadêmico Full Stack— Firjan SENAI 2026.</p>
    </div>
    <div>
      <h4>Navegação</h4>
      <ul>
        <li><a href="#eixos">Eixos Temáticos</a></li>
        <li><a href="#eventos">Eventos</a></li>
        <li><a href="#cinebiblioteca">Cinebiblioteca</a></li>
        <li><a href="#dashboard">Painel de Status</a></li>
      </ul>
    </div>
    <div>
      <h4>Sistema Firjan</h4>
      <ul>
        <li><a href="https://firjan.com.br" target="_blank">Portal Firjan</a></li>
        <li><a href="https://firjansenai.com.br" target="_blank">Firjan SENAI</a></li>
        <li><a href="https://firjan.com.br/sesi" target="_blank">Firjan SESI</a></li>
        <li><a href="https://firjan.com.br/iel" target="_blank">Firjan IEL</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <span>© 2026 Firjan SENAI — Biblioteca SAPUCAÍ. Todos os direitos reservados.</span>
    <div>
      <a href="#">Termos de Uso</a>
      <a href="#">Privacidade</a>
    </div>
  </div>
</footer>

</body>
</html>