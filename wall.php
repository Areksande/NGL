<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "confusion_wall";
$conn = mysqli_connect($servername, $username, $password, $dbname);
session_start();

if (!$conn) {
  die("Connection failed" . mysqli_connect_error());
}

if (!isset($_SESSION['username'])) {
  header("Location: ../index.php");
  exit;
}
//need ito kasi sa pagheck ng box if anonymous ka nneed muna i define yung variable 
if (isset($_GET['sent'])) {
  $sender = isset($_POST['anony']) ? 'Anonymous' : ($_POST['sender_username'] ?? 'Unknown');
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Confusion Wall</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    :root {
      --bg: #0f1724;
      --accent: rgba(255, 255, 255, 0.95);
      --glass-bg: rgba(255, 255, 255, 0.08);
      --glass-border: rgba(255, 255, 255, 0.18);
      --soft-shadow: 0 8px 30px rgba(2, 6, 23, 0.6);
      --glass-blur: 12px;
      --primary: #6366f1;
      --success: #10b981;
      --warning: #f59e0b;
    }

    body {
      margin: 0;
      background: radial-gradient(1200px 600px at 10% 10%, rgba(99, 102, 241, 0.1), transparent),
        radial-gradient(900px 500px at 90% 90%, rgba(56, 189, 248, 0.08), transparent),
        var(--bg);
      font-family: 'Inter', system-ui;
      color: white;
      overflow-x: hidden;
      min-height: 100vh;
    }

    .top-right {
      position: fixed;
      top: 20px;
      right: 20px;
      display: flex;
      gap: 10px;
      z-index: 300;
      opacity: 0;
      transform: translateY(-10px);
      animation: fadeInDown 0.6s ease forwards;
      animation-delay: 0.2s;
    }

    .top-right a {
      background: rgba(255, 255, 255, 0.15);
      border: 1px solid rgba(255, 255, 255, 0.25);
      color: white;
      padding: 10px 16px;
      border-radius: 10px;
      backdrop-filter: blur(10px);
      text-decoration: none;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 6px;
      transition: transform 0.2s, background 0.2s, box-shadow 0.3s;
    }

    .top-right a:hover {
      background: rgba(255, 255, 255, 0.25);
      transform: translateY(-3px) scale(1.05);
      box-shadow: 0 0 15px rgba(255, 255, 255, 0.6), 0 0 25px rgba(0, 255, 255, 0.3), 0 0 35px rgba(255, 0, 255, 0.3);
    }

    .top-right svg {
      width: 16px;
      height: 16px;
      fill: white;
    }

    .notes-layer {
      position: fixed;
      inset: 0;
      pointer-events: none;
      z-index: 10;
    }

    .account-card {
      background: var(--glass-bg);
      backdrop-filter: blur(var(--glass-blur));
      border: 1px solid var(--glass-border);
      border-radius: 16px;
      padding: 20px;
      margin: 20px auto;
      max-width: 300px;
      text-align: center;
      box-shadow: var(--soft-shadow);
    }

    .account-card img {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.15);
      margin-bottom: 15px;
      border: 2px solid var(--glass-border);
      padding: 8px;
    }

    .account-card p {
      margin: 8px 0;
      font-size: 16px;
    }

    .note {
      position: absolute;
      padding: 12px;
      width: 120px;
      min-height: 110px;
      border-radius: 8px;
      font-size: 13px;
      font-weight: 600;
      color: #07111a;
      display: flex;
      flex-direction: column;
      gap: 6px;
      box-shadow: 0 14px 40px rgba(2, 6, 23, 0.45);
      opacity: 0.95;
      transition: transform .3s;
    }

    .c1 {
      background: #FFEDD5
    }

    .c2 {
      background: #FCE7F3
    }

    .c3 {
      background: #E6FFFA
    }

    .c4 {
      background: #FEF3C7
    }

    .c5 {
      background: #E8F0FF
    }

    .header {
      text-align: center;
      padding: 40px 20px 10px;
      z-index: 100;
      position: relative;
      opacity: 0;
      transform: translateY(20px);
      animation: fadeInUp 0.6s ease forwards;
      animation-delay: 0.3s;
    }

    h1 {
      font-size: 42px;
      text-transform: uppercase;
      position: relative;
      font-weight: 900;
      text-shadow: 0 0 8px #ff6b6b, 0 0 22px #ff735b, 0 0 38px #ff735b;
    }

    h1::before,
    h1::after {
      content: attr(data-text);
      position: absolute;
      left: 0;
      top: 0;
    }

    h1::before {
      left: 2px;
      text-shadow: -2px 0 #00eaff;
      animation: gl1 3s infinite linear alternate;
    }

    h1::after {
      left: -2px;
      text-shadow: -2px 0 #ff3bff;
      animation: gl2 2.8s infinite linear alternate-reverse;
    }

    @keyframes gl1 {
      0% {
        clip-path: inset(0 0 70% 0)
      }

      50% {
        clip-path: inset(20% 0 30% 0)
      }

      100% {
        clip-path: inset(0 0 0 0)
      }
    }

    @keyframes gl2 {
      0% {
        clip-path: inset(30% 0 40% 0)
      }

      50% {
        clip-path: inset(5% 0 80% 0)
      }

      100% {
        clip-path: inset(0 0 0 0)
      }
    }

    .wall {
      width: 100%;
      max-width: 800px;
      margin: 0 auto;
      padding: 20px 18px 80px;
      position: relative;
      z-index: 200;
    }

    .post {
      background: rgba(255, 255, 255, 0.05);
      backdrop-filter: blur(20px);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 16px;
      padding: 24px;
      margin-bottom: 24px;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
      transition: all 0.3s ease;
      opacity: 0;
      transform: translateY(20px);
      animation: fadeInUp 0.5s ease forwards;
      position: relative;
      overflow: hidden;
    }

    .post::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 1px;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    }

    .post:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 40px rgba(0, 0, 0, 0.4);
      border-color: rgba(255, 255, 255, 0.2);
    }

    .post-header {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      margin-bottom: 16px;
      padding-bottom: 12px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .post small {
      font-size: 12px;
      opacity: 0.75;
      margin-top: 6px;
      display: block;
    }

    .sender-info {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .anonymous-badge {
      background: linear-gradient(135deg, #8b5cf6, #6366f1);
      padding: 4px 12px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .sender-badge {
      background: linear-gradient(135deg, #10b981, #059669);
      padding: 4px 12px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: 600;
    }

    .message-content {
      font-size: 16px;
      line-height: 1.6;
      margin-bottom: 20px;
      color: rgba(255, 255, 255, 0.9);
      background: rgba(255, 255, 255, 0.05);
      padding: 16px;
      border-radius: 12px;
      border-left: 3px solid var(--primary);
    }

    .post-footer {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-top: 20px;
    }

    .timestamp {
      font-size: 12px;
      color: rgba(255, 255, 255, 0.6);
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .btn-rep {
      background: linear-gradient(135deg, var(--primary), #4f46e5);
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 10px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      gap: 8px;
      box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
    }

    .btn-rep:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(99, 102, 241, 0.4);
      background: linear-gradient(135deg, #4f46e5, #4338ca);
    }

    .empty-state {
      text-align: center;
      padding: 60px 20px;
      background: rgba(255, 255, 255, 0.05);
      backdrop-filter: blur(20px);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 16px;
      margin: 20px 0;
    }

    .empty-state h3 {
      font-size: 24px;
      margin-bottom: 12px;
      color: rgba(255, 255, 255, 0.9);
    }

    .empty-state p {
      color: rgba(255, 255, 255, 0.7);
      margin-bottom: 20px;
    }

    .btn-send {
      background: linear-gradient(135deg, var(--success), #059669);
      color: white;
      border: none;
      padding: 12px 24px;
      border-radius: 10px;
      font-weight: 600;
      cursor: pointer;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      transition: all 0.3s ease;
    }

    .btn-send:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
    }

    /* User Table Styles */
    .users-section {
      width: 100%;
      max-width: 1000px;
      margin: 40px auto;
      padding: 0 20px;
      position: relative;
      z-index: 200;
    }

    .section-title {
      font-size: 28px;
      margin-bottom: 20px;
      text-align: center;
      color: rgba(255, 255, 255, 0.9);
      position: relative;
    }

    .section-title::after {
      content: '';
      position: absolute;
      bottom: -8px;
      left: 50%;
      transform: translateX(-50%);
      width: 80px;
      height: 3px;
      background: linear-gradient(90deg, var(--primary), var(--success));
      border-radius: 2px;
    }

    .users-table-container {
      background: rgba(255, 255, 255, 0.05);
      backdrop-filter: blur(20px);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
      margin-bottom: 40px;
    }

    .users-table {
      width: 100%;
      border-collapse: collapse;
    }

    .users-table th {
      background: rgba(255, 255, 255, 0.1);
      padding: 16px 20px;
      text-align: left;
      font-weight: 600;
      color: rgba(255, 255, 255, 0.9);
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .users-table td {
      padding: 16px 20px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.05);
      color: rgba(255, 255, 255, 0.8);
    }

    .users-table tr:last-child td {
      border-bottom: none;
    }

    .users-table tr:hover {
      background: rgba(255, 255, 255, 0.08);
    }

    .user-avatar {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.15);
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 12px;
    }

    .user-info {
      display: flex;
      align-items: center;
    }

    .user-name {
      font-weight: 600;
      color: rgba(255, 255, 255, 0.9);
    }

    .current-user-badge {
      background: linear-gradient(135deg, var(--warning), #d97706);
      padding: 4px 10px;
      border-radius: 12px;
      font-size: 11px;
      font-weight: 600;
      margin-left: 8px;
    }

    .btn-send-to {
      background: rgba(255, 255, 255, 0.1);
      color: white;
      border: 1px solid rgba(255, 255, 255, 0.2);
      padding: 8px 16px;
      border-radius: 8px;
      font-size: 13px;
      font-weight: 500;
      cursor: pointer;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .btn-send-to:hover {
      background: rgba(255, 255, 255, 0.2);
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }

    .search-container {
      margin-bottom: 20px;
      display: flex;
      justify-content: center;
    }

    .search-box {
      background: rgba(255, 255, 255, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 10px;
      padding: 12px 16px;
      color: white;
      font-size: 14px;
      width: 100%;
      max-width: 400px;
      backdrop-filter: blur(10px);
    }

    .search-box::placeholder {
      color: rgba(255, 255, 255, 0.6);
    }

    .search-box:focus {
      outline: none;
      border-color: var(--primary);
      box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.3);
    }

    @keyframes fadeInUp {
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes fadeInDown {
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @media(max-width:600px) {
      h1 {
        font-size: 32px;
      }

      .top-right {
        flex-direction: column;
        right: 10px;
        top: 10px;
      }

      .post {
        padding: 18px;
        margin-bottom: 18px;
      }

      .post-header {
        flex-direction: column;
        gap: 10px;
        align-items: flex-start;
      }

      .post-footer {
        flex-direction: column;
        gap: 12px;
        align-items: flex-start;
      }

      .btn-rep {
        width: 100%;
        justify-content: center;
      }

      .users-table th,
      .users-table td {
        padding: 12px 14px;
      }

      .user-info {
        flex-direction: column;
        align-items: flex-start;
      }

      .user-avatar {
        margin-right: 0;
        margin-bottom: 8px;
      }
    }
  </style>
</head>

<body>

  <div class="top-right">
    <a href="send.php">
      <svg viewBox="0 0 24 24">
        <path d="M2 21l21-9L2 3v7l15 2-15 2z" />
      </svg>
      Send
    </a>
    <a href="settings.php">
      <svg viewBox="0 0 24 24">
        <path d="M12 8a4 4 0 100 8 4 4 0 000-8zm9.4 4a7.9 7.9 0 00-.1-1l2-1.5-2-3.5-2.4 1.4a7.9 7.9 0 00-1.7-.9l-.4-2.6h-4l-.4 2.6a7.9 7.9 0 00-1.7.9L5.8 4l-2 3.5 2 1.5a7.9 7.9 0 000 2l-2 1.5 2 3.5 2.4-1.4a7.9 7.9 0 001.7.9l.4 2.6h4l.4-2.6a7.9 7.9 0 001.7-.9l2.4 1.4 2-3.5-2-1.5z" />
      </svg>
      Settings
    </a>
    <a href="auth/logout.php">
      <svg viewBox="0 0 24 24">
        <path d="M16 17v-2h-5v-2h5v-2l5 3-5 3zm-6-10h-6v14h6v-2h-4V9h4V7z" />
      </svg>
      Logout
    </a>
  </div>

  <div class="notes-layer" id="notes-layer"></div>
  <header class="header">
    <h1>Confusion Wall</h1>
    <p style="opacity:.85;margin-top:6px;">to confess or to confuse?</p>
    <?php

    // Kapag ifefetch ang user id
    $user_id = $_SESSION['user_id']; // Use user_id instead of username for the query

    // Kapag iQuery using user_id 
    $user_result = mysqli_query($conn, "SELECT * FROM users WHERE id = '$user_id'");
    if ($user_result && mysqli_num_rows($user_result) > 0) {
      $user = mysqli_fetch_assoc($user_result);
    ?>
      <div class="card account-card">
        <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23ffffff'%3E%3Cpath d='M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z'/%3E%3C/svg%3E" alt="User Avatar">
        <p><strong>Hello, I am <?php echo htmlspecialchars($user['username']); ?></strong></p>
      </div>
    <?php
    } else {
      echo "User not Found";
    }
    ?>
  </header>

  <!-- User Table -->
  <div class="users-section">
    <h2 class="section-title">All Users</h2>

    <div class="search-container">
      <input type="text" class="search-box" id="userSearch" placeholder="Search users...">
    </div>

    <div class="users-table-container">
      <table class="users-table">
        <thead>
          <tr>
            <th>User</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php
          // Kapag kukuhanin lahat ng users from database
          $users_result = mysqli_query($conn, "SELECT id, username FROM users ORDER BY username");

          if (mysqli_num_rows($users_result) > 0) {
            while ($user_row = mysqli_fetch_assoc($users_result)) {
              $is_current_user = ($user_row['username'] === $_SESSION['username']);
          ?>
              <tr>
                <td>
                  <div class="user-info">
                    <div class="user-avatar">
                      <svg width="20" height="20" viewBox="0 0 24 24" fill="rgba(255,255,255,0.7)">
                        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
                      </svg>
                    </div>
                    <div>
                      <!--ito yung code para sa You na word dun sa user list-->
                      <span class="user-name"><?php echo htmlspecialchars($user_row['username']); ?></span>
                      <?php if ($is_current_user): ?>
                        <span class="current-user-badge">You</span>
                      <?php endif; ?>
                    </div>
                  </div>
                </td>
                <td>
                      <!-- sa pag fetch ng user ito yung code para madisplay dun sa box or design ng user list-->
                  <?php if (!$is_current_user): ?>
                    <button class="btn-send-to" onclick="sendToUser('<?php echo htmlspecialchars($user_row['username']); ?>')">
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M2 21l21-9L2 3v7l15 2-15 2z" />
                      </svg>
                      Send Message
                    </button>
                  <?php else: ?>
                    <span style="color: rgba(255,255,255,0.5);">Current User</span>
                  <?php endif; ?>
                </td>
              </tr>
          <?php
            }
          } else {
            echo '<tr><td colspan="2" style="text-align: center; padding: 40px;">No users found</td></tr>';
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>

  
          <!-- Ito yung body or wall -->
  <div class="wall">
    <?php
    $current_user = $_SESSION['username'];

    $getmessageposts = mysqli_query($conn, "SELECT * FROM confessions WHERE receiver_username = '$current_user'");
    if (mysqli_num_rows($getmessageposts) > 0) {
      while ($row1 = mysqli_fetch_array($getmessageposts)) {
    ?>
        <div class="post">
          <p><strong>Message: <?php echo htmlspecialchars($row1['con_messages']); ?></strong></p>
          <p><strong>From:
              <?php
              // confirmation message kapag nasend anonymously, kapag chineck ang checkbox
              if (isset($row1['is_anonymous']) && $row1['is_anonymous'] == 1) {
                echo "Anonymous";
              } else {
                echo htmlspecialchars($row1['sender_username']);
              }
              ?>
            </strong></p>
          <button class="btn-rep" onclick="redirectSend()">Reply</button>
        </div>
    <?php
      }
    } else {
      //kapag magreredirect ng may design na as a class need yung (\"class\") para magamit
      echo "<div class=\"post\"> No Confession Message </div>";
    }
    ?>
  </div>

  <script>
    (function() {
      const layer = document.getElementById('notes-layer');
      const colors = ['c1', 'c2', 'c3', 'c4', 'c5'];
      const msgs = ['hey', 'secret', 'hmm', 'spill it', 'lol', 'yikes', 'tea?', 'confess', 'plot twist'];
      const count = 16;

      function rand(min, max) {
        return Math.random() * (max - min) + min
      }
      for (let i = 0; i < count; i++) {
        const n = document.createElement('div');
        n.className = 'note ' + colors[i % colors.length];
        n.textContent = msgs[Math.floor(Math.random() * msgs.length)];
        n.style.left = rand(5, 90) + '%';
        n.style.top = rand(4, 90) + '%';
        n.style.transform = `rotate(${rand(-8,8)}deg)`;
        n.style.animation = `dr ${rand(8,20)}s ease-in-out ${rand(0,5)}s infinite`;
        layer.appendChild(n);
      }
    })();

    function redirectSend() {
      window.location.href = 'send.php';
    }

    function sendToUser(username) {
      sessionStorage.setItem('receiverUsername', username);
      window.location.href = 'send.php?to=' + encodeURIComponent(username);
    }

    // Search functionality ito (dineepseek ko itong code sa search, hindi ako familiar sa JS pero nagets ko naman yung code habang bianabasa ko)
    document.getElementById('userSearch').addEventListener('input', function() {
      const searchTerm = this.value.toLowerCase();
      const rows = document.querySelectorAll('.users-table tbody tr');

      rows.forEach(row => {
        const userName = row.querySelector('.user-name').textContent.toLowerCase();
        if (userName.includes(searchTerm)) {
          row.style.display = '';
        } else {
          row.style.display = 'none';
        }
      });
    });
  </script>

</body>

</html>