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

// Validação e sanitização da entrada
$comentario_id = filter_var($_POST['comentario_id'], FILTER_VALIDATE_INT);
if ($comentario_id === false || $comentario_id <= 0) {
    echo json_encode(['success' => false, 'error' => 'ID do comentário inválido']);
    exit;
}

$user_id = $_SESSION['user_id'];

// SEGURANÇA: Primeiro verifica se o comentário existe e se o usuário é o dono
$check_query = "SELECT usuario_id FROM comentarios WHERE id = ?";
$check_stmt = $conn->prepare($check_query);

if (!$check_stmt) {
    echo json_encode(['success' => false, 'error' => 'Erro interno do servidor']);
    exit;
}

$check_stmt->bind_param("i", $comentario_id);
$check_stmt->execute();
$result = $check_stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'error' => 'Comentário não encontrado']);
    exit;
}

$comentario = $result->fetch_assoc();

// SEGURANÇA: Verifica se o usuário é realmente o dono do comentário
if ($comentario['usuario_id'] != $user_id) {
    echo json_encode(['success' => false, 'error' => 'Você não tem permissão para deletar este comentário']);
    exit;
}

// SEGURANÇA: Delete com prepared statement
$delete_query = "DELETE FROM comentarios WHERE id = ? AND usuario_id = ?";
$delete_stmt = $conn->prepare($delete_query);

if (!$delete_stmt) {
    echo json_encode(['success' => false, 'error' => 'Erro interno do servidor']);
    exit;
}

$delete_stmt->bind_param("ii", $comentario_id, $user_id);

if ($delete_stmt->execute()) {
    if ($delete_stmt->affected_rows > 0) {
        echo json_encode([
            'success' => true, 
            'message' => 'Comentário deletado com sucesso!'
        ]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Falha ao deletar comentário']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Erro interno do servidor']);
}

$check_stmt->close();
$delete_stmt->close();
$conn->close();
?>
