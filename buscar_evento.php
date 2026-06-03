<?php
// buscar_evento.php
session_start();
require_once 'conexao.php';

if (!isset($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'ID não fornecido.']);
    exit;
}

$id = $_GET['id'];
$stmt = $conexao->prepare("SELECT * FROM evento WHERE id_evento = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($evento = $resultado->fetch_assoc()) {
    echo json_encode(['success' => true, 'evento' => $evento]);
} else {
    echo json_encode(['success' => false, 'message' => 'Evento não encontrado no banco.']);
}
?>