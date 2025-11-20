<?php include 'includes/conexao.php'; include 'includes/header.php'; ?>



<!-- Main Container -->
<div class="row justify-content-center">
  <div class="col-md-6">
    <!-- Search Form Card -->
    <div class="card shadow-md border-0 fade-in">
      <div class="card-header bg-primary bg-opacity-10 py-4">
        <h5 class="card-title mb-0 text-primary">
          <i class="bi bi-search"></i> Buscar Certificado
        </h5>
      </div>
      
      <form method="GET" class="needs-validation" novalidate>
        <div class="card-body p-4">
          <div class="mb-3">
            <label for="codigoInput" class="form-label fw-bold">Código de Verificação</label>
            <input 
              type="text" 
              id="codigoInput"
              name="codigo" 
              class="form-control form-control-lg" 
              placeholder="Ex: CERT-123456789"
              required
              autocomplete="off"
            >
            <div class="invalid-feedback">
              Por favor, digite um código válido.
            </div>
          </div>
        </div>

        <div class="card-footer bg-light py-3 px-4">
          <button type="submit" class="btn btn-primary btn-lg w-100">
            <i class="bi bi-shield-check"></i> Verificar Autenticidade
          </button>
        </div>
      </form>
    </div>

    <!-- Results Section -->
    <?php
  if (isset($_GET['codigo'])) {
    // trim input; escape only when outputting
    $codigo = trim($_GET['codigo']);

    // use a prepared statement to avoid SQL injection
    $cert = null;
    $stmt = $conn->prepare("SELECT * FROM certificados WHERE codigo_verificacao = ?");
    if ($stmt) {
      $stmt->bind_param('s', $codigo);
      $stmt->execute();
      $res = $stmt->get_result();
      if ($res && $res->num_rows > 0) {
        $cert = $res->fetch_assoc();
      }
      $stmt->close();
    }

    if (!empty($cert)) {
      ?>
            <!-- Success Alert -->
            <div class="alert alert-success alert-dismissible fade show mt-4 slide-in-down" role="alert">
              <div class="d-flex align-items-start gap-3">
                <i class="bi bi-check-circle-fill fs-5 flex-shrink-0"></i>
                <div class="flex-grow-1">
                  <h5 class="alert-heading mb-2">✅ Certificado Válido</h5>
                  <p class="mb-0">Este é um certificado autêntico emitido pelo Sistema de Certificados Online.</p>
                </div>
              </div>
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>

            <!-- Certificate Details Card -->
            <div class="card shadow-md border-0 mt-4 fade-in">
              <div class="card-header bg-success bg-opacity-10 py-4">
                <h5 class="card-title mb-0 text-success">
                  <i class="bi bi-file-earmark-check"></i> Detalhes do Certificado
                </h5>
              </div>

              <div class="card-body p-4">
                <div class="row mb-3">
                  <div class="col-sm-4">
                    <small class="text-muted d-block">Nome do Participante</small>
                    <strong class="d-block text-primary"><?php echo htmlspecialchars($cert['nome']); ?></strong>
                  </div>
                  <div class="col-sm-4">
                    <small class="text-muted d-block">Curso Realizado</small>
                    <strong class="d-block text-success"><?php echo htmlspecialchars($cert['curso']); ?></strong>
                  </div>
                  <div class="col-sm-4">
                    <small class="text-muted d-block">Data de Emissão</small>
                    <strong class="d-block text-info"><?php echo date('d/m/Y', strtotime($cert['data_emissao'])); ?></strong>
                  </div>
                </div>

                <hr class="my-4">

                <div class="mb-3">
                  <small class="text-muted d-block mb-2">Código de Verificação</small>
                  <code class="bg-light p-2 rounded d-block"><?php echo htmlspecialchars($cert['codigo_verificacao']); ?></code>
                </div>
              </div>

              <div class="card-footer bg-light py-3 px-4">
                <a href="<?php echo htmlspecialchars($cert['arquivo_pdf']); ?>" target="_blank" class="btn btn-success w-100">
                  <i class="bi bi-download"></i> Baixar Certificado em PDF
                </a>
              </div>
            </div>
            <?php
        } else {
            ?>
            <!-- Error Alert -->
            <div class="alert alert-danger alert-dismissible fade show mt-4 slide-in-down" role="alert">
              <div class="d-flex align-items-start gap-3">
                <i class="bi bi-exclamation-circle-fill fs-5 flex-shrink-0"></i>
                <div class="flex-grow-1">
                  <h5 class="alert-heading mb-2">❌ Certificado Não Encontrado</h5>
                  <p class="mb-0">O código de verificação digitado é inválido ou não existe em nosso sistema.</p>
                  <small class="d-block mt-2">Verifique se digitou o código corretamente e tente novamente.</small>
                </div>
              </div>
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>

            <!-- Suggestion Card -->
            <div class="card shadow-sm border-0 mt-4 fade-in">
              <div class="card-body p-4 text-center">
                <i class="bi bi-lightbulb fs-3 text-warning mb-3 d-block"></i>
                <h6 class="fw-bold mb-2">Dica</h6>
                <p class="text-muted small mb-0">Copie e cole o código exatamente como aparece no seu certificado PDF.</p>
              </div>
            </div>
            <?php
        }
    }
    ?>
  </div>
</div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Custom Script -->
<script src="/certificados_online/assets/js/script.js"></script>
</body>
</html>
