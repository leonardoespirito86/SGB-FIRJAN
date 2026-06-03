<?php
session_start();
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header("Location: index.html");
    exit;
}

$nivelAcesso = $_SESSION['user_nivel'] ?? 'Operador';

// ====================================================================
// 1. PRIMEIRO: CONEXÃO COM O BANCO
// ====================================================================
include('conexao.php');

// ====================================================================
// 2. SEGUNDO: AUTOMAÇÃO DE LIMPEZA (Deve rodar antes dos alertas!)
// ====================================================================
$sqlAutomacao = "UPDATE evento 
                 SET id_status = 4 
                 WHERE data_realizacao < CURDATE() 
                 AND id_status != 4 
                 AND data_realizacao IS NOT NULL";
$conexao->query($sqlAutomacao);

// ====================================================================
// 3. TERCEIRO: CENTRAL DE NOTIFICAÇÕES (Agora pega os dados limpos)
// ====================================================================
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
// ====================================================================
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <script>
    // Passamos o nível do PHP para uma constante global no JavaScript
    const nivelAcessoUsuario = "<?php echo $nivelAcesso; ?>";
</script>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="estilos/style.css?v=<?php echo time(); ?>">
<script src="scripts/script.js?v=<?php echo time(); ?>"></script>

<title>Biblioteca SENAI SAPUCAÍ — Sistema de Gestão de Eventos</title>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;800&family=Barlow:wght@300;400;500;600&display=swap" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<style>
  /* ====================================================================
     OVERRIDE ABSOLUTO DE RESPONSIVIDADE (MOBILE) - IGNORA O STYLE.CSS
     ==================================================================== */
  @media (max-width: 768px) {
    /* 1. Arruma os Filtros */
    .filtros-barra {
      flex-direction: column !important;
      align-items: stretch !important;
      padding: 16px !important;
      height: auto !important;
    }
    .filtro-item, .btn-limpar-filtros {
      width: 100% !important;
      min-width: 100% !important;
    }

    /* 2. Destrói o limite de largura e força os Cards */
    #conteudo-relatorio, .table-wrapper {
      padding: 10px !important;
      max-width: 100% !important;
      border: none !important;
      background: transparent !important;
      box-shadow: none !important;
    }
    
    .table-wrapper table {
      display: block !important;
      width: 100% !important;
      min-width: 0 !important; /* MATA A BARRA DE ROLAGEM HORIZONTAL */
    }
    
    .table-wrapper thead {
      display: none !important; /* Esconde o topo da tabela */
    }
    
    .table-wrapper tbody, .table-wrapper tr {
      display: block !important;
      width: 100% !important;
    }
    
    .table-wrapper tr {
      background: #fff !important;
      border: 1px solid #E0E0E0 !important;
      border-radius: 8px !important;
      margin-bottom: 16px !important;
      padding: 16px !important;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1) !important;
    }
    
    .table-wrapper td {
      display: flex !important;
      justify-content: space-between !important;
      align-items: center !important;
      padding: 10px 0 !important;
      border-bottom: 1px dashed #E0E0E0 !important;
      text-align: right !important;
      font-size: 13px !important;
      word-break: break-word !important;
    }
    
    .table-wrapper td:last-child {
      border-bottom: none !important;
      padding-top: 12px !important;
      justify-content: flex-end !important;
    }
    
    /* Puxa o data-label do Javascript para o lado esquerdo */
    .table-wrapper td::before {
      content: attr(data-label) !important;
      font-weight: bold !important;
      color: #5A5A5A !important;
      text-align: left !important;
      flex-shrink: 0 !important;
      margin-right: 15px !important;
    }
  }


  .modal-overlay {
      position: fixed; top: 0; left: 0; width: 100%; height: 100%;
      background: rgba(0, 0, 0, 0.6); display: none; justify-content: center;
      align-items: center; z-index: 9999; backdrop-filter: blur(4px);
  }
  .modal-overlay.mostrar { 
    display: flex !important;
    opacity: 1 !important;
    pointer-events: all !important; 
  }
  .modal-card {
      background: #ffffff; border-radius: 12px; width: 550px; max-width: 90%;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3); overflow: hidden;
  }
  .modal-card-perigo { border-top: 5px solid #C62828; }
  .modal-header { padding: 16px 24px; background: #F4F4F4; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #E0E0E0; }
  .modal-header h2 { font-size: 1.2rem; color: #1A1A1A; margin: 0;}
  .modal-fechar { background: none; border: none; font-size: 1.5rem; cursor: pointer; color: #5A5A5A; }
  .modal-body { padding: 24px; }
  .modal-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
  .modal-field { display: flex; flex-direction: column; gap: 6px; }
  .modal-field label { font-size: 13px; font-weight: 600; color: #5A5A5A; }
  .modal-field input, .modal-field select { padding: 10px; border: 1px solid #E0E0E0; border-radius: 6px; font-size: 14px; width: 100%; box-sizing: border-box;}
  .modal-footer { padding: 16px 24px; background: #F4F4F4; display: flex; justify-content: flex-end; gap: 12px; border-top: 1px solid #E0E0E0; }
  .alerta-exclusao { display: flex; gap: 16px; align-items: center;}
  .alerta-exclusao-texto p { margin-bottom: 8px; color: #1A1A1A;}
  .alerta-exclusao-texto span { font-size: 13px; color: #5A5A5A;}
  .btn-modal-cancelar { padding: 10px 16px; background: #fff; border: 1px solid #ccc; border-radius: 6px; cursor: pointer; font-family: 'Barlow', sans-serif;}
  .btn-modal-salvar { padding: 10px 16px; background: #0047BB; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-family: 'Barlow', sans-serif;}
  .btn-modal-excluir { padding: 10px 16px; background: #C62828; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-family: 'Barlow', sans-serif;}
</style>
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
      <span>Sistema de Gestão de Biblioteca</span>
    </div>
  </a>

  <div class="header-right">
    <div class="header-search">
      <div class="search-box">
        <input type="text" id="inputPesquisa" placeholder="O que você procura?" oninput="carregarEventos()">
        <button>
          <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
          </svg>
        </button>
      </div>    
    </div>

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
    
    <?php if ($nivelAcesso === 'Administrador'): ?>
        <a href="biblioteca_firjan.php">Início</a>    
        <div class="nav-sep"></div> 
        
        <button type="button" class="nav-btn-export" onclick="gerarRelatorioPDF()">
          <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
            <polyline points="7 10 12 15 17 10"/>
            <line x1="12" y1="15" x2="12" y2="3"/>
          </svg>
          Exportar PDF
        </button>   
    <?php endif; ?>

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
    
    <?php if ($nivelAcesso === 'Administrador'): ?>
        <a href="cadastro_evento.php" class="nav-btn-new">+ Cadastrar Evento</a>
    <?php endif; ?>
    
  </div>
</nav>

<section class="dash-bg" id="dashboard">  
  <div class="table-wrapper">
    <!-- filtros -->
    <div class="filtros-barra" data-html2canvas-ignore>
      <div class="filtro-item">
        <label for="filtroData">Data Específica:</label>
        <input type="date" id="filtroData" onchange="carregarEventos()">
      </div>
      
      <div class="filtro-item">
        <label for="filtroEixo">Eixo Temático:</label>
        <select id="filtroEixo" onchange="carregarEventos()">
          <option value="">Todos os Eixos</option>
        </select>
      </div>
      
      <div class="filtro-item">
        <label for="filtroStatus">Status:</label>
        <select id="filtroStatus" onchange="carregarEventos()">
          <option value="">Todos os Status</option>
        </select>
      </div>
      
      <button type="button" class="btn-limpar-filtros" onclick="limparFiltrosTabela()">
        Limpar Filtros
      </button>
    <!-- </div>fim filtros -->
    <div class="main-wrapper" id="conteudo-relatorio">
        <table>
            <thead>
                <tr>
                    <th>Atividade</th>
                    <th>Eixo</th>
                    <th>Periodicidade</th>
                    <th>Data</th>
                    <th>Público</th>
                    <th>Observações</th>
                    <th>Status</th>                     

                    <th style="width: 100px; text-align: center;" data-html2canvas-ignore>
                        <?php echo ($nivelAcesso === 'Administrador') ? 'Controle' : 'Inscrição'; ?>
                    </th>                    
                </tr>
            </thead>
            <tbody id="tabela-eventos-body"></tbody>
        </table>
    </div>
</div>
</section>

<footer>
  <div class="footer-grid">
    <div class="footer-brand">
      <div class="footer-logo-text">Firjan</div>
      <p>SGB-Firjan/SENAI - Sistema Inteligente de Registro de Atividades da Biblioteca.<br>Desenvolvido como projeto acadêmico Full Stack— Firjan SENAI 2026.</p>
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
<!-- modal editar, excluir eventos -->
<div id="modalEditar" class="modal-overlay" data-html2canvas-ignore>
  <div class="modal-card">
    <div class="modal-header">
      <h2>Editar Atividade</h2>
      <button class="modal-fechar" onclick="fecharModal('modalEditar')">&times;</button>
    </div>
    <div class="modal-body">
      <form id="formEditarAtividade">
        <input type="hidden" id="editIdEvento"> 
        <div class="modal-grid">
          <div class="modal-field" style="grid-column: span 2;">
            <label for="editNome">Nome da Atividade</label>
            <input type="text" id="editNome" required>
          </div>
          <div class="modal-field" style="grid-column: span 2;">
            <label for="editObs">Observações</label>
            <textarea id="editObs" rows="3" style="resize: vertical; padding: 10px; border: 1px solid #E0E0E0; border-radius: 6px; font-family: 'Barlow', sans-serif; font-size: 14px;"></textarea>
          </div>
          <div class="modal-field">
            <label for="editEixo">Eixo</label>
            <select id="editEixo" required><option value="">Selecione...</option></select>
          </div>
          <div class="modal-field">
            <label for="editPeriodo">Periodicidade</label>
            <select id="editPeriodo" required><option value="">Selecione...</option></select>
          </div>
          <div class="modal-field">
            <label for="editPublico">Público-Alvo</label>
            <select id="editPublico" required><option value="">Selecione...</option></select>
          </div>
          <div class="modal-field">
            <label for="editStatus">Status</label>
            <select id="editStatus" required><option value="">Selecione...</option></select>
          </div>
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn-modal-cancelar" onclick="fecharModal('modalEditar')">Cancelar</button>
      <button type="button" class="btn-modal-salvar" onclick="salvarEdicao()">Salvar Alterações</button>
    </div>
  </div>
</div>

<div id="modalExcluir" class="modal-overlay" data-html2canvas-ignore>
  <div class="modal-card modal-card-perigo">
    <div class="modal-header">
      <h2>Excluir Atividade</h2>
      <button class="modal-fechar" onclick="fecharModal('modalExcluir')">&times;</button>
    </div>
    <div class="modal-body">
      <div class="alerta-exclusao">
        <div class="alerta-exclusao-icone">
          <svg width="24" height="24" fill="none" stroke="#C62828" stroke-width="2" viewBox="0 0 24 24">
            <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
            <line x1="12" y1="9" x2="12" y2="13"></line>
            <line x1="12" y1="17" x2="12.01" y2="17"></line>
          </svg>
        </div>
        <div class="alerta-exclusao-texto">
          <p>Você tem certeza que deseja excluir a atividade <strong id="nomeAtividadeExcluir"></strong>?</p>
          <span>Esta ação é permanente e não poderá ser desfeita no sistema da biblioteca.</span>
        </div>
      </div>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn-modal-cancelar" onclick="fecharModal('modalExcluir')">Voltar</button>
      <button type="button" class="btn-modal-excluir" onclick="confirmarExclusao()">Sim, Excluir</button>
    </div>
  </div>
</div>
<!-- termino modal editar, excluir eventos -->
<!-- inicio modal inscrição -->
 <div id="modalInscricao" class="modal-overlay" data-html2canvas-ignore>
  <div class="modal-card" style="border-top: 5px solid #0057D9;">
    <div class="modal-header">
      <h2>Solicitar Inscrição</h2>
      <button class="modal-fechar" onclick="fecharModal('modalInscricao')">&times;</button>
    </div>
    <div class="modal-body">
      <p style="font-size: 13.5px; color: var(--cinza-med); margin-bottom: 20px;">
        Confirme seus dados abaixo para solicitar a participação no evento: <br>
        <strong id="nomeAtividadeInscricao" style="color: var(--azul-esc);"></strong>
      </p>
      
      <form id="formInscricao" onsubmit="event.preventDefault(); confirmarInscricao();">
        <input type="hidden" id="idEventoInscricao" name="id_evento">
        
        <div class="modal-grid">
          <div class="modal-field" style="grid-column: span 2;">
            <label for="insNome">Nome Completo</label>
            <input type="text" id="insNome" name="nome" value="<?php echo $_SESSION['user_nome'] . ' ' . $_SESSION['user_sobrenome']; ?>" required>
          </div>
          
          <div class="modal-field">
            <label for="insMatricula">Matrícula ou CPF</label>
            <input type="text" id="insMatricula" name="matricula_cpf" value="<?php echo $_SESSION['user_id']; ?>" required>
          </div>
          
          <div class="modal-field">
            <label for="insVinculo">Tipo de Vínculo</label>
            <select id="insVinculo" name="tipo_vinculo" required>
              <option value="" disabled selected>Selecione...</option>
              <option value="Aluno">Aluno</option>
              <option value="Funcionário" <?php echo ($_SESSION['tipo_conta'] === 'funcionario') ? 'selected' : ''; ?>>Funcionário</option>
              <option value="Comunidade Externa">Comunidade Externa</option>
            </select>
          </div>
          
          <div class="modal-field" style="grid-column: span 2;">
            <label for="insContato">E-mail ou Telefone de Contato</label>
            <input type="text" id="insContato" name="contato" placeholder="Para receber o status da inscrição" required>
          </div>
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn-modal-cancelar" onclick="fecharModal('modalInscricao')">Cancelar</button>
      <button type="submit" form="formInscricao" class="btn-modal-salvar">Enviar Solicitação</button>
    </div>
  </div>
</div>
<!-- termino modal inscrição -->
 <!-- inicio modal QR code -->
 <div id="modalQrCode" class="modal-overlay" data-html2canvas-ignore>
  <div class="modal-card" style="border-top: 5px solid #00AEEF; text-align: center;">
    <div class="modal-header">
      <h2>Credencial do Evento</h2>
      <button class="modal-fechar" onclick="fecharModal('modalQrCode')">&times;</button>
    </div>
    <div class="modal-body" style="display: flex; flex-direction: column; align-items: center; gap: 15px;">
      <span style="background: #E8F5E9; color: #2E7D32; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 12px; text-transform: uppercase;">Autenticação Liberada</span>
      
      <h3 id="qrTitulo" style="color: #1A1A1A; font-family: 'Barlow Condensed', sans-serif; font-size: 22px;">Nome do Evento</h3>
      
      <div style="background: #fff; padding: 15px; border: 1px solid #E0E0E0; border-radius: 12px; display: inline-block;">
        <img id="qrImagem" src="" alt="QR Code de Presença" style="width: 200px; height: 200px;">
      </div>
      
      <p style="font-size: 12.5px; color: #5A5A5A; margin-top: 5px;">Escaneie este código na entrada da biblioteca ou no auditório para validar a sua presença nesta ação cultural.</p>
    </div>
  </div>
</div>
<!-- termino modal QR code -->
</body>
</html>