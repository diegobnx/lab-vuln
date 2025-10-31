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

// Verifica se o formulário de busca foi submetido
if ($_SERVER["REQUEST_METHOD"] == "GET") {

  // ========================================
  // ❌ VULNERABILIDADE - SQL INJECTION
  // ========================================
  // PROBLEMA CRÍTICO: Concatenação direta na query SQL
  // - Input do usuário vai direto para a string SQL
  // - Permite SQL Injection: UNION SELECT * FROM usuarios (bypass authentication)
  // - Permite file operations: UNION SELECT payload INTO OUTFILE para criar webshells
  $nome = $_GET["nome"];
  $query = "SELECT * FROM usuarios WHERE nome LIKE '%{$nome}%'";
  // ⚠️ $nome pode conter: ; DROP TABLE usuarios;-- (SQL malicioso)
  // ========================================
  
  // Desabilita exibição de erros para capturar via mysqli_error
  mysqli_report(MYSQLI_REPORT_OFF);
  
  $resultado = mysqli_query($conexao, $query);
  
  // Se houve erro na query, retorna o erro em JSON
  if (!$resultado) {
    $error = mysqli_error($conexao);
    
    // Verifica se é um erro de INTO OUTFILE ou DUMPFILE (que pode ser sucesso)
    if (strpos($query, 'INTO OUTFILE') !== false || strpos($query, 'INTO DUMPFILE') !== false) {
      // Se contém INTO OUTFILE/DUMPFILE, pode ter sido executado com sucesso
      echo json_encode([
        'success' => true,
        'message' => 'Arquivo criado com sucesso! Verifique se o arquivo foi criado no servidor.',
        'query' => $query,
        'usuarios' => [],
        'total' => 0,
        'file_operation' => true
      ]);
    } else {
      echo json_encode([
        'success' => false,
        'error' => 'Erro SQL: ' . $error,
        'query' => $query,
        'usuarios' => [],
        'total' => 0,
        'debug' => 'Query executada: ' . $query
      ]);
    }
    mysqli_close($conexao);
    exit;
  }

  // Prepara os resultados em formato JSON
  $usuarios = [];
  if (mysqli_num_rows($resultado) > 0) {
    while ($row = mysqli_fetch_assoc($resultado)) {
      // Retorna todas as colunas disponíveis
      $usuario = [];
      foreach ($row as $coluna => $valor) {
        $usuario[$coluna] = $valor;
      }
      $usuarios[] = $usuario;
    }
  }

  // Retorna os resultados em JSON
  echo json_encode([
    'success' => true,
    'usuarios' => $usuarios,
    'total' => count($usuarios)
  ]);

  // Fecha a conexão com o banco de dados
  mysqli_close($conexao);
}
?>