<?php
// invoice.php - prints invoice/receipt for a session
require_once 'config.php';
if (!isLoggedIn()) { /* allow admin or customer to view */ }

// get session
$session_id = intval($_GET['session_id'] ?? 0);
if (!$session_id) { echo 'Session id required'; exit; }

$stmt = $pdo->prepare("SELECT se.*, u.name as user_name, u.email as user_email, sys.name as system_name FROM sessions se JOIN users u ON se.user_id=u.id JOIN systems sys ON se.system_id=sys.id WHERE se.id = ?");
$stmt->execute([$session_id]);
$s = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$s) { echo 'Not found'; exit; }

$rate = floatval(getSetting('rate_per_minute') ?? 0.5);
?>
<!doctype html>
<html>
<head>
  <title>Invoice #<?=intval($s['id'])?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    @media print {
      .no-print { display: none; }
    }
    .invoice-box { border:1px solid #ddd; padding:20px; }
  </style>
</head>
<body class="container py-4">
  <div class="invoice-box">
    <div class="d-flex justify-content-between">
      <div>
        <h4>Smart Cyber Café</h4>
        <div>Address: Example Street</div>
        <div>Email: admin@cafe.local</div>
      </div>
      <div>
        <h5>Invoice</h5>
        <div>Invoice #: <?=intval($s['id'])?></div>
        <div>Date: <?=htmlspecialchars($s['created_at'])?></div>
      </div>
    </div>

    <hr>
    <div>
      <strong>Customer:</strong> <?=htmlspecialchars($s['user_name'])?> (<?=htmlspecialchars($s['user_email'])?>)<br>
      <strong>System:</strong> <?=htmlspecialchars($s['system_name'])?><br>
      <strong>Start:</strong> <?=htmlspecialchars($s['start_time'])?><br>
      <strong>End:</strong> <?=htmlspecialchars($s['end_time'] ?? '---')?><br>
      <strong>Duration (min):</strong> <?=htmlspecialchars($s['duration_minutes'] ?? '---')?><br>
      <strong>Rate/min:</strong> <?=number_format($rate,2)?><br>
      <h4 class="mt-3">Amount: <?= $s['amount'] !== null ? number_format($s['amount'],2) : '---' ?></h4>
    </div>

    <div class="mt-3 no-print">
      <button class="btn btn-primary" onclick="window.print()">Print / Save as PDF</button>
      <?php /* Server-side PDF: if dompdf is installed (not included), generate PDF */ ?>
      <a class="btn btn-secondary" href="invoice_pdf.php?session_id=<?=intval($s['id'])?>">Download PDF (server)</a>
    </div>
  </div>
</body>
</html>
