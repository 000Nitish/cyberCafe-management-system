<?php
require_once '../config.php';
require_once '../functions.php';

if (!isLoggedIn() || isAdmin()) { header('Location: ../login.php'); exit; }

$userId = $_SESSION['user_id'];
$systems = getAvailableSystems();
$active = getActiveSessionByUser($userId);

if ($active) {
    $stmt = $pdo->prepare("SELECT s.*, sys.name AS system_name FROM sessions s JOIN systems sys ON s.system_id=sys.id WHERE s.id = ?");
    $stmt->execute([$active['id']]);
    $active = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<!doctype html>
<html>
<head>
  <title>Customer Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script>
  function startTimer(startIso){
    let start = new Date(startIso);
    function update(){
      let now = new Date();
      let diff = Math.floor((now - start)/1000);
      let mins = Math.floor(diff/60);
      let secs = diff%60;
      document.getElementById('timer').innerText = mins + 'm ' + secs + 's';
    }
    update(); setInterval(update,1000);
  }
  </script>
</head>
<body class="container py-4">
  <div class="d-flex justify-content-between">
    <h3>Welcome, <?=htmlspecialchars($_SESSION['name'])?></h3>
    <div><a href="../logout.php" class="btn btn-sm btn-secondary">Logout</a></div>
  </div>

  <?php if ($active): ?>
    <div class="card my-3">
      <div class="card-body">
        <h5>Active Session - <?=htmlspecialchars($active['system_name'])?></h5>
        <p>Started at: <?=htmlspecialchars($active['start_time'])?></p>
        <p>Elapsed: <span id="timer"></span></p>
        <form method="post" action="stop_session.php">
          <input type="hidden" name="session_id" value="<?=intval($active['id'])?>">
          <button class="btn btn-danger">Stop Session</button>
        </form>
        <a class="btn btn-outline-primary mt-2" href="../invoice.php?session_id=<?=intval($active['id'])?>" target="_blank">View Receipt</a>
      </div>
    </div>
    <script>startTimer('<?=htmlspecialchars($active['start_time'])?>');</script>
  <?php else: ?>
    <h5>Available Systems</h5>
    <div class="row">
      <?php foreach($systems as $s): ?>
        <div class="col-md-3">
          <div class="card mb-2">
            <div class="card-body">
              <h6><?=htmlspecialchars($s['name'])?></h6>
              <p>Status: <?=htmlspecialchars($s['status'])?></p>
              <?php if ($s['status'] === 'available'): ?>
                <form method="post" action="start_session.php">
                  <input type="hidden" name="system_id" value="<?=intval($s['id'])?>">
                  <button class="btn btn-success btn-sm">Start Session</button>
                </form>
              <?php else: ?>
                <button class="btn btn-secondary btn-sm" disabled>Occupied</button>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</body>
</html>
