// ── Seleção de radio ──────────────────────────────────────────────────────
function selecionarRadio(el, grupo, valor) {
  document.querySelectorAll(`[onclick*="'${grupo}'"]`).forEach(r => r.classList.remove('selected'));
  el.classList.add('selected');
  
  // Garante a marcação do input invisível para envio no FormData
  const inputRadio = el.querySelector('input[type="radio"]');
  if (inputRadio) inputRadio.checked = true;

  atualizarResumo();
}

// ── Contador de caracteres ────────────────────────────────────────────────
function contarCaracteres(el, spanId) {
  const elementoSpan = document.getElementById(spanId);
  if (elementoSpan) elementoSpan.textContent = el.value.length;
}

// ── Mapa de valores amigáveis ─────────────────────────────────────────────
const eixoMap = {
  1: 'Competência em Informação',
  2: 'Promoção da Leitura',
  3: 'Ações Culturais e de Convivência',
  4: 'Gestão da Biblioteca'
};
const publicoMap = {
  1: 'Alunos',
  2: 'Público Geral',
  3: 'Equipe da Biblioteca'
};
// Corrigido para sincronizar exatamente com os IDs numéricos do SELECT do seu HTML
const statusMap = {
  1: 'A Planejar',
  2: 'Planejado',
  3: 'Em Andamento',
  4: 'Realizado'
};
const periMap = {
  1: 'Mensal', 2: 'Semanal', 3: 'Anual',
  4: 'Pontual', 5: 'Ao Longo do Ano', 6: 'A Definir'
};

// ── Atualizar resumo lateral ──────────────────────────────────────────────
function atualizarResumo() {
  const nomeAtiv = document.getElementById('nomeAtividade');
  const eixoSel  = document.getElementById('eixo');
  const pubSel   = document.getElementById('publicoAlvo');
  const statSel  = document.getElementById('status');
  const dataInput = document.getElementById('dataRealizacao');

  const nome   = nomeAtiv ? nomeAtiv.value.trim() : '';
  const eixo   = eixoSel ? eixoSel.value : '';
  const pub    = pubSel ? pubSel.value : '';
  const status = statSel ? statSel.value : '';
  const data   = dataInput ? dataInput.value : '';

  set('res-nome',   nome   || null, 'Não informado');
  set('res-eixo',   eixo   ? eixoMap[eixo]   : null, 'Não selecionado');
  set('res-publico',pub    ? publicoMap[pub]  : null, 'Não selecionado');
  set('res-status', status ? statusMap[status]: null, 'Não selecionado');
  set('res-data',   data   ? formatarData(data): null, 'A definir');

  // Proteção contra quebra de script: só executa se o cardCine existir no HTML
  const cardCine = document.getElementById('cardCine');
  if (cardCine) {
    cardCine.style.display = (eixo === '3') ? 'block' : 'none';
  }
}

function set(id, valor, fallback) {
  const el = document.getElementById(id);
  if (!el) return; // Proteção caso o ID do resumo não exista
  if (valor) {
    el.innerHTML = valor;
  } else {
    el.innerHTML = `<span class="resumo-vazio">${fallback}</span>`;
  }
}

function formatarData(iso) {
  if (!iso) return '';
  const [y, m, d] = iso.split('-');
  return `${d}/${m}/${y}`;
}

// ── Limpar formulário ─────────────────────────────────────────────────────
function limparFormulario() {
  const form = document.getElementById('formEvento');
  if (form) form.reset(); // Limpa nativamente todos os inputs do formulário de uma vez

  // Zera contadores de caracteres verificando a existência prévia do elemento
  const contadores = ['contObj', 'contObs', 'contCine'];
  contadores.forEach(id => {
    const el = document.getElementById(id);
    if (el) el.textContent = '0';
  });

  document.querySelectorAll('.radio-item').forEach(r => r.classList.remove('selected'));
  
  const cardCine = document.getElementById('cardCine');
  if (cardCine) cardCine.style.display = 'none';

  atualizarResumo();
}

