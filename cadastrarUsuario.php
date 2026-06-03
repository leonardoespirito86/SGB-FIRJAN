<?php
// cadastrarUsuario.php
header('Content-Type: application/json'); // Define que a resposta será um JSON

include("conexao.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $sobrenome = $_POST['sobrenome'] ?? '';
    $email = $_POST['email'] ?? '';    
    $senha = $_POST['senha'];

    // Validação de segurança no backend
    if (empty($nome) || empty($sobrenome) || empty($email) || empty($senha)) {
        echo json_encode(['success' => false, 'message' => 'Por favor, preencha todos os campos obrigatórios.']);
        exit;
    }

    // Prepara a inserção segura
    $stmt = $conexao->prepare("INSERT INTO usuarios (nome, sobrenome, email, senha) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nome, $sobrenome, $email, $senha);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => "Usuário $nome $sobrenome cadastrado com sucesso!"]);
    } else {
        // Trata erro de matrícula duplicada
        if ($conexao->errno == 1062) {
            echo json_encode(['success' => false, 'message' => 'Esta matrícula já está cadastrada no sistema.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erro ao salvar no banco: ' . $stmt->error]);
        }
    }
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Método de requisição inválido.']);
}

$conexao->close();
?>