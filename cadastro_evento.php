<?php
// cadastro_evento.php
session_start();

// 1. VERIFICAÇÃO DE SEGURANÇA
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header("Location: index.html");
    exit;
}

// 2. INCLUSÃO DA SUA CONEXÃO
require_once 'conexao.php';

// 3. CONSULTAS CORRIGIDAS COM A VARIÁVEL $conexao
$queryEixos           = $conexao->query("SELECT id_eixo, descricao FROM eixo ORDER BY descricao ASC");
$queryPublicos        = $conexao->query("SELECT id_publico_alvo, descricao FROM publico_alvo ORDER BY descricao ASC");
$queryPeriodicidades  = $conexao->query("SELECT id_periodicidade, descricao FROM periodicidade ORDER BY id_periodicidade ASC");
$queryStatus          = $conexao->query("SELECT id_status, descricao FROM status_evento ORDER BY id_status ASC");
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="scripts/script.js"></script>
<title>Cadastro de Evento — Biblioteca SENAI SAPUCAÍ</title>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;800&family=Barlow:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --azul:        #0047BB;
    --azul-esc:    #003087;
    --azul-medio:  #0057D9;
    --azul-claro:  #E8F0FB;
    --azul-hover:  #D0E3FF;
    --branco:      #FFFFFF;
    --cinza-claro: #F4F4F4;
    --cinza-linha: #E0E0E0;
    --cinza-med:   #5A5A5A;
    --cinza-esc:   #1A1A1A;
    --texto:       #2C2C2C;
    --verde:       #2E7D32;
    --verde-claro: #E8F5E9;
    --erro:        #C62828;
    --erro-claro:  #FFEBEE;
    --radius:      6px;
    --sombra:      0 2px 12px rgba(0,71,187,0.09);
  }

  /* ── MODO ESCURO (DARK MODE) ── */
body.dark-mode {
  --branco:       #121212;
  --cinza-claro:  #1E1E1E;
  --cinza-linha:  #333333;
  --cinza-esc:    #F4F4F4;
  --texto:        #E0E0E0;
  --cinza-med:    #A0A0A0;
  --sombra:       0 4px 24px rgba(0,0,0,0.4);
  --sombra-card:  0 2px 12px rgba(0,0,0,0.3);
  --azul-claro:   #0B1B36; /* Tom escuro para tags e fundos secundários */
}

/* Estilo do botão de toggle na Navbar */
.btn-dark-mode {
  background: transparent;
  border: none;
  color: rgba(255, 255, 255, 0.85);
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 8px;
  margin-left: 10px;
  border-radius: 50%;
  transition: background 0.2s, color 0.2s, transform 0.2s;
}

.btn-dark-mode:hover {
  background: rgba(255, 255, 255, 0.12);
  color: var(--branco);
  transform: scale(1.05);
}

/* ── CORREÇÃO DO RODAPÉ NO MODO ESCURO ── */
body.dark-mode footer {
  background: #0A0A0A; /* Garante que o fundo do rodapé fique bem escuro */
  color: var(--cinza-med); /* Texto normal acinzentado */
  border-top: 1px solid var(--cinza-linha); /* Dá um acabamento premium */
}

body.dark-mode footer h4,
body.dark-mode .footer-logo-text {
  color: var(--texto); /* Títulos com a cor de texto clara do modo escuro */
}

body.dark-mode footer ul a,
body.dark-mode .footer-bottom a {
  color: var(--cinza-med); 
}

