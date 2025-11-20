<?php
require_once __DIR__ . '/includes/conexao.php';

$result = null;
$code = '';
if ($_SERVER['REQUEST_METHOD'] === 'GET' && !empty($_GET['codigo'])) {
    $code = trim($_GET['codigo']);
    $stmt = $conn->prepare("SELECT c.codigo_verificacao, c.data_emissao, c.arquivo_pdf, p.nome, p.curso
        FROM certificados c
        LEFT JOIN participantes p ON p.id = c.participante_id
        WHERE c.codigo_verificacao = ? LIMIT 1");
    if ($stmt) {
        $stmt->bind_param('s', $code);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res && $res->num_rows > 0) {
            $result = $res->fetch_assoc();
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Verificar Certificado</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Verificar Certificado</h5>
          <form method="get" class="mb-3">
            <div class="input-group">
              <input name="codigo" class="form-control" placeholder="Código de verificação" value="<?php echo htmlspecialchars($code); ?>">
              <button class="btn btn-primary">Verificar</button>
            </div>
          </form>

          <?php if ($result === null && $code !== ''): ?>
            <div class="alert alert-danger">Código inválido.</div>
          <?php elseif ($result): ?>
            <div class="alert alert-success">Certificado válido.</div>
            <ul class="list-group mb-3">
              <li class="list-group-item"><strong>Nome:</strong> <?php echo htmlspecialchars($result['nome']); ?></li>
              <li class="list-group-item"><strong>Curso:</strong> <?php echo htmlspecialchars($result['curso']); ?></li>
              <li class="list-group-item"><strong>Emitido em:</strong> <?php echo htmlspecialchars(date('d/m/Y', strtotime($result['data_emissao']))); ?></li>
              <li class="list-group-item"><strong>Código:</strong> <?php echo htmlspecialchars($result['codigo_verificacao']); ?></li>
            </ul>
            <?php if (!empty($result['arquivo_pdf'])): ?>
              <a href="<?php echo htmlspecialchars($result['arquivo_pdf']); ?>" target="_blank" class="btn btn-success">Baixar PDF</a>
            <?php endif; ?>
          <?php endif; ?>

        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
