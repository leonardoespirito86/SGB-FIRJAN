<?php
session_start();
require_once 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // O operador ?? '' garante que se o JS falhar, o PHP não trava (assume texto vazio)
    $id = $_POST['id_evento'] ?? 0;
    $atividade = $_POST['atividade'] ?? '';
    $observacoes = $_POST['observacoes'] ?? ''; 
    $id_eixo = $_POST['id_eixo'] ?? 0;
    $id_periodo = $_POST['id_periodicidade'] ?? 0;
    $id_publico = $_POST['id_publico_alvo'] ?? 0;
    $id_status = $_POST['id_status'] ?? 0;

    $stmt = $conexao->prepare("UPDATE evento SET atividade = ?, observacoes = ?, id_eixo = ?, id_periodicidade = ?, id_publico_alvo = ?, id_status = ? WHERE id_evento = ?");
    
    // "ssiiiii" = String, String, Int, Int, Int, Int, Int (7 parâmetros)
    $stmt->bind_param("ssiiiii", $atividade, $observacoes, $id_eixo, $id_periodo, $id_publico, $id_status, $id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erro ao atualizar: ' . $stmt->error]);
    }
}
?>