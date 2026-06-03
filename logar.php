<?php
// logar.php

session_start();
include('conexao.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $email_ou_matricula = trim($_POST['email'] ?? '');
    $senha_digitada = trim($_POST['password'] ?? '');

    if (empty($email_ou_matricula) || empty($senha_digitada)) {
        echo "<script>alert('Por favor, preencha o E-mail ou a Matrícula e a Senha.'); window.history.back();</script>";
        exit;
    }
     
    // =======================================================
    // 1ª TENTATIVA: Buscar na tabela de FUNCIONÁRIOS
    // =======================================================
    $sqlFunc = "SELECT matricula, nome, sobrenome, email, cargo, nivel_acesso, senha, sitcad 
                FROM funcionario
                WHERE (email = ? OR matricula = ?) LIMIT 1";
                
    $stmtFunc = $conexao->prepare($sqlFunc);
    $stmtFunc->bind_param("ss", $email_ou_matricula, $email_ou_matricula);
    $stmtFunc->execute();
    $resultadoFunc = $stmtFunc->get_result();

    if ($resultadoFunc->num_rows === 1) {
        $funcionario = $resultadoFunc->fetch_assoc();

        if ($senha_digitada == $funcionario['senha']) {
            
            // Verifica se o cadastro do funcionário está ativo (sitcad == 1)
            if ($funcionario['sitcad'] == 0) {
                echo "<script>alert('Este usuário está inativo no sistema. Procure o administrador.'); window.history.back();</script>";
                exit;
            }

            $_SESSION['logado'] = true;
            $_SESSION['tipo_conta'] = 'funcionario'; 
            $_SESSION['user_id'] = $funcionario['matricula'];
            $_SESSION['user_nome'] = $funcionario['nome'];
            $_SESSION['user_sobrenome'] = $funcionario['sobrenome'];
            $_SESSION['user_cargo'] = $funcionario['cargo'];
            $_SESSION['user_nivel'] = $funcionario['nivel_acesso'];

            // ➔ REDIRECIONAMENTO INTELIGENTE (FUNCIONÁRIOS)
            if ($_SESSION['user_nivel'] === 'Administrador') {
                header("Location: biblioteca_firjan.php");
            } else {
                header("Location: painel_eventos.php");
            }
            exit;
            
        } else {
            echo "<script>alert('Senha incorreta! Tente novamente.'); window.history.back();</script>";
            exit;
        }
    } 

    // =======================================================
    // 2ª TENTATIVA: Se não achou funcionário, busca em USUÁRIOS
    // =======================================================
    $sqlUsu = "SELECT id, nome, sobrenome, email, senha 
               FROM usuarios 
               WHERE email = ? LIMIT 1";
               
    $stmtUsu = $conexao->prepare($sqlUsu);
    $stmtUsu->bind_param("s", $email_ou_matricula);
    $stmtUsu->execute();
    $resultadoUsu = $stmtUsu->get_result();

    if ($resultadoUsu->num_rows === 1) {
        $usuario = $resultadoUsu->fetch_assoc();

        if ($senha_digitada == $usuario['senha']) {
            $_SESSION['logado'] = true;
            $_SESSION['tipo_conta'] = 'usuario'; 
            $_SESSION['user_id'] = $usuario['id'];
            $_SESSION['user_nome'] = $usuario['nome'];
            $_SESSION['user_sobrenome'] = $usuario['sobrenome'];
            
            $_SESSION['user_cargo'] = 'Aluno / Usuário Comum';
            $_SESSION['user_nivel'] = 'Acesso Restrito'; // Nível de usuário comum

            // ➔ REDIRECIONAMENTO DIRETO (USUÁRIOS COMUNS)
            // Usuários não são administradores, então sempre vão para a tela de eventos
            header("Location: painel_eventos.php");
            exit;
            
        } else {
            echo "<script>alert('Senha incorreta! Tente novamente.'); window.history.back();</script>";
            exit;
        }
    } else {
        echo "<script>alert('Credenciais não encontradas no sistema. Verifique os dados digitados.'); window.history.back();</script>";
        exit;
    }

} else {
    header("Location: index.html");
    exit;
}
?>