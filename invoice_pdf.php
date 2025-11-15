<?php
// invoice_pdf.php - server-side PDF generation using dompdf if installed
require_once 'config.php';

$session_id = intval($_GET['session_id'] ?? 0);
if (!$session_id) { echo 'Session id required'; exit; }

$stmt = $pdo->prepare("SELECT se.*, u.name as user_name, u.email as user_email, sys.name as system_name FROM sessions se JOIN users u ON se.user_id=u.id JOIN systems sys ON se.system_id=sys.id WHERE se.id = ?");
$stmt->execute([$session_id]);
$s = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$s) { echo 'Not found'; exit; }

// If Dompdf is installed via Composer autoload, use it. (Not included in zip. Optional.)
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require __DIR__ . '/vendor/autoload.php';
    $html = '<h2>Smart Cyber Café - Invoice</h2>';
    $html .= '<p>Invoice #: '.intval($s['id']).'</p>';
    $html .= '<p>Customer: '.htmlspecialchars($s['user_name']).' ('.htmlspecialchars($s['user_email']).')</p>';
    $html .= '<p>System: '.htmlspecialchars($s['system_name']).'</p>';
    $html .= '<p>Start: '.htmlspecialchars($s['start_time']).' End: '.htmlspecialchars($s['end_time']).'</p>';
    $html .= '<p>Amount: '.htmlspecialchars($s['amount']).'</p>';

    $dompdf = new \Dompdf\Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4','portrait');
    $dompdf->render();
    $dompdf->stream('invoice_'.intval($s['id']).'.pdf', ['Attachment'=>1]);
    exit;
} else {
    // dompdf not installed: redirect to printable HTML
    header('Location: invoice.php?session_id='.$session_id);
    exit;
}