// ── Salvar evento com Debug de Erros do Servidor ──────────────────────────
function salvarEvento(event) {
  if (event) event.preventDefault();

  const form = document.getElementById('formEvento');
  if (!form) return;
  
  // Validação nativa baseada nos atributos 'required' do seu HTML
  if (!form.checkValidity()) {
      form.reportValidity();
      return;
  }

  const formData = new FormData(form);

  fetch('cadastrarEvento.php', {
      method: 'POST',
      body: formData
  })
  .then(response => {
      if (!response.ok) {
          throw new Error(`Código HTTP ${response.status}: ${response.statusText}`);
      }
      return response.text();
  })
  .then(text => {
      try {
          const data = JSON.parse(text); 
          if (data.success) {
              alert('✓ Sucesso: ' + data.message);
              limparFormulario(); 
          } else {
              alert('⚠️ Erro ao salvar: ' + data.message);
          }
      } catch (e) {
          console.error('Resposta bruta do servidor:', text);
          alert('Erro interno no servidor de Banco de Dados!\n\nO PHP respondeu:\n' + text);
      }
  })
  .catch(error => {
      console.error('Falha de rede ou configuração:', error);
      alert('Falha na requisição: ' + error.message);
  });
}


// Vincular escutas de digitação e seleção assim que a página estiver carregada
document.addEventListener('DOMContentLoaded', () => {
  const inputsMonitored = ['nomeAtividade', 'objetivo', 'observacoes', 'eixo', 'publicoAlvo', 'status', 'dataRealizacao'];
  inputsMonitored.forEach(id => {
    const el = document.getElementById(id);
    if (el) {
      el.addEventListener('input', atualizarResumo);
      el.addEventListener('change', atualizarResumo);
    }
  });
});


// ── Lógica de Modais, Edição e Exclusão ────────────────────────────────────

// FUNÇÕES DE ABRIR E FECHAR MODAIS (Faltavam no seu código!)
function abrirModal(idModal) {
    const modal = document.getElementById(idModal);
    if (modal) modal.classList.add('mostrar'); // Adiciona a classe 'mostrar' do CSS
}

function fecharModal(idModal) {
    const modal = document.getElementById(idModal);
    if (modal) modal.classList.remove('mostrar'); // Remove a classe 'mostrar' do CSS
}

// VARIÁVEIS GLOBAIS DE CONTROLE
let idEventoParaExcluir = null;

// FUNÇÕES DE EDIÇÃO
async function editarAtividade(idEvento) {
    try {
        const response = await fetch(`buscar_evento.php?id=${idEvento}`);
        const data = await response.json();

        if (data.success) {
            // Preenche o modal com os dados retornados do banco
            document.getElementById('editIdEvento').value = data.evento.id_evento;
            document.getElementById('editNome').value = data.evento.atividade;
            document.getElementById('editObs').value = data.evento.observacoes || '';
            document.getElementById('editEixo').value = data.evento.id_eixo;
            document.getElementById('editPeriodo').value = data.evento.id_periodicidade;
            document.getElementById('editPublico').value = data.evento.id_publico_alvo;
            document.getElementById('editStatus').value = data.evento.id_status;
            
            // Abre o modal de edição
            abrirModal('modalEditar');
        } else {
            alert('Erro ao buscar dados: ' + data.message);
        }
    } catch (error) {
        console.error('Erro na requisição:', error);
    }
}

function salvarEdicao() {
    const formData = new FormData();
    formData.append('id_evento', document.getElementById('editIdEvento').value);
    formData.append('atividade', document.getElementById('editNome').value);
    formData.append('observacoes', document.getElementById('editObs').value);
    formData.append('id_eixo', document.getElementById('editEixo').value);
    formData.append('id_periodicidade', document.getElementById('editPeriodo').value);
    formData.append('id_publico_alvo', document.getElementById('editPublico').value);
    formData.append('id_status', document.getElementById('editStatus').value);

    fetch('editar_evento.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('✓ Atividade atualizada com sucesso!');
            fecharModal('modalEditar');
            carregarEventos(); // Atualiza a tabela na tela
        } else {
            alert('⚠️ Erro ao atualizar: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Erro:', error);
        alert('Falha na comunicação com o servidor.');
    });
}

