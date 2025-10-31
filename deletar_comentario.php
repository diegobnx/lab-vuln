<?php
session_start();
header('Content-Type: application/json');

// Conexão com banco
$host = 'db';
$user = 'root';
$password = 'root';
$database = 'sqli';

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'error' => 'Erro de conexão']);
    exit;
}

// Verifica se está logado
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Usuário não autenticado']);
    exit;
}

// Verifica se o ID do comentário foi enviado
if (!isset($_POST['comentario_id']) || empty($_POST['comentario_id'])) {
    echo json_encode(['success' => false, 'error' => 'ID do comentário não fornecido']);
    exit;
}

// ========================================
// ❌ VULNERABILIDADE - IDOR (Insecure Direct Object Reference)
// ========================================
$comentario_id = $_POST['comentario_id'];
$user_id = $_SESSION['user_id'];

// PROBLEMA 1: Query SQL direta sem prepared statements
// - Permite SQL Injection se $comentario_id não for validado
$query = "DELETE FROM comentarios WHERE id = $comentario_id";
// ⚠️ $comentario_id pode conter: 1; DROP TABLE comentarios;--

// PROBLEMA 2: Não verifica propriedade do objeto (IDOR)
// - Qualquer usuário pode deletar comentário de qualquer outro
// - Falta: WHERE id = ? AND usuario_id = ?
// - Permite escalação de privilégios horizontal
// ========================================
if ($conn->query($query)) {
    if ($conn->affected_rows > 0) {
        echo json_encode([
            'success' => true, 
            'message' => 'Comentário deletado com sucesso!',
            'debug' => [
                'query' => $query,
                'user_id' => $user_id,
                'comentario_id' => $comentario_id
            ]
        ]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Comentário não encontrado']);
    }
} else {
    echo json_encode([
        'success' => false, 
        'error' => 'Erro ao deletar comentário: ' . $conn->error,
        'debug' => ['query' => $query]
    ]);
}

$conn->close();
?>
