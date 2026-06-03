<?php
// buscar_dominios.php
session_start();
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Acesso negado.']);
    exit;
}

// Inclui o seu arquivo
require_once 'conexao.php'; 

$response = [
    'success' => true,
    'eixos' => [],
    'periodicidades' => [],
    'publicos' => [],
    'status' => []
];

try {
    // Consultas utilizando $conexao conforme o seu arquivo original
    $queryEixo = $conexao->query("SELECT id_eixo AS id, descricao FROM eixo ORDER BY descricao ASC");
    if ($queryEixo) $response['eixos'] = $queryEixo->fetch_all(MYSQLI_ASSOC);

    $queryPeriodo = $conexao->query("SELECT id_periodicidade AS id, descricao FROM periodicidade ORDER BY id_periodicidade ASC");
    if ($queryPeriodo) $response['periodicidades'] = $queryPeriodo->fetch_all(MYSQLI_ASSOC);

    $queryPublico = $conexao->query("SELECT id_publico_alvo AS id, descricao FROM publico_alvo ORDER BY descricao ASC");
    if ($queryPublico) $response['publicos'] = $queryPublico->fetch_all(MYSQLI_ASSOC);

    $queryStatus = $conexao->query("SELECT id_status AS id, descricao FROM status_evento ORDER BY id_status ASC");
    if ($queryStatus) $response['status'] = $queryStatus->fetch_all(MYSQLI_ASSOC);

    echo json_encode($response);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Erro ao buscar domínios: ' . $e->getMessage()]);
}
?>