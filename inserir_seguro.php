<?php
// 🔒 PROTEÇÃO: Verifica se o usuário está logado
require_once 'auth_guard.php';

// Define o cabeçalho para retornar JSON
header('Content-Type: application/json');

// Conexão com o banco de dados usando mysqli
$conexao = mysqli_connect("db", "root", "root", "sqli");

// Verifica se houve erro na conexão com o banco de dados
if (mysqli_connect_errno()) {
  echo json_encode(['error' => 'Não foi possível conectar no banco de dados: ' . mysqli_connect_error()]);
  exit;
}

// Verifica se o formulário de inserção foi submetido
if ($_SERVER["REQUEST_METHOD"] == "POST") {

  // Recebe as entradas do usuário
  $nome = $_POST["nome"] ?? '';
  $email = $_POST["email"] ?? '';
  $senha = $_POST["senha"] ?? '';

  // Usa declaração preparada para evitar SQL Injection
  $stmt = mysqli_prepare($conexao, "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
  if (!$stmt) {
    echo json_encode(['error' => 'Erro ao preparar statement: ' . mysqli_error($conexao)]);
    exit;
  }

  mysqli_stmt_bind_param($stmt, "sss", $nome, $email, $senha);

  if (mysqli_stmt_execute($stmt)) {
    echo json_encode([
      'success' => true,
      'message' => 'Usuário adicionado com sucesso (seguro)!',
      'usuario' => [
        'nome' => $nome,
        'email' => $email
      ]
    ]);
  } else {
    echo json_encode([
      'success' => false,
      'error' => 'Erro ao adicionar usuário: ' . mysqli_stmt_error($stmt)
    ]);
  }
  
  mysqli_close($conexao);
  exit();
}

// Fecha a conexão com o banco de dados
mysqli_close($conexao);
?>


