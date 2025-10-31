<?php
session_start();

// Define o cabeçalho para retornar JSON
header('Content-Type: application/json');

// Destrói a sessão
session_destroy();

// Limpa cookies (incluindo session_id personalizado para session hijacking)
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time()-3600, '/');
}

// Limpa cookie personalizado session_id (usado para demonstração de session hijacking)
if (isset($_COOKIE['session_id'])) {
    setcookie('session_id', '', time()-3600, '/');
}

// Limpa cookie flag também
if (isset($_COOKIE['flag'])) {
    setcookie('flag', '', time()-3600, '/');
}

echo json_encode([
  'success' => true,
  'message' => 'Logout realizado com sucesso'
]);
?>
