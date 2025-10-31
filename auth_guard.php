<?php
/**
 * Arquivo de proteção de autenticação
 * Inclua este arquivo no início de qualquer script que precisa de autenticação
 * 
 * Uso: require_once 'auth_guard.php';
 */

// Inicia sessão se ainda não foi iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verifica se o usuário está logado
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    // Se for requisição AJAX/JSON, retorna JSON
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
        strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        
        header('Content-Type: application/json');
        http_response_code(401);
        echo json_encode([
            'success' => false, 
            'error' => 'Acesso negado: Usuário não autenticado',
            'redirect' => 'index.html'
        ]);
        exit;
    }
    
    // Se for requisição normal, redireciona para login
    header('Location: index.html');
    exit;
}

// Define variáveis úteis que podem ser usadas pelos scripts protegidos
$current_user_id = $_SESSION['user_id'];
$current_user_name = $_SESSION['user_name'] ?? 'Usuário';

/**
 * Função auxiliar para verificar se o usuário tem permissão específica
 * Por enquanto, todos os usuários logados têm as mesmas permissões
 */
function hasPermission($permission = 'basic') {
    return isset($_SESSION['user_id']);
}

/**
 * Função para verificar se o usuário é admin (futuro uso)
 */
function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}
?>
