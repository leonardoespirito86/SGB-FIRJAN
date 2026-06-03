<?php

// cadastrarEvento.php

// 1. Inicia a sessão para conseguirmos apanhar a matrícula do funcionário logado
session_start();

// Define que a resposta será em formato JSON (para o JavaScript ler facilmente)
header('Content-Type: application/json');

// Inclui o ficheiro de conexão com a base de dados
include("conexao.php");

// 2. Verifica se o utilizador está realmente logado
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Erro: Sessão expirada ou utilizador não autenticado.']);
    exit;
}

// 3. Verifica se os dados vieram por um formulário via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 4. Recebe os dados do formulário (os 'names' que definimos no HTML)
    $atividade        = $_POST['atividade'] ?? '';
    $objetivo         = $_POST['objetivo'] ?? '';
    $observacoes      = $_POST['observacoes'] ?? '';
    $id_eixo          = $_POST['id_eixo'] ?? '';
    $id_publico_alvo  = $_POST['id_publico_alvo'] ?? '';
    $id_periodicidade = $_POST['id_periodicidade'] ?? '';
    $id_status        = $_POST['id_status'] ?? '';
    $data_realizacao  = $_POST['data_realizacao'] ?? '';
    
    // 5. Puxa a matrícula do funcionário diretamente da Sessão (Sem ele precisar digitar)
    $matricula_func   = $_SESSION['user_id'];

    // Validação básica: verifica se os campos obrigatórios estão preenchidos
    if (empty($atividade) || empty($objetivo) || empty($id_eixo) || empty($id_publico_alvo) || empty($id_periodicidade) || empty($id_status)) {
        echo json_encode(['success' => false, 'message' => 'Por favor, preencha todos os campos obrigatórios (*).']);
        exit;
    }

    // 6. Tratamento da Data: 
    // Se a data vier vazia (porque o status é 'A Planejar'), o MySQL precisa receber NULL (sem aspas)
    // Se tiver data, enviamos entre aspas simples (Ex: '2026-10-15')
    if (empty($data_realizacao)) {
        $data_sql = "NULL";
    } else {
        $data_sql = "'$data_realizacao'";
    }

    // 7. Monta a Query SQL passando as variáveis diretamente
    // Nota: Textos (VARCHAR/TEXT) e Datas levam aspas simples ('$var').
    // Números (INT/IDs FK) e a variável $data_sql (que já tratámos acima) não levam aspas extras.
    $sql = "INSERT INTO evento (atividade, objetivo, data_realizacao, observacoes, id_periodicidade, id_status, id_eixo, id_publico_alvo, matricula_func) 
            VALUES ('$atividade', '$objetivo', $data_sql, '$observacoes', $id_periodicidade, $id_status, $id_eixo, $id_publico_alvo, '$matricula_func')";


// Executa a query
if ($conexao->query($sql) === TRUE) {
    // IMPORTANTE: Limpa qualquer buffer anterior e devolve apenas o JSON de sucesso
    ob_clean(); 
    echo json_encode(['success' => true, 'message' => 'Evento cadastrado com sucesso!']);
    exit; // Interrompe a execução aqui para não enviar mais nada
} else {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Erro interno no banco: ' . $conexao->error]);
    exit;
}


} else {
    echo json_encode(['success' => false, 'message' => 'Método de requisição inválido.']);
}

$conexao->close();

?>

