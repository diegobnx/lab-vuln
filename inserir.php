<?php
// 🔒 PROTEÇÃO: Verifica se o usuário está logado
require_once 'auth_guard.php';

// Define o cabeçalho para retornar JSON
header('Content-Type: application/json');

// Conexão com o banco de dados
$conexao = mysqli_connect("db", "root", "root", "sqli");

// Verifica se houve erro na conexão com o banco de dados
if (mysqli_connect_errno()) {
  echo json_encode(['error' => 'Não foi possível conectar no banco de dados: ' . mysqli_connect_error()]);
  exit;
}

// Verifica se o formulário de inserção foi submetido
if ($_SERVER["REQUEST_METHOD"] == "POST") {

  // Recebe as entradas do usuário do formulário e as sanitiza
  $nome = mysqli_real_escape_string($conexao, $_POST["nome"]);
  $email = mysqli_real_escape_string($conexao, $_POST["email"]);
  $senha = mysqli_real_escape_string($conexao, $_POST["senha"]);

  // Insere os valores do usuário no banco de dados usando uma declaração preparada
  $stmt = mysqli_prepare($conexao, "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
  mysqli_stmt_bind_param($stmt, "sss", $nome, $email, $senha);
  
  if (mysqli_stmt_execute($stmt)) {
    // Retorna sucesso em JSON
    echo json_encode([
      'success' => true,
      'message' => 'Usuário adicionado com sucesso!',
      'usuario' => [
        'nome' => $nome,
        'email' => $email
      ]
    ]);
  } else {
    // Retorna erro em JSON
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