body.dark-mode footer ul a:hover,
body.dark-mode .footer-bottom a:hover {
  color: var(--texto); /* Fica mais claro ao passar o mouse */
}
/* ── FIM MODO ESCURO (DARK MODE) ── */

  html { scroll-behavior: smooth; }
  body {
    font-family: 'Barlow', sans-serif;
    color: var(--texto);
    background: var(--cinza-claro);
    overflow-x: hidden;
    min-height: 100vh;
  }

  /* ── TOPBAR ── */
  .topbar {
    background: var(--branco);
    border-bottom: 1px solid var(--cinza-linha);
    padding: 7px 40px;
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 20px;
    font-size: 12.5px;
    color: var(--cinza-med);
  }
  .topbar a { color: var(--cinza-med); text-decoration: none; transition: color .2s; }
  .topbar a:hover { color: var(--azul); }
  .topbar-sep { color: var(--cinza-linha); }

  /* ── HEADER LOGO ── */
  .header-logo {
    background: var(--branco);
    padding: 14px 40px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 1px solid var(--cinza-linha);
  }
  .logo-wrap {
    display: flex; align-items: center;
    gap: 14px; text-decoration: none;
  }
  .logo-firjan {
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 800; font-size: 36px;
    color: var(--azul-esc); letter-spacing: -.02em; line-height: 1;
  }
  .logo-linhas { display: flex; flex-direction: column; gap: 4px; }
  .logo-linhas span {
    display: block; height: 4px;
    border-radius: 2px; background: var(--azul);
  }
  .logo-linhas span:nth-child(1) { width: 32px; }
  .logo-linhas span:nth-child(2) { width: 24px; }
  .logo-linhas span:nth-child(3) { width: 16px; }
  .logo-sub {
    display: flex; flex-direction: column; line-height: 1.2;
    padding-left: 14px;
    border-left: 2px solid var(--cinza-linha);
    margin-left: 4px;
  }
  .logo-sub span:first-child {
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700; font-size: 15px;
    color: var(--azul-esc); letter-spacing: .04em; text-transform: uppercase;
  }
  .logo-sub span:last-child {
    font-size: 11px; color: var(--cinza-med); font-weight: 500;
  }
  .header-right { display: flex; align-items: center; gap: 10px; }

  /* ── NAVBAR ── */
  nav {
    position: sticky; top: 0; z-index: 100;
    background: var(--azul); height: 64px;
    display: flex; align-items: center;
    padding: 0 40px;
    box-shadow: 0 3px 16px rgba(0,48,135,.25);
  }
  .nav-links { display: flex; align-items: center; gap: 2px; flex: 1; }
  .nav-links a {
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 600; font-size: 15px;
    letter-spacing: .05em; text-transform: uppercase;
    color: rgba(255,255,255,.85); text-decoration: none;
    padding: 10px 18px; border-radius: var(--radius);
    transition: background .2s, color .2s; white-space: nowrap;
  }
  .nav-links a:hover { background: rgba(255,255,255,.12); color: var(--branco); }
  .nav-links a.active { background: rgba(255,255,255,.18); color: var(--branco); }
  .nav-sep { width: 1px; height: 22px; background: rgba(255,255,255,.2); margin: 0 8px; }

  /* ── BREADCRUMB ── */
  .breadcrumb {
    background: var(--branco);
    border-bottom: 1px solid var(--cinza-linha);
    padding: 12px 40px;
    display: flex; align-items: center; gap: 8px;
    font-size: 13px; color: var(--cinza-med);
  }
  .breadcrumb a { color: var(--azul); text-decoration: none; }
  .breadcrumb a:hover { text-decoration: underline; }
  .breadcrumb-sep { color: var(--cinza-linha); font-size: 16px; }
  .breadcrumb-current { color: var(--cinza-esc); font-weight: 500; }

  /* ── PAGE HEADER ── */
  .page-header {
    background: var(--azul-esc);
    padding: 36px 40px;
    display: flex; align-items: center;
    justify-content: space-between;
    position: relative; overflow: hidden;
  }
  .page-header-pattern {
    position: absolute; inset: 0;
    background-image: repeating-linear-gradient(
      -55deg, transparent, transparent 36px,
      rgba(255,255,255,.03) 36px, rgba(255,255,255,.03) 37px
    );
  }
  .page-header-content { position: relative; }
  .page-header-eyebrow {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 11px; font-weight: 700;
    letter-spacing: .18em; text-transform: uppercase;
    color: rgba(255,255,255,.5); margin-bottom: 6px;
    display: flex; align-items: center; gap: 8px;
  }
  .page-header-eyebrow::before {
    content: ''; display: block;
    width: 20px; height: 2px;
    background: rgba(255,255,255,.3);
  }
  .page-header h1 {
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 800; font-size: 32px;
    color: var(--branco); line-height: 1.1;
  }

  /* ── LAYOUT PRINCIPAL ── */
  .main-wrapper {
    max-width: 850px;
    margin: 36px auto;
    padding: 0 40px 60px;
    display: flex;
    flex-direction: column;
    gap: 24px;
  }
  .form-main { width: 100%; }

  /* ── CARDS DO FORMULÁRIO ── */
  .form-card {
    background: var(--branco);
    border-radius: var(--radius);
    border: 1px solid var(--cinza-linha);
    box-shadow: var(--sombra);
    overflow: hidden;
    margin-bottom: 20px;
  }
  .card-header {
    padding: 18px 28px;
    border-bottom: 1px solid var(--cinza-linha);
    display: flex; align-items: center; gap: 12px;
    background: var(--branco);
  }
  .card-header h2 {
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700; font-size: 17px;
    color: var(--cinza-esc); letter-spacing: .02em;
  }
  .card-body { padding: 28px; }

  /* ── GRID E CAMPOS ── */
  .fields-grid { display: grid; gap: 20px; }
  .fields-grid-2 { grid-template-columns: 1fr 1fr; }
  .field-full { grid-column: 1 / -1; }
  .field { display: flex; flex-direction: column; gap: 6px; }
  .field label {
    font-size: 12.5px; font-weight: 600;
    color: var(--cinza-esc); letter-spacing: .02em;
  }
  .field label .required { color: var(--azul); font-size: 14px; line-height: 1; }
  .field input, .field select, .field textarea {
    font-family: 'Barlow', sans-serif;
    font-size: 14px; color: var(--texto);
    background: var(--branco);
    border: 1.5px solid var(--cinza-linha);
    border-radius: var(--radius);
    padding: 10px 14px; width: 100%; outline: none;
  }
  .field input:focus, .field select:focus, .field textarea:focus {
    border-color: var(--azul);
    box-shadow: 0 0 0 3px rgba(0,71,187,.1);
  }
  .field textarea { resize: vertical; min-height: 100px; }

  /* ── RADIOS ── */
  .radio-group { display: flex; flex-wrap: wrap; gap: 10px; }
  .radio-item {
    display: flex; align-items: center; gap: 8px;
    background: var(--cinza-claro); border: 1.5px solid var(--cinza-linha);
    border-radius: var(--radius); padding: 9px 16px;
    cursor: pointer; font-size: 13.5px; font-weight: 500;
  }
  .radio-item input { display: none; }
  .radio-item:hover { border-color: var(--azul); background: var(--azul-claro); }
  .radio-item.selected { border-color: var(--azul); background: var(--azul-claro); color: var(--azul-esc); }
  .radio-dot {
    width: 16px; height: 16px; border-radius: 50%;
    border: 2px solid var(--cinza-linha); display: flex; align-items: center; justify-content: center;
  }
  .radio-item.selected .radio-dot {
    border-color: var(--azul); background: var(--azul);
    box-shadow: inset 0 0 0 3px var(--branco);
  }

  .btn-salvar {
    background:var(--azul); 
    color:var(--branco); 
    padding:10px 26px; 
    font-size:15px; 
    display: flex; 
    align-items: center; 
    gap: 6px; 
    border-radius: 5px;
  }

  .btn-salvar:hover{
    background-color: var(--branco);
    color: var(--azul-esc);
    cursor: pointer; 
  }

  /* ── SIDEBAR E OUTROS ── */
  .sidebar { 
    display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-top: 10px; 
  }
  .side-card {
    background: var(--branco); border-radius: var(--radius);
    border: 1px solid var(--cinza-linha); box-shadow: var(--sombra);
  }
  .side-card-header {
    padding: 14px 20px; background: var(--azul-esc); color: var(--branco);
    display: flex; align-items: center; gap: 8px;
  }
  .side-card-header h3 {
    font-family: 'Barlow Condensed', sans-serif; font-size: 14px; text-transform: uppercase;
  }
  .side-card-body { padding: 20px; }
  .resumo-item { display: flex; flex-direction: column; gap: 2px; padding: 10px 0; border-bottom: 1px solid var(--cinza-linha); font-size: 13px; }
  .resumo-label { font-size: 10px; font-weight: 700; text-transform: uppercase; color: var(--cinza-med); }
  .resumo-valor { color: var(--cinza-esc); font-weight: 500; }
  .status-legenda { display: flex; flex-direction: column; gap: 8px; }
  .status-item { display: flex; align-items: center; gap: 10px; font-size: 12.5px; }
  .status-dot { width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0; }
  .alert { display: flex; gap: 12px; padding: 14px 18px; border-radius: var(--radius); border: 1px solid; margin-bottom: 20px; font-size: 13.5px; }
  .alert-info { background: var(--azul-claro); border-color: #90B4F0; color: var(--azul-esc); }
  footer { background: var(--azul-esc); color: rgba(255,255,255,.45); padding: 24px 40px; display: flex; justify-content: space-between; font-size: 12px; }
  .acao-btn { display: flex; align-items: center; gap: 10px; padding: 11px 14px; border-radius: var(--radius); border: 1.5px solid var(--cinza-linha); background: var(--cinza-claro); font-family: 'Barlow', sans-serif; font-size: 13px; font-weight: 500; cursor: pointer; transition: .2s; }
  .acao-btn:hover { border-color: var(--azul); background: var(--azul-claro); color: var(--azul-esc); }
  @keyframes fadeUp { from { opacity:0; transform:translateY(16px); } to { opacity:1; transform:translateY(0); } }
  .main-wrapper { animation: fadeUp .5s ease both; }
</style>
</head>
<body>

<div class="header-logo">
  <a href="biblioteca_firjan.php" class="logo-wrap">
    <div class="logo-firjan">Firjan</div>
    <div class="logo-linhas"><span></span><span></span><span></span></div>
    <div class="logo-sub">
      <span>SGB-Firjan/SENAI</span>
      <span>Sistema de Gestão de Biblioteca</span>
    </div>
  </a>
</div>

<nav>
  <div class="nav-links">
    <a href="biblioteca_firjan.php">Início</a>
    <a href="#" class="active">Eventos</a>
    <a href="painel_eventos.php">Painel</a>    
  </div>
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
</nav>

<div class="breadcrumb">
  <a href="biblioteca_firjan.php">Início</a>
  <span class="breadcrumb-sep">›</span>
  <span class="breadcrumb-current">Cadastrar Novo Evento</span>
</div>

<div class="page-header">
  <div class="page-header-pattern"></div>
  <div class="page-header-content">
    <div class="page-header-eyebrow">Gestão de Eventos</div>
    <h1>Cadastrar Novo Evento</h1>
  </div>  
</div>

<div class="main-wrapper">

  <form id="formEvento" class="form-main">

    <div class="alert alert-info">
      <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
      </svg>
      <span>Campos marcados com <strong>*</strong> são obrigatórios. O evento ficará com status <strong>A Planejar</strong> até que uma data de realização seja definida.</span>
    </div>

    <div class="form-card">
      <div class="card-header">
        <div class="card-header-text">
          <h2>Identificação do Evento</h2>
        </div>
      </div>
      <div class="card-body">
        <div class="fields-grid">
          <div class="field field-full">
            <label>Nome da Atividade <span class="required">*</span></label>
            <input type="text" id="nomeAtividade" name="atividade" placeholder="Ex: Mural Digital — Mês do Livro Infantil" maxlength="200" required>
          </div>

          <div class="field field-full">
            <label>Objetivo <span class="required">*</span></label>
            <textarea id="objetivo" name="objetivo" placeholder="Descreva o objetivo principal..." maxlength="500"></textarea>
          </div>

          <div class="field field-full">
            <label>Observações</label>
            <textarea id="observacoes" name="observacoes" placeholder="Informações complementares..." maxlength="800"></textarea>
          </div>
        </div>
      </div>
    </div>

    <div class="form-card">
      <div class="card-header">
        <div class="card-header-text">
          <h2>Classificação</h2>
        </div>
      </div>
      <div class="card-body">
        <div class="fields-grid fields-grid-2">
          
          <div class="field">
            <label>Eixo Temático <span class="required">*</span></label>
            <select id="eixo" name="id_eixo" required>
              <option value="" disabled selected>Selecione o eixo...</option>
              <?php while($eixo = $queryEixos->fetch_assoc()): ?>
                <option value="<?php echo $eixo['id_eixo']; ?>">
                    <?php echo htmlspecialchars($eixo['descricao']); ?>
                </option>
              <?php endwhile; ?>
            </select>
          </div>

          <div class="field">
            <label>Público-Alvo <span class="required">*</span></label>
            <select id="publicoAlvo" name="id_publico_alvo" required>
              <option value="" disabled selected>Selecione o público...</option>
              <?php while($publico = $queryPublicos->fetch_assoc()): ?>
                <option value="<?php echo $publico['id_publico_alvo']; ?>">
                    <?php echo htmlspecialchars($publico['descricao']); ?>
                </option>
              <?php endwhile; ?>
            </select>
          </div>
          
        </div>
      </div>
    </div>

    <div class="form-card">
      <div class="card-header">
        <div class="card-header-text">
          <h2>Periodicidade</h2>
        </div>
      </div>
      <div class="card-body">
        <div class="field">
          <label>Frequência de Realização <span class="required">*</span></label>
          
          <div class="radio-group" id="periodicidadeGroup">
            <?php while($per = $queryPeriodicidades->fetch_assoc()): ?>
              <label class="radio-item" onclick="selecionarRadio(this,'id_periodicidade','<?php echo $per['id_periodicidade']; ?>')">
                <input type="radio" name="id_periodicidade" value="<?php echo $per['id_periodicidade']; ?>"> 
                <div class="radio-dot"></div> <?php echo htmlspecialchars($per['descricao']); ?>
              </label>
            <?php endwhile; ?>
          </div>
          
        </div>
      </div>
    </div>

    <div class="form-card">
      <div class="card-header">
        <div class="card-header-text">
          <h2>Data e Status</h2>
        </div>
      </div>
      <div class="card-body">
        <div class="fields-grid fields-grid-2">
          <div class="field">
            <label>Data de Realização</label>
            <input type="date" id="dataRealizacao" name="data_realizacao">
          </div>

          <div class="field">
            <label>Status do Evento <span class="required">*</span></label>
            <select id="status" name="id_status" required>
              <option value="" disabled selected>Selecione o status...</option>
              <?php while($st = $queryStatus->fetch_assoc()): ?>
                <option value="<?php echo $st['id_status']; ?>">
                    <?php echo htmlspecialchars($st['descricao']); ?>
                </option>
              <?php endwhile; ?>
            </select>
          </div>
          
        </div>
      </div>
    </div>

    </form> 
    
    <div class="sidebar">
    <div class="side-card">
      <div class="side-card-header">
        <h3>Resumo do Evento</h3>
      </div>
      <div class="side-card-body">
        <div class="resumo-item"><span class="resumo-label">Nome</span><span class="resumo-valor" id="res-nome"><span class="resumo-vazio">Não informado</span></span></div>
        <div class="resumo-item"><span class="resumo-label">Eixo Temático</span><span class="resumo-valor" id="res-eixo"><span class="resumo-vazio">Não selecionado</span></span></div>
      </div>
    </div>

    <div class="side-card">
      <div class="side-card-header">
        <h3>Legenda de Status</h3>
      </div>
      <div class="side-card-body">
         <div class="status-legenda">
          <div class="status-item"><div class="status-dot" style="background:#4A148C"></div> <span><strong>A Planejar</strong></span></div>
          <div class="status-item"><div class="status-dot" style="background:#1565C0"></div> <span><strong>Planejado</strong></span></div>
          <div class="status-item"><div class="status-dot" style="background:#E65100"></div> <span><strong>Em Andamento</strong></span></div>
          <div class="status-item"><div class="status-dot" style="background:#2E7D32"></div> <span><strong>Realizado</strong></span></div>
        </div>
      </div>
    </div>
  </div>

  <div style="display: flex; gap: 12px; justify-content: center; align-items: center; margin: 24px auto 0; width: 100%;">
    <button type="button" class="acao-btn" onclick="limparFormulario()" style="width: auto;">
      Limpar Formulário
    </button>          
    
    <button type="button" class="btn-salvar" onclick="salvarEvento(event)">
      <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
        <polyline points="20 6 9 17 4 12"/>
      </svg>
      Salvar Evento
    </button>
  </div>

</div>
<footer>
  <span>© 2026 Firjan SENAI — Biblioteca SAPUCAÍ. Todos os direitos reservados.</span>
</footer>
</body>
</html>