// FUNÇÕES DE EXCLUSÃO
function excluirAtividade(idEvento, nomeAtividade) {
    idEventoParaExcluir = idEvento; 
    document.getElementById('nomeAtividadeExcluir').innerText = nomeAtividade;
    abrirModal('modalExcluir');
}

function confirmarExclusao() {
    const formData = new FormData();
    formData.append('id_evento', idEventoParaExcluir);

    fetch('excluir_evento.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('✓ Atividade excluída permanentemente.');
            fecharModal('modalExcluir');
            carregarEventos(); // Atualiza a tabela na tela
        } else {
            alert('⚠️ Erro ao excluir: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Erro:', error);
        alert('Falha na comunicação com o servidor.');
    });
}


// ── Carregamento Dinâmico da Tabela de Eventos (CORRIGIDO) ─────────────────
function carregarEventos() {
    const inputPesquisa = document.getElementById('inputPesquisa');
    const filtroData = document.getElementById('filtroData');
    const filtroEixo = document.getElementById('filtroEixo');
    const filtroStatus = document.getElementById('filtroStatus');

    const pesquisa = inputPesquisa ? inputPesquisa.value : '';
    const data = filtroData ? filtroData.value : '';
    const eixo = filtroEixo ? filtroEixo.value : '';
    const status = filtroStatus ? filtroStatus.value : '';

    const formData = new FormData();
    formData.append('pesquisa', pesquisa);
    formData.append('data', data);
    formData.append('eixo', eixo);
    formData.append('status', status);

    fetch('consultar_eventos.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(dados => {
        const tbody = document.getElementById('tabela-eventos-body');
        if (!tbody) return; 

        tbody.innerHTML = ''; 

        if (dados.length === 0) {
            tbody.innerHTML = '<tr><td colspan="7" style="text-align: center; padding: 20px;">Nenhum evento encontrado.</td></tr>';
            return;
        }

        dados.forEach(evento => {
            let dataFormatada = '';
            if (evento.data_realizacao) {
                const partes = evento.data_realizacao.split('-');
                dataFormatada = `${partes[2]}/${partes[1]}/${partes[0]}`;
            }

            let classeStatus = 'tag-planejar'; 
            if (evento.status === 'Realizado') classeStatus = 'tag-realizado';
            if (evento.status === 'Planejado') classeStatus = 'tag-planejado';
            if (evento.status === 'Em Andamento') classeStatus = 'tag-andamento';

            const tr = document.createElement('tr');
            
        // Decide quais botões renderizar com base no nível de acesso
            let botoesAcao = '';
            
            if (nivelAcessoUsuario === 'Administrador') {
                botoesAcao = `
                    <button type="button" class="btn-tabela" style="color: #00AEEF; border-color: #00AEEF;" title="Gerar Credencial / QR Code" onclick="gerarQrCode(${evento.id_evento}, '${evento.atividade.replace(/'/g, "\\'")}')">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect>
                        </svg>
                    </button>
                    <button type="button" class="btn-tabela btn-editar" title="Editar Atividade" onclick="editarAtividade(${evento.id_evento})">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                            <path d="M18.5 2.5a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                        </svg>
                    </button>
                    <button type="button" class="btn-tabela btn-excluir" title="Excluir Atividade" onclick="excluirAtividade(${evento.id_evento}, '${evento.atividade.replace(/'/g, "\\'")}')">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <polyline points="3 6 5 6 21 6"></polyline>
                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                        </svg>
                    </button>
                `;
            } else {
                // Interface do Operador/Usuário: Regra de Bloqueio por Status
                if (evento.status === 'Realizado') {
                    // Se o evento já aconteceu, esconde o botão e mostra "Encerrado"
                    botoesAcao = `<span style="font-size: 12px; color: var(--cinza-med); font-weight: 600; cursor: not-allowed;" title="Inscrições encerradas">Encerrado</span>`;
                } else {
                    // Se estiver Planejado, Em Andamento, etc... Libera o botão
                    botoesAcao = `
                        <button type="button" class="btn-tabela btn-inscrever" title="Solicitar Inscrição" onclick="abrirModalInscricao(${evento.id_evento}, '${evento.atividade.replace(/'/g, "\\'")}')">
                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                <polyline points="22 4 12 14.01 9 11.01"></polyline>
                            </svg>
                        </button>
                    `;
                }
            }

            tr.innerHTML = `
                <td data-label="Atividade" class="td-atividade">${evento.atividade}</td>
                <td data-label="Eixo"><span class="tag tag-eixo">${evento.eixo || '-'}</span></td>
                <td data-label="Periodicidade" class="td-periodo">${evento.periodicidade || '-'}</td>
                <td data-label="Data">${dataFormatada}</td>
                <td data-label="Público">${evento.publico || '-'}</td>
                <td data-label="Observações" style="max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="${evento.observacoes || ''}">${evento.observacoes || '-'}</td>
                <td data-label="Status"><span class="tag ${classeStatus}">${evento.status || '-'}</span></td>
                <td data-label="Ações" class="td-acoes" data-html2canvas-ignore>
                    ${botoesAcao}
                </td>
            `;

            tbody.appendChild(tr);
        });
    })
    .catch(erro => console.error('Erro na consulta:', erro));
}

