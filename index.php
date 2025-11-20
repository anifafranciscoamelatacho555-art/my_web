<?php
require_once __DIR__ . '/includes/conexao.php';

// Handle participant registration
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $curso = trim($_POST['curso'] ?? '');

    if ($nome === '' || $email === '' || $curso === '') {
        $message = 'Por favor preencha todos os campos.';
  } else {
    $stmt = $conn->prepare('INSERT INTO participantes (nome, email, curso) VALUES (?, ?, ?)');
    if ($stmt) {
      $stmt->bind_param('sss', $nome, $email, $curso);
      if ($stmt->execute()) {
        $stmt->close();
        header('Location: index.php');
        exit;
      } else {
        // handle duplicate email (unique constraint)
        if ($stmt->errno === 1062) {
          $message = 'E-mail já cadastrado.';
        } else {
          $message = 'Erro ao inserir participante: ' . htmlspecialchars($stmt->error);
        }
        $stmt->close();
      }
    } else {
      $message = 'Erro ao preparar inserção.';
    }
  }
}

// Fetch participants
$participants = [];
$res = $conn->query('SELECT id, nome, email, curso FROM participantes ORDER BY id DESC');
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $participants[] = $row;
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Gerador de Certificados</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="row mb-4">
    <div class="col-md-8">
      <h1 class="h3">Gerador de Certificados</h1>
      <p class="text-muted">Cadastre participantes e gere certificados em PDF com QR Code.</p>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-md-5">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Cadastrar Participante</h5>
          <?php if ($message): ?>
            <div class="alert alert-warning"><?php echo htmlspecialchars($message); ?></div>
          <?php endif; ?>
          <form method="post">
            <div class="mb-3">
              <label class="form-label">Nome</label>
              <input name="nome" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">E-mail</label>
              <input name="email" type="email" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Curso</label>
              <input name="curso" class="form-control" required>
            </div>
            <button class="btn btn-primary"><i class="fa fa-plus"></i> Cadastrar</button>
          </form>
        </div>
      </div>
    </div>

    <div class="col-md-7">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Participantes</h5>
          <?php if (empty($participants)): ?>
            <p class="text-muted">Nenhum participante cadastrado ainda.</p>
          <?php else: ?>
            <div class="table-responsive">
              <table class="table table-striped table-sm">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Curso</th>
                    <th></th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($participants as $p): ?>
                    <tr>
                      <td><?php echo (int)$p['id']; ?></td>
                      <td><?php echo htmlspecialchars($p['nome']); ?></td>
                      <td><?php echo htmlspecialchars($p['email']); ?></td>
                      <td><?php echo htmlspecialchars($p['curso']); ?></td>
                      <td class="text-end">
                        <a href="gerar_certificado.php?participante_id=<?php echo (int)$p['id']; ?>" class="btn btn-sm btn-primary">
                          <i class="fa fa-file-pdf"></i> Gerar Certificado
                        </a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php include("includes/header.php"); ?>




</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Custom Script -->
<script src="/certificados_online/assets/js/script.js"></script>
</body>
</html>
