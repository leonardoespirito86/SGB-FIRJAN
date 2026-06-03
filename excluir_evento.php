<?php
session_start();
require_once 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id_evento'];

    try {
        $stmt = $conexao->prepare("DELETE FROM evento WHERE id_evento = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erro ao excluir o registro.']);
        }
    } catch (mysqli_sql_exception $e) {
        // Captura o erro caso o evento já tenha sido vinculado a alguma Ação Cultural (Chave Estrangeira restritiva)
        echo json_encode(['success' => false, 'message' => 'Não é possível excluir este evento pois existem outras ações (Cinebiblioteca, etc) vinculadas a ele no banco de dados.']);
    }
}
?>