// ── Funções de Hidratação Dinâmica (Selects) ─────────────────────────────
async function carregarDominios() {
    try {
        const response = await fetch('buscar_dominios.php');
        const data = await response.json();

        if (data.success) {
            // Se estiver na tela do Painel
            if (document.getElementById('editEixo')) {
                popularSelect('editEixo', data.eixos);
                popularSelect('editPeriodo', data.periodicidades);
                popularSelect('editPublico', data.publicos);
                popularSelect('editStatus', data.status);
            }
            
            // Se estiver na tela de Cadastro
            if (document.getElementById('eixo')) {
                popularSelect('eixo', data.eixos);
                popularSelect('publicoAlvo', data.publicos);
                popularSelect('status', data.status);
                popularRadios('periodicidadeGroup', data.periodicidades, 'id_periodicidade');
            }
        } else {
            console.error('Erro na API:', data.message);
        }
    } catch (error) {
        console.error('Erro ao buscar domínios:', error);
    }
}

function popularSelect(idElemento, listaDados) {
    const select = document.getElementById(idElemento);
    if (!select) return;
    
    const primeiraOption = select.options[0];
    select.innerHTML = '';
    select.appendChild(primeiraOption);

    listaDados.forEach(item => {
        const option = document.createElement('option');
        // Pega a primeira chave encontrada (pode ser 'id', 'id_eixo', etc) ou assume item.id
        const idChave = Object.keys(item).find(key => key.startsWith('id')) || 'id';
        
        option.value = item[idChave];
        option.textContent = item.descricao;
        select.appendChild(option);
    });
}

function popularRadios(idContainer, listaDados, nomeInput) {
    const container = document.getElementById(idContainer);
    if (!container) return;
    
    container.innerHTML = ''; 

    listaDados.forEach(item => {
        const label = document.createElement('label');
        label.className = 'radio-item';
        label.setAttribute('onclick', `selecionarRadio(this, '${nomeInput}', '${item.id}')`);

        const input = document.createElement('input');
        input.type = 'radio';
        input.name = nomeInput;
        input.value = item.id;

        const dot = document.createElement('div');
        dot.className = 'radio-dot';

        const texto = document.createTextNode(' ' + item.descricao);

        label.appendChild(input);
        label.appendChild(dot);
        label.appendChild(texto);

        container.appendChild(label);
    });
}

// ── Chamadas iniciais ao abrir as páginas ─────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    carregarDominios();
    carregarEventos();
});


