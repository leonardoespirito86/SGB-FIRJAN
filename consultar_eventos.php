<?php
// consultar_eventos.php
header("Content-Type: application/json");
include("conexao.php");

// Automação: Atualiza status vencidos
$sqlAutomacao = "UPDATE evento SET id_status = 4 WHERE data_realizacao < CURDATE() AND id_status != 4 AND data_realizacao IS NOT NULL";
$conexao->query($sqlAutomacao);

// Recebendo os filtros de forma segura
$pesquisa = isset($_POST['pesquisa']) ? $conexao->real_escape_string($_POST['pesquisa']) : "";
$eixo     = isset($_POST['eixo']) ? $conexao->real_escape_string($_POST['eixo']) : "";
$status   = isset($_POST['status']) ? $conexao->real_escape_string($_POST['status']) : "";
$data     = isset($_POST['data']) ? $conexao->real_escape_string($_POST['data']) : "";

// Montagem inicial da Query
$sql = "
    SELECT 
        e.id_evento, e.atividade, e.observacoes, ex.descricao AS eixo, p.descricao AS periodicidade,
        e.data_realizacao, pa.descricao AS publico, s.descricao AS status
    FROM evento e
    LEFT JOIN eixo ex ON e.id_eixo = ex.id_eixo
    LEFT JOIN periodicidade p ON e.id_periodicidade = p.id_periodicidade
    LEFT JOIN publico_alvo pa ON e.id_publico_alvo = pa.id_publico_alvo
    LEFT JOIN status_evento s ON e.id_status = s.id_status
    WHERE 1=1
";

// Aplicando filtros dinamicamente
if (!empty($pesquisa)) {
    $sql .= " AND (e.atividade LIKE '%$pesquisa%' OR ex.descricao LIKE '%$pesquisa%' OR s.descricao LIKE '%$pesquisa%')";
}
if (!empty($eixo)) {
    $sql .= " AND e.id_eixo = '$eixo'";
}
if (!empty($status)) {
    $sql .= " AND e.id_status = '$status'";
}
if (!empty($data)) {
    $sql .= " AND e.data_realizacao = '$data'";
}

$sql .= " ORDER BY e.data_realizacao DESC";

$resultado = $conexao->query($sql);
$eventos = [];

if ($resultado) {
    while($linha = $resultado->fetch_assoc()){
        $eventos[] = $linha;
    }
}

echo json_encode($eventos);
?>