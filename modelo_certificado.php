<?php
// modelo_certificado.php
// Expects variables in scope: $nome, $curso, $data_emissao, $codigo, $qr_base64, $logo_base64
// Outputs an HTML fragment for the certificate (suitable for DOMPDF)
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body{
      font-family: Arial, Helvetica, sans-serif;
      color:#333;
      margin:0;
      padding:0;
      background:#f8f9fa;
    }
    .certificate{
      max-width:900px;
      margin:40px auto;
      padding:40px 32px;
      box-sizing:border-box;
      border:12px solid #e6f0fa;
      background:#fff;
      border-radius:18px;
      box-shadow:0 8px 32px rgba(0,0,0,0.08);
      display:flex;
      flex-direction:column;
      align-items:center;
    }
    .header{width:100%;display:flex;align-items:center;gap:20px;justify-content:center;}
    .logo{width:90px}
    .title{flex:1; text-align:center}
    .title h1{margin:0; font-size:32px; color:#0d6efd; letter-spacing:1px;}
    .subtitle{margin-top:6px; color:#666; font-size:18px;}
    .body{margin-top:40px; text-align:center; width:100%;}
    .recipient{font-size:30px; font-weight:700; color:#0b5ed7; margin-bottom:10px;}
    .course{font-size:20px; color:#333; margin-top:8px; margin-bottom:18px;}
    .meta{margin-top:30px; display:flex; justify-content:center; align-items:center; gap:40px;}
    .meta .left{font-size:16px; color:#555}
    .meta .right{text-align:right; font-size:16px;}
    .footer{margin-top:36px; width:100%; display:flex; justify-content:space-between; align-items:center;}
    .qr{width:90px}
    .qr-inline svg{width:90px;height:90px;}
    .code{font-family: monospace; background:#f8f9fa; padding:6px 10px; border-radius:6px; display:inline-block; font-size:15px;}
    .sign{font-family: cursive; font-size:18px; color:#333}
    @media (max-width:700px){
      .certificate{padding:16px 4px;}
      .title h1{font-size:22px;}
      .recipient{font-size:22px;}
      .course{font-size:16px;}
      .meta{gap:10px;}
      .footer{flex-direction:column; gap:18px;}
    }
  </style>
</head>
<body>
  <div class="certificate">
    <div class="header">
      <div class="logo">
        <?php if (!empty($logo_base64)): ?>
          <img src="data:image/png;base64,<?php echo $logo_base64; ?>" style="width:100%" alt="Logo">
        <?php else: ?>
          <div style="width:90px;height:60px;background:#e9f2ff;border-radius:6px"></div>
        <?php endif; ?>
      </div>
      <div class="title">
        <h1>Certificado de Participação</h1>
        <div class="subtitle">Certificamos que concluiu com êxito o curso descrito abaixo</div>
      </div>
      <div style="width:90px"></div>
    </div>

    <div class="body">
      <div style="margin-top:30px">Conferimos o presente certificado a</div>
      <div class="recipient"><?php echo htmlspecialchars($nome); ?></div>
      <div class="course">pelo curso: <strong><?php echo htmlspecialchars($curso); ?></strong></div>

      <div class="meta">
        <div class="left">
          Emitido em: <strong><?php echo htmlspecialchars($data_emissao); ?></strong>
        </div>
        <div class="right">
          <div class="code">Código: <?php echo htmlspecialchars($codigo); ?></div>
        </div>
      </div>
    </div>

    <div class="footer">
      <div style="text-align:left;">
        <div class="sign">Assinatura Fictícia</div>
        <div style="font-size:12px;color:#666">Coordenador</div>
      </div>

      <div style="text-align:center;">
        <?php if (!empty($qr_svg)): ?>
          <div class="qr-inline" style="margin:10px auto; border:2px solid #0d6efd; border-radius:8px; background:#fff; padding:6px; display:inline-block;">
            <?php echo $qr_svg; ?>
          </div>
        <?php else: ?>
          <div style="font-size:12px;color:#c00;">QR não gerado</div>
        <?php endif; ?>
      </div>

      <div style="text-align:right; width:140px;">
        <div style="font-size:12px;color:#999">Organização</div>
      </div>
    </div>
  </div>
</body>
</html>
