<?php
// sair.php
session_start();

// Limpa todas as variáveis de sessão ativas
session_unset();

// Destrói a sessão ativa no servidor
session_destroy();

// Redireciona o utilizador de volta para a página de login
header("Location: index.html");
exit;
?>