// ── Geração do PDF com Cabeçalho Institucional ─────────────────────────────
function gerarRelatorioPDF() {
  const elementoOriginal = document.getElementById('conteudo-relatorio');
  const elementoTemporario = document.createElement('div');
  
  const cabecalhoHTML = `
    <div style="display: flex; align-items: center; justify-content: space-between; border-bottom: 2px solid #E0E0E0; padding-bottom: 18px; margin-bottom: 28px; font-family: 'Barlow', sans-serif;">
      <div style="display: flex; align-items: center; gap: 14px;">
        <div style="font-family: 'Barlow Condensed', sans-serif; font-weight: 800; font-size: 36px; color: #003087; letter-spacing: -.02em; line-height: 1;">Firjan</div>
        <div style="display: flex; flex-direction: column; gap: 4px;">
          <span style="display: block; height: 4px; width: 32px; border-radius: 2px; background: #0047BB;"></span>
          <span style="display: block; height: 4px; width: 24px; border-radius: 2px; background: #0047BB;"></span>
          <span style="display: block; height: 4px; width: 16px; border-radius: 2px; background: #0047BB;"></span>
        </div>
        <div style="display: flex; flex-direction: column; line-height: 1.2; padding-left: 14px; border-left: 2px solid #E0E0E0; margin-left: 4px;">
          <span style="font-family: 'Barlow Condensed', sans-serif; font-weight: 700; font-size: 15px; color: #003087; letter-spacing: .04em; text-transform: uppercase;">Biblioteca SENAI SAPUCAÍ</span>
          <span style="font-size: 11px; color: #5A5A5A; font-weight: 500;">Sistema de Gestão de Eventos</span>
        </div>
      </div>
      <div style="text-align: right; font-family: 'Barlow', sans-serif; font-size: 11px; color: #5A5A5A; line-height: 1.4;">
        <span style="font-family: 'Barlow Condensed', sans-serif; font-weight: 700; font-size: 12px; color: #0047BB; text-transform: uppercase; letter-spacing: 0.05em;">Relatório do Sistema</span><br>
        Emitido em: ${new Date().toLocaleDateString('pt-BR')}<br>
        Horário: ${new Date().toLocaleTimeString('pt-BR', {hour: '2-digit', minute:'2-digit'})}
      </div>
    </div>
  `;

  elementoTemporario.innerHTML = cabecalhoHTML + elementoOriginal.innerHTML;

  const opcoes = {
    margin:       15, 
    filename:     'relatorio-eventos.pdf', 
    image:        { type: 'jpeg', quality: 0.98 }, 
    html2canvas:  { scale: 2, useCORS: true }, 
    jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' } 
  };

  html2pdf().set(opcoes).from(elementoTemporario).save();
}

//Funções de inscrição em eventos
function abrirModalInscricao(idEvento, nomeAtividade) {
    document.getElementById('idEventoInscricao').value = idEvento;
    document.getElementById('nomeAtividadeInscricao').innerText = nomeAtividade;
    abrirModal('modalInscricao');
}

function confirmarInscricao() {
    const form = document.getElementById('formInscricao');
    const formData = new FormData(form);

    // ➔ Captura os dados do evento ANTES de enviar, para podermos gerar o QR Code depois
    const idEvento = document.getElementById('idEventoInscricao').value;
    const nomeAtividade = document.getElementById('nomeAtividadeInscricao').innerText;

    // Desabilita o botão para evitar cliques duplos
    const btnSalvar = document.querySelector('#modalInscricao .btn-modal-salvar');
    btnSalvar.innerText = "Enviando...";
    btnSalvar.disabled = true;

    fetch('solicitar_inscricao.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('✓ Sucesso! ' + data.message);
            fecharModal('modalInscricao');
            
            // ➔ A MÁGICA ACONTECE AQUI: Gera a credencial automaticamente para o usuário!
            gerarQrCode(idEvento, nomeAtividade);
            
        } else {
            alert('⚠️ Atenção: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Erro:', error);
        alert('Falha na comunicação com o servidor.');
    })
    .finally(() => {
        // Restaura o botão
        btnSalvar.innerText = "Enviar Solicitação";
        btnSalvar.disabled = false;
    });
}


