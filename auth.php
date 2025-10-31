<?php
session_start();

// Define o cabeçalho para retornar JSON
header('Content-Type: application/json');

// Conexão com o banco de dados
$conexao = mysqli_connect("db", "root", "root", "sqli");

// Verifica se houve erro na conexão
if (mysqli_connect_errno()) {
  echo json_encode(['success' => false, 'error' => 'Erro de conexão com o banco de dados']);
  exit;
}

// Verifica se é uma requisição POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = trim($_POST["email"] ?? '');
  $senha = trim($_POST["senha"] ?? '');
  
  if (empty($email) || empty($senha)) {
    echo json_encode(['success' => false, 'error' => 'Email e senha são obrigatórios']);
    exit;
  }
  
  // Busca o usuário no banco (preparando para SQL Injection se necessário)
  $query = "SELECT id, nome, email, senha FROM usuarios WHERE email = ? AND senha = ?";
  $stmt = mysqli_prepare($conexao, $query);
  mysqli_stmt_bind_param($stmt, "ss", $email, $senha);
  mysqli_stmt_execute($stmt);
  $resultado = mysqli_stmt_get_result($stmt);
  
  if ($usuario = mysqli_fetch_assoc($resultado)) {
    // Login bem-sucedido
    $_SESSION['user_id'] = $usuario['id'];
    $_SESSION['user_nome'] = $usuario['nome'];
    $_SESSION['user_email'] = $usuario['email'];
    $_SESSION['login_time'] = date('Y-m-d H:i:s');
    
    // Gera um session_id único para demonstração
    $session_id = session_id();
    
    echo json_encode([
      'success' => true,
      'message' => 'Login realizado com sucesso!',
      'user' => [
        'id' => $usuario['id'],
        'nome' => $usuario['nome'],
        'email' => $usuario['email']
      ],
      'session_id' => $session_id
    ]);
  } else {
    echo json_encode(['success' => false, 'error' => 'Email ou senha incorretos']);
  }
  
  mysqli_stmt_close($stmt);
} else {
  echo json_encode(['success' => false, 'error' => 'Método não permitido']);
}

mysqli_close($conexao);
?>
