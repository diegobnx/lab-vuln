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

// ========================================
// ❌ VULNERABILIDADE - XSS STORED (Armazenado)
// ========================================
// Busca os comentários ordenados por data (mais recentes primeiro)
$query = "SELECT id, usuario_id, usuario_nome, comentario, DATE_FORMAT(created_at, '%d/%m/%Y às %H:%i') as created_at FROM comentarios ORDER BY created_at DESC";

$resultado = mysqli_query($conexao, $query);

if ($resultado) {
  $comentarios = [];
  while ($row = mysqli_fetch_assoc($resultado)) {
    // PROBLEMA CRÍTICO: Retorna dados SEM sanitização
    // - Campo 'comentario' pode conter HTML/JavaScript malicioso
    // - Quando exibido no frontend, scripts serão executados
    // - Permite XSS Stored persistente
    $comentarios[] = $row;
    // ⚠️ $row['comentario'] pode conter: <script>fetch('/steal?cookie='+document.cookie)</script>
  }
  // ========================================
  
  echo json_encode([
    'success' => true,
    'comentarios' => $comentarios,
    'total' => count($comentarios),
    'mode' => 'VULNERÁVEL - XSS Stored ativo!'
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