// ── Chamadas iniciais ao abrir as páginas ─────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    // Só tenta carregar domínios se os selects existirem na tela
    if (document.getElementById('eixo') || document.getElementById('editEixo')) {
        carregarDominios();
    }
    
    // Só tenta carregar a tabela de eventos se a tabela existir na tela
    if (document.getElementById('tabela-eventos-body')) {
        carregarEventos();
    }
});


// ── SISTEMA DE MODO ESCURO ────────────────────────────────────────────────
function toggleDarkMode() {
    const body = document.body;
    const iconLua = document.getElementById('icon-lua');
    const iconSol = document.getElementById('icon-sol');
    
    // Alterna a classe dark-mode no body
    body.classList.toggle('dark-mode');
    
    // Verifica se ativou ou desativou
    if (body.classList.contains('dark-mode')) {
        localStorage.setItem('temaFirjan', 'escuro'); // Salva a escolha
        if (iconLua && iconSol) {
            iconLua.style.display = 'none';
            iconSol.style.display = 'block';
        }
    } else {
        localStorage.setItem('temaFirjan', 'claro'); // Salva a escolha
        if (iconLua && iconSol) {
            iconLua.style.display = 'block';
            iconSol.style.display = 'none';
        }
    }
}

// Verifica a preferência do usuário assim que a página carrega
document.addEventListener('DOMContentLoaded', () => {
    const temaSalvo = localStorage.getItem('temaFirjan');
    const iconLua = document.getElementById('icon-lua');
    const iconSol = document.getElementById('icon-sol');
    
    // Se ele já escolheu o escuro antes, ativamos logo de cara
    if (temaSalvo === 'escuro') {
        document.body.classList.add('dark-mode');
        if (iconLua && iconSol) {
            iconLua.style.display = 'none';
            iconSol.style.display = 'block';
        }
    }
});


// Preenche os selects da barra de filtros
document.addEventListener('DOMContentLoaded', async () => {
    if (document.getElementById('filtroEixo')) {
        try {
            const response = await fetch('buscar_dominios.php');
            const data = await response.json();
            
            if (data.success) {
                popularSelect('filtroEixo', data.eixos);
                popularSelect('filtroStatus', data.status);
            }
        } catch (error) {
            console.error('Erro ao buscar domínios para filtros:', error);
        }
    }
});

// Limpa os filtros da tabela e recarrega
function limparFiltrosTabela() {
    const inputPesquisa = document.getElementById('inputPesquisa');
    if (inputPesquisa) inputPesquisa.value = '';
    
    document.getElementById('filtroData').value = '';
    document.getElementById('filtroEixo').value = '';
    document.getElementById('filtroStatus').value = '';
    
    carregarEventos();
}


// ── CONTROLE DA CENTRAL DE NOTIFICAÇÕES (DIFERENCIAL 2) ───────────────────
function toggleNotificacoes(event) {
    event.stopPropagation(); // Impede o clique de se propagar para o document
    const dropdown = document.getElementById('notifDropdown');
    if (dropdown) {
        dropdown.classList.toggle('mostrar');
    }
}

// Fecha a central de notificações se o usuário clicar fora do dropdown
document.addEventListener('click', () => {
    const dropdown = document.getElementById('notifDropdown');
    if (dropdown && dropdown.classList.contains('mostrar')) {
        dropdown.classList.remove('mostrar');
    }
});


// ── GERADOR DE QR CODE / CREDENCIAL DIGITAL (DIFERENCIAL 3) ───────────────
function gerarQrCode(idEvento, nomeAtividade) {
    document.getElementById('qrTitulo').innerText = nomeAtividade;
    
    // Converte os dados do evento em uma URL segura e chama a API gratuita
    const dadosQr = encodeURIComponent(`SGAB-Autenticacao-EventoID:${idEvento}-Firjan`);
    const urlImagem = `https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=${dadosQr}`;
    
    document.getElementById('qrImagem').src = urlImagem;
    abrirModal('modalQrCode');
}