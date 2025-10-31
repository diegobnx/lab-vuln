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

// Verifica se é uma requisição POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $comentario_raw = trim($_POST["comentario"] ?? '');
  
  if (empty($comentario_raw)) {
    echo json_encode(['success' => false, 'error' => 'Comentário não pode estar vazio']);
    exit;
  }
  
  // ========================================
  // 🔒 MODO SEGURO - PROTEÇÃO NA EXIBIÇÃO
  // ========================================
  // ESTRATÉGIA: Salva conteúdo "cru" no banco, mas escapa na exibição
  // Isso permite demonstrar como o htmlspecialchars() protege na visualização
  $comentario = $comentario_raw; // Salva sem escapar para demonstração
  
  // Nota: A proteção real acontece no comentarios_seguro.php
  // onde htmlspecialchars() escapa o conteúdo antes de exibir
  // ========================================
  
  $usuario_id = $_SESSION['user_id'];
  $usuario_nome = $_SESSION['user_nome'];
  
  // Insere o comentário no banco (proteção acontece na exibição)
  $query = "INSERT INTO comentarios (usuario_id, usuario_nome, comentario) VALUES (?, ?, ?)";
  $stmt = mysqli_prepare($conexao, $query);
  mysqli_stmt_bind_param($stmt, "iss", $usuario_id, $usuario_nome, $comentario);
  
  if (mysqli_stmt_execute($stmt)) {
    echo json_encode([
      'success' => true,
      'message' => 'Comentário publicado com sucesso (modo seguro)!',
      'comentario_id' => mysqli_insert_id($conexao),
      'mode' => 'SEGURO - Proteção ativa na exibição com htmlspecialchars()!'
    ]);
  } else {
    echo json_encode([
      'success' => false, 
      'error' => 'Erro ao publicar comentário: ' . mysqli_stmt_error($stmt)
    ]);
  }
  
  mysqli_stmt_close($stmt);
} else {
  echo json_encode(['success' => false, 'error' => 'Método não permitido']);
}

mysqli_close($conexao);
?>
