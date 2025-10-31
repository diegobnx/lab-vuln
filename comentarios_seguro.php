<?php
session_start();

// Define o cabeçalho para retornar JSON
header('Content-Type: application/json');

// Verifica se usuário está logado
if (!isset($_SESSION['user_id'])) {
  echo json_encode(['success' => false, 'error' => 'Usuário não autenticado']);
  exit;
}

// Conexão com o banco de dados
$conexao = mysqli_connect("db", "root", "root", "sqli");

// Verifica se houve erro na conexão
if (mysqli_connect_errno()) {
  echo json_encode(['success' => false, 'error' => 'Erro de conexão com o banco de dados']);
  exit;
}

// Busca os comentários ordenados por data (mais recentes primeiro) - MODO SEGURO
$query = "SELECT id, usuario_id, usuario_nome, comentario, DATE_FORMAT(created_at, '%d/%m/%Y às %H:%i') as created_at FROM comentarios ORDER BY created_at DESC";

$resultado = mysqli_query($conexao, $query);

if ($resultado) {
  $comentarios = [];
  while ($row = mysqli_fetch_assoc($resultado)) {
    // ========================================
    // 🔒 MODO SEGURO - SANITIZAÇÃO ATIVA
    // ========================================
    // Escapa caracteres especiais HTML para prevenir XSS
    $row['comentario'] = htmlspecialchars($row['comentario'], ENT_QUOTES, 'UTF-8');
    $row['usuario_nome'] = htmlspecialchars($row['usuario_nome'], ENT_QUOTES, 'UTF-8');
    // ========================================
    
    $comentarios[] = $row;
  }
  
  echo json_encode([
    'success' => true,
    'comentarios' => $comentarios,
    'total' => count($comentarios),
    'mode' => 'SEGURO - XSS bloqueado pela sanitização!'
  ]);
} else {
  echo json_encode([
    'success' => false, 
    'error' => 'Erro ao buscar comentários: ' . mysqli_error($conexao),
    'comentarios' => []
  ]);
}

mysqli_close($conexao);
?>
