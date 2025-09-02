<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/roles.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/db.php';
require_login();
require_role('admin');

// Mark all as read when admin opens messages page
$pdo->query("UPDATE messages SET is_read = 1 WHERE is_read = 0");

include __DIR__ . '/../includes/header.php';
?>
<h2><i class="fa fa-envelope"></i> Messages 
  <span class="badge bg-danger" id="unreadBadge">0</span>
</h2>

<div class="card p-3 shadow-sm">
  <table class="table table-striped" id="messagesTable">
    <thead class="table-dark">
      <tr>
        <th>When</th>
        <th>Order</th>
        <th>From</th>
        <th>Message</th>
      </tr>
    </thead>
    <tbody id="messagesBody"></tbody>
  </table>
</div>

<audio id="notifySound" src="https://actions.google.com/sounds/v1/alarms/beep_short.ogg" preload="auto"></audio>

<script>
let lastMessageId = 0;

function loadMessages() {
  fetch("messages_api.php")
    .then(res => res.json())
    .then(data => {
      let html = "";
      let maxId = lastMessageId;

      data.messages.forEach(m => {
        html += `
          <tr class="${m.is_read == 0 ? 'table-warning' : ''}">
            <td>${m.created_at}</td>
            <td>#${m.order_id}</td>
            <td>${m.sender ?? 'Unknown'}</td>
            <td>${m.message}</td>
          </tr>
        `;
        if (m.id > maxId) {
          maxId = m.id;
        }
      });

      document.getElementById("messagesBody").innerHTML = html;
      document.getElementById("unreadBadge").innerText = data.unread;

      if (maxId > lastMessageId && lastMessageId !== 0) {
        document.getElementById("notifySound").play();
      }
      lastMessageId = maxId;
    });
}

loadMessages();
setInterval(loadMessages, 5000);
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
