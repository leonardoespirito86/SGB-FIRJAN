<?php
// cadastrarFuncionario.php

// 1. Força o PHP a responder APENAS em JSON e oculta erros em HTML
header('Content-Type: application/json; charset=utf-8');
ini_set('display_errors', 0);
error_reporting(E_ALL);

// Verifica se é um POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método inválido.']);
    exit;
}

try {
    // Inclui a conexão
    require_once 'conexao.php';

    // 2. Recebe os dados do FormData
    $nome = trim($_POST['nome'] ?? '');
    $sobrenome = trim($_POST['sobrenome'] ?? '');
    $cpf = trim($_POST['cpf'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $matricula = trim($_POST['matricula'] ?? '');
    $cargo = trim($_POST['cargo'] ?? '');
    $nivel = trim($_POST['nivel_acesso'] ?? 'Operador');
    $senha = trim($_POST['senha'] ?? '');
    $sitcad = 1; // 1 = Ativo por padrão

    // Validação básica
    if (empty($nome) || empty($email) || empty($matricula) || empty($senha)) {
        echo json_encode(['success' => false, 'message' => 'Preencha todos os campos obrigatórios.']);
        exit;
    }

    // 3. Verifica se a matrícula ou CPF já existem para evitar duplicidade
    $sqlCheck = "SELECT matricula FROM funcionario WHERE matricula = ? OR cpf = ?";
    $stmtCheck = $conexao->prepare($sqlCheck);
    $stmtCheck->bind_param("ss", $matricula, $cpf);
    $stmtCheck->execute();
    if ($stmtCheck->get_result()->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'Matrícula ou CPF já cadastrados no sistema.']);
        exit;
    }

    // 4. Inserção segura com Prepared Statement
    $sqlInsert = "INSERT INTO funcionario (matricula, nome, sobrenome, cpf, email, senha, cargo, nivel_acesso, sitcad) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
                  
    $stmt = $conexao->prepare($sqlInsert);
    
    // Atenção: A senha está sendo inserida em texto limpo conforme sua regra de negócio atual no login.
    $stmt->bind_param("ssssssssi", $matricula, $nome, $sobrenome, $cpf, $email, $senha, $cargo, $nivel, $sitcad);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Funcionário cadastrado com sucesso!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erro ao cadastrar: ' . $stmt->error]);
    }

} catch (Exception $e) {
    // Se o banco cair ou houver erro fatal, devolvemos o erro em JSON limpo
    echo json_encode(['success' => false, 'message' => 'Erro no servidor: ' . $e->getMessage()]);
}
?>