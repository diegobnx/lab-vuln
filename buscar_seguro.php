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

// Verifica se o formulário de busca foi submetido
if ($_SERVER["REQUEST_METHOD"] == "GET") {

  // Recebe o nome de busca do usuário
  $nome = $_GET["nome"] ?? '';

  // Consulta segura usando prepared statements e LIKE com wildcard
  $stmt = mysqli_prepare($conexao, "SELECT nome, email FROM usuarios WHERE nome LIKE ?");
  if (!$stmt) {
    echo json_encode(['error' => 'Erro ao preparar statement: ' . mysqli_error($conexao)]);
    exit;
  }

  $like = "%" . $nome . "%";
  mysqli_stmt_bind_param($stmt, "s", $like);
  mysqli_stmt_execute($stmt);
  $resultado = mysqli_stmt_get_result($stmt);

  // Prepara os resultados em formato JSON
  $usuarios = [];
  if ($resultado && mysqli_num_rows($resultado) > 0) {
    while ($row = mysqli_fetch_assoc($resultado)) {
      $usuarios[] = [
        'nome' => $row["nome"],
        'email' => $row["email"]
      ];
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


