<?php
// Define o cabeçalho para retornar JSON
header('Content-Type: application/json');

// ========================================
// ❌ VULNERABILIDADE - SESSION HIJACKING
// ========================================
// PROBLEMA: Aceita session_id de cookies sem validação
// - Permite que atacante force uso de session_id capturado
// - Não verifica origem ou validade do session_id
// - Simula vulnerability de session fixation/hijacking
$using_hijacked_session = false;
if (isset($_COOKIE['session_id']) && !empty($_COOKIE['session_id'])) {
    $provided_session_id = $_COOKIE['session_id'];
    
    // CRÍTICO: Define session_id baseado em cookie não confiável
    // ⚠️ $provided_session_id pode ser session roubada via XSS
    session_id($provided_session_id);
    $using_hijacked_session = true;
}
// ========================================

session_start();

// Se estamos usando um session_id fornecido mas a sessão está vazia,
// significa que a sessão foi destruída - limpa e regenera uma nova
if ($using_hijacked_session && (!isset($_SESSION['user_id']) || empty($_SESSION['user_id']))) {
    // Sessão hijacked mas vazia - regenera uma sessão limpa
    session_regenerate_id(true);
    $using_hijacked_session = false;
}

// Verifica se o usuário está logado
if (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])) {
  echo json_encode([
    'logged_in' => true,
    'user' => [
      'id' => $_SESSION['user_id'],
      'nome' => $_SESSION['user_nome'],
      'email' => $_SESSION['user_email']
    ],
    'session_id' => session_id(),
    'login_time' => $_SESSION['login_time'] ?? date('Y-m-d H:i:s'),
    'hijacked' => $using_hijacked_session
  ]);
} else {
  echo json_encode([
    'logged_in' => false,
    'message' => 'Usuário não autenticado'
  ]);
}
?>
