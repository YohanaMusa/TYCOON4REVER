<?php
require_once __DIR__.'/../includes/db.php';
require_once __DIR__.'/../includes/auth.php';
require_once __DIR__.'/../includes/roles.php';
require_role('admin');

$stmt = $pdo->query("SELECT us.*, u.name 
                     FROM user_sessions us 
                     JOIN users u ON us.user_id = u.id 
                     ORDER BY us.login_time DESC");
$sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
  <title>User Sessions</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
  <h3 class="mb-4">User Sessions</h3>
  <table class="table table-striped">
    <thead>
      <tr>
        <th>User</th>
        <th>Login Time</th>
        <th>Logout Time</th>
        <th>Duration</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($sessions as $s): ?>
        <tr>
          <td><?= htmlspecialchars($s['name']) ?></td>
          <td><?= $s['login_time'] ?></td>
          <td><?= $s['logout_time'] ?? '-' ?></td>
          <td>
            <?php 
              if ($s['duration']) {
                $h = floor($s['duration']/3600);
                $m = floor(($s['duration']%3600)/60);
                $s2 = $s['duration']%60;
                echo sprintf("%02dh %02dm %02ds", $h,$m,$s2);
              } else {
                echo "Online...";
              }
            ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</body>
</html>
