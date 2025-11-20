<?php
require_once __DIR__ . '/includes/conexao.php';
require_once __DIR__ . '/vendor/autoload.php';

use Dompdf\Dompdf;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

// Expect participante_id via GET
$pid = isset($_GET['participante_id']) ? (int)$_GET['participante_id'] : 0;
if ($pid <= 0) {
  http_response_code(400);
  die('ID do participante inválido.');
}

// fetch participant
$stmt = $conn->prepare('SELECT id, nome, email, curso FROM participantes WHERE id = ?');
if (! $stmt) {
  http_response_code(500);
  die('Erro interno (prepare).');
}
$stmt->bind_param('i', $pid);
$stmt->execute();
$res = $stmt->get_result();
if (! $res || $res->num_rows === 0) {
  http_response_code(404);
  die('Participante não encontrado.');
}
$participant = $res->fetch_assoc();
$stmt->close();

$nome = $participant['nome'];
$curso = $participant['curso'];
$data_emissao = date('d/m/Y');

// generate unique verification code: Letter + 4 digits
function generate_code($conn) {
  do {
    $letter = chr(random_int(65, 90));
    $digits = str_pad((string)random_int(0, 9999), 4, '0', STR_PAD_LEFT);
    $code = $letter . $digits;
    $stmt = $conn->prepare('SELECT id FROM certificados WHERE codigo_verificacao = ? LIMIT 1');
    if (!$stmt) return $code;
    $stmt->bind_param('s', $code);
    $stmt->execute();
    $stmt->store_result();
    $exists = $stmt->num_rows > 0;
    $stmt->close();
  } while ($exists);
  return $code;
}

$codigo = generate_code($conn);

// insert row in certificados (arquivo_pdf updated later)
$stmt = $conn->prepare('INSERT INTO certificados (participante_id, codigo_verificacao, data_emissao, arquivo_pdf) VALUES (?, ?, NOW(), ?)');
if (! $stmt) {
  http_response_code(500);
  die('Erro ao preparar inserção do certificado.');
}
$arquivo_placeholder = '';
$stmt->bind_param('iss', $pid, $codigo, $arquivo_placeholder);
$stmt->execute();
$cert_id = $stmt->insert_id;
$stmt->close();

// build verification URL
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
$verifyUrl = $scheme . '://' . $host . $basePath . '/verificar.php?codigo=' . urlencode($codigo);

// generate QR as SVG (no GD required)
$options = new QROptions([
    'version'    => 5,
    'outputType' => QRCode::OUTPUT_MARKUP_SVG,
    'eccLevel'   => QRCode::ECC_L,
    'scale'      => 5,
]);
$qrcode = new QRCode($options);
$qr_svg = $qrcode->render($verifyUrl);

// embed logo as base64 so Dompdf can render it reliably
$logo_base64 = '';
$logoPath = __DIR__ . '/assets/img/logo.png';
if (is_file($logoPath)) {
    $logo_base64 = base64_encode(file_get_contents($logoPath));
}

// build certificate HTML by including template with variables
ob_start();
// Pass all required variables to the template
include __DIR__ . '/modelo_certificado.php';
$html = ob_get_clean();

// render PDF with Dompdf
$dompdf = new Dompdf();
$dompdf->setPaper('A4', 'landscape');
$dompdf->loadHtml($html);
$dompdf->render();
$pdfOutput = $dompdf->output();

// ensure certificados directory exists
$outDir = __DIR__ . '/certificados';
if (!is_dir($outDir)) mkdir($outDir, 0755, true);

$filename = 'cert_' . $codigo . '.pdf';
$filePath = $outDir . '/' . $filename;
file_put_contents($filePath, $pdfOutput);

// update certificado row with arquivo_pdf relative path
$relativePath = 'certificados/' . $filename;
$stmt = $conn->prepare('UPDATE certificados SET arquivo_pdf = ? WHERE id = ?');
if ($stmt) {
  $stmt->bind_param('si', $relativePath, $cert_id);
  $stmt->execute();
  $stmt->close();
}

// stream the generated PDF to force download while keeping a saved copy
$dompdf->stream($filename, ['Attachment' => 1]);
exit;
