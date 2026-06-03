<?php
// solicitar_inscricao.php

// 1. Configuração estrita para devolver sempre JSON
header('Content-Type: application/json; charset=utf-8');
ini_set('display_errors', 0);
error_reporting(E_ALL);
session_start();

// Proteção de rota
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método inválido.']);
    exit;
}

try {
    require_once 'conexao.php';

    // 2. Captura e limpeza dos dados
    $id_evento = trim($_POST['id_evento'] ?? '');
    $nome = trim($_POST['nome'] ?? '');
    $matricula_cpf = trim($_POST['matricula_cpf'] ?? '');
    $tipo_vinculo = trim($_POST['tipo_vinculo'] ?? '');
    $contato = trim($_POST['contato'] ?? ''); // Pode ser telefone ou e-mail

    // Validação básica
    if (empty($id_evento) || empty($nome) || empty($tipo_vinculo)) {
        echo json_encode(['success' => false, 'message' => 'Preencha os campos obrigatórios.']);
        exit;
    }

    // 3. Inserção no banco de dados (Tabela Interessado)
    $sqlInsert = "INSERT INTO interessado (id_evento, nome, matricula_cpf, tipo_vinculo, contato) VALUES (?, ?, ?, ?, ?)";
    $stmtInsert = $conexao->prepare($sqlInsert);
    $stmtInsert->bind_param("issss", $id_evento, $nome, $matricula_cpf, $tipo_vinculo, $contato);

    if ($stmtInsert->execute()) {
        
        // ====================================================================
        // 4. DISPARO DE E-MAIL (Baseado na sua lógica do enviarEmail.php)
        // ====================================================================
        
        // Mantive o e-mail do seu exemplo como destinatário
        $para = "professordeilson@gmail.com"; 
        $assunto = "Confirmação de Inscrição - Evento ID: $id_evento";

        // Montando o corpo da mensagem com os dados do aluno
        $corpo = "Nova inscrição recebida no sistema da Biblioteca:\n\n";
        $corpo .= "Nome: $nome\n";
        $corpo .= "Matrícula/CPF: $matricula_cpf\n";
        $corpo .= "Vínculo: $tipo_vinculo\n";
        $corpo .= "Contato: $contato\n";
        $corpo .= "ID do Evento: $id_evento\n";

        // Cabeçalhos de e-mail (Headers)
        $cabecalhos = "From: no-reply@bibliotecafirjan.com.br\r\n";
        
        // Se o contato deixado pelo aluno for um e-mail válido, usamos no Reply-To
        if (filter_var($contato, FILTER_VALIDATE_EMAIL)) {
            $cabecalhos .= "Reply-To: $contato\r\n";
        } else {
            $cabecalhos .= "Reply-To: no-reply@bibliotecafirjan.com.br\r\n";
        }

        // Tenta enviar o e-mail e devolve a resposta adequada para o JavaScript
        if (mail($para, $assunto, $corpo, $cabecalhos)) {
            echo json_encode(['success' => true, 'message' => 'Inscrição salva e e-mail enviado com sucesso para o administrador!']);
        } else {
            // Se cair aqui, a inscrição foi salva no MySQL, mas o e-mail falhou (muito comum no localhost)
            echo json_encode(['success' => true, 'message' => 'Inscrição salva com sucesso! (Aviso: O disparo de e-mail falhou devido a configurações do servidor local).']);
        }
        // ====================================================================

    } else {
        echo json_encode(['success' => false, 'message' => 'Erro ao salvar inscrição: ' . $stmtInsert->error]);
    }

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Erro interno no banco de dados: ' . $e->getMessage()]);
}
?>