<?php
//Manualy calling the db.php, hindi nagana yung require_once or include nag error
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "confusion_wall";
$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}

//Sa pag logout ng page
if (isset($_GET['logout'])) {
  session_destroy();
  header("Location: ../index.php");
  exit;
}

//Mag-uupdate ng data/users
if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['update'])) {
  $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
  $username = trim($_POST['username']);
  $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);

  if ($id && $username && $email) {
    $username = $conn->real_escape_string($username);
    $email = $conn->real_escape_string($email);

    $update = "UPDATE users SET username=?, email=? WHERE id=?";
    $stmt = $conn->prepare($update);
    $stmt->bind_param("ssi", $username, $email, $id);

    if ($stmt->execute()) {
      $_SESSION['message'] = "User updated successfully";
      header("Location: admin.php");
      exit();
    } else {
      $_SESSION['error'] = "Error updating user: " . $conn->error;
    }
    $stmt->close();
  } else {
    $_SESSION['error'] = "Invalid input data";
  }
}

// Magdedelete ng user accounts
if (isset($_POST['delete_btn'])) {
  $user_id = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
  if ($user_id) {
    // Confirmation message para sa deletion ng user
    $check_sql = "SELECT username FROM users WHERE id = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("i", $user_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows > 0) {
      $user = $check_result->fetch_assoc();

      // Magdedelete ng user from database
      $delete_sql = "DELETE FROM users WHERE id = ?";
      $delete_stmt = $conn->prepare($delete_sql);
      $delete_stmt->bind_param("i", $user_id);

      if ($delete_stmt->execute()) {
        $_SESSION['message'] = "User '{$user['username']}' deleted successfully";
      } else {
        $_SESSION['error'] = "Error deleting user: " . $conn->error;
      }
      $delete_stmt->close();
    } else {
      $_SESSION['error'] = "User not found";
    }
    $check_stmt->close();

    header("Location: admin.php");
    exit();
  }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Admin - Confussion Wall</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <style>
    :root {
      --bg: #0f1724;
      --accent: rgba(255, 255, 255, 0.95);
      --glass-bg: rgba(255, 255, 255, 0.08);
      --glass-border: rgba(255, 255, 255, 0.18);
      --soft-shadow: 0 8px 30px rgba(2, 6, 23, 0.6);
      --glass-blur: 12px;
      --success: #10b981;
      --error: #ef4444;
      --warning: #f59e0b;
    }

    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      font-family: 'Inter', system-ui, -apple-system, sans-serif;
      color: var(--accent);
      background: radial-gradient(1200px 600px at 10% 10%, rgba(99, 102, 241, 0.1), transparent),
        radial-gradient(900px 500px at 90% 90%, rgba(56, 189, 248, 0.08), transparent),
        var(--bg);
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      overflow-x: hidden;
      line-height: 1.6;
    }

    header {
      background: var(--glass-bg);
      border-bottom: 1px solid var(--glass-border);
      padding: 16px 28px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: var(--soft-shadow);
      backdrop-filter: blur(var(--glass-blur));
      position: sticky;
      top: 0;
      z-index: 100;
    }

    header h1 {
      font-size: 24px;
      font-weight: 900;
      letter-spacing: 1px;
      text-transform: uppercase;
      margin: 0;
    }

    header a {
      color: var(--accent);
      text-decoration: none;
      font-weight: 600;
      padding: 8px 16px;
      border-radius: 8px;
      background: rgba(255, 255, 255, 0.08);
      border: 1px solid rgba(255, 255, 255, 0.15);
      transition: all 0.3s ease;
    }

    header a:hover {
      background: rgba(255, 255, 255, 0.15);
      transform: translateY(-1px);
    }

    .layout {
      display: flex;
      flex: 1;
      overflow: auto;
      padding: 24px;
      gap: 24px;
      min-height: calc(100vh - 80px);
    }

    nav {
      width: 220px;
      background: var(--glass-bg);
      border: 1px solid var(--glass-border);
      border-radius: 16px;
      padding: 24px 16px;
      display: flex;
      flex-direction: column;
      gap: 12px;
      backdrop-filter: blur(var(--glass-blur));
      box-shadow: var(--soft-shadow);
      height: fit-content;
      position: sticky;
      top: 104px;
    }

    nav a {
      color: var(--accent);
      text-decoration: none;
      font-weight: 600;
      padding: 12px 16px;
      border-radius: 8px;
      transition: all 0.3s ease;
      opacity: 0.8;
    }

    nav a:hover {
      opacity: 1;
      background: rgba(255, 255, 255, 0.1);
      transform: translateX(4px);
    }

    main {
      flex: 1;
      display: flex;
      flex-direction: column;
      gap: 32px;
    }

    section {
      background: var(--glass-bg);
      border: 1px solid var(--glass-border);
      border-radius: 16px;
      padding: 24px;
      backdrop-filter: blur(var(--glass-blur));
      box-shadow: var(--soft-shadow);
    }

    section h2 {
      margin-top: 0;
      margin-bottom: 20px;
      font-size: 1.5rem;
      border-bottom: 1px solid var(--glass-border);
      padding-bottom: 12px;
    }

    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
      gap: 20px;
    }

    .card {
      background: var(--glass-bg);
      border: 1px solid var(--glass-border);
      border-radius: 14px;
      padding: 20px;
      box-shadow: var(--soft-shadow);
      backdrop-filter: blur(var(--glass-blur));
      transition: all 0.3s ease;
    }

    .card:hover {
      transform: translateY(-4px);
      box-shadow: 0 16px 40px rgba(2, 6, 23, 0.8);
      border-color: rgba(255, 255, 255, 0.25);
    }

    .note {
      background: rgba(255, 0, 0, 0.72);
      border: 1px solid rgba(255, 239, 213, 0.2);
    }

    .note p {
      margin: 8px 0;
      color: rgba(255, 255, 255, 0.9);
    }

    .account-card {
      text-align: center;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .account-card img {
      width: 64px;
      height: 64px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.15);
      margin-bottom: 12px;
      border: 2px solid var(--glass-border);
    }

    .account-card p {
      margin: 4px 0;
      width: 100%;
      text-align: left;
    }

    .account-card strong {
      color: rgba(255, 255, 255, 0.8);
    }

    .alert {
      padding: 12px 16px;
      border-radius: 8px;
      margin-bottom: 20px;
      font-weight: 600;
    }

    .alert.success {
      background: rgba(16, 185, 129, 0.2);
      border: 1px solid var(--success);
      color: var(--success);
    }

    .alert.error {
      background: rgba(239, 68, 68, 0.2);
      border: 1px solid var(--error);
      color: var(--error);
    }

    .edit-form {
      max-width: 500px;
    }

    .form-group {
      margin-bottom: 20px;
    }

    .edit-form label {
      display: block;
      margin-bottom: 8px;
      font-weight: 600;
      color: rgba(255, 255, 255, 0.9);
    }

    .edit-form input {
      width: 100%;
      padding: 12px 16px;
      border-radius: 8px;
      border: 1px solid rgba(255, 255, 255, 0.1);
      background: rgba(255, 255, 255, 0.05);
      color: var(--accent);
      font-size: 14px;
      transition: all 0.3s ease;
    }

    .edit-form input:focus {
      outline: none;
      border-color: rgba(99, 102, 241, 0.8);
      background: rgba(255, 255, 255, 0.08);
    }

    .form-actions {
      display: flex;
      gap: 12px;
      justify-content: flex-end;
      margin-top: 24px;
    }

    .btn {
      padding: 12px 24px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 600;
      transition: all 0.3s ease;
      font-size: 14px;
    }

    .btn:hover {
      transform: translateY(-2px);
    }

    .btn-save {
      background: rgba(99, 102, 241, 0.9);
      color: white;
    }

    .btn-save:hover {
      background: rgba(99, 102, 241, 1);
    }

    .btn-cancel {
      background: rgba(255, 255, 255, 0.15);
      color: var(--accent);
    }

    .btn-cancel:hover {
      background: rgba(255, 255, 255, 0.25);
    }

    .btn-delete {
      background: rgba(239, 68, 68, 0.8);
      color: white;
    }

    .btn-delete:hover {
      background: rgba(239, 68, 68, 1);
    }

    .delete-form {
      display: inline;
      margin: 0;
      padding: 0;
    }

    .account-actions {
      margin-top: 12px;
      display: flex;
      justify-content: center;
      width: 100%;
    }

    /* Scrollbar styling */
    ::-webkit-scrollbar {
      width: 8px;
    }

    ::-webkit-scrollbar-track {
      background: rgba(255, 255, 255, 0.05);
    }

    ::-webkit-scrollbar-thumb {
      background: rgba(255, 255, 255, 0.2);
      border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb:hover {
      background: rgba(255, 255, 255, 0.3);
    }

    @media (max-width: 768px) {
      .layout {
        flex-direction: column;
        padding: 16px;
      }

      nav {
        width: 100%;
        position: static;
        flex-direction: row;
        overflow-x: auto;
        padding: 16px;
      }

      nav a {
        white-space: nowrap;
      }

      .grid {
        grid-template-columns: 1fr;
      }

      .form-actions {
        flex-direction: column;
      }

      .btn {
        width: 100%;
      }
    }

    @media (max-width: 480px) {
      header {
        padding: 12px 16px;
        flex-direction: column;
        gap: 12px;
      }

      header h1 {
        font-size: 20px;
      }

      section {
        padding: 16px;
      }
    }
  </style>

</head>

<body>
  <header>
    <h1>Admin Dashboard</h1>
    <a href="?logout=true">Logout</a>
  </header>

  <div class="layout">
    <nav>
      <a href="#tracking">Tracking</a>
      <a href="#accounts">Accounts</a>
      <a href="#edit">Edit Account</a>
    </nav>

    <main>
      <section id="tracking">
        <h2>Confession Tracking</h2>
        <div class="grid">
          <?php
          //kukunin nito yung message from receiver 
          $getmessageposts = mysqli_query($conn, "SELECT * FROM confessions");
          if (mysqli_num_rows($getmessageposts) > 0) {
            while ($row1 = mysqli_fetch_array($getmessageposts)) {
          ?>
              <div class="card note">
                <p><strong>To:</strong> <?php echo htmlspecialchars($row1['receiver_username']); ?></p>
                <p><strong>Message:</strong> <?php echo htmlspecialchars($row1['con_messages']); ?></p>
              </div>
          <?php
            }
          } else {
            echo "<div class='card'>No confessions found</div>";
          }
          ?>
        </div>
      </section>

      <section id="accounts">
        <h2>User Accounts</h2>
        <div class="grid">
          
          <?php
          //pag fetch lang ito ng user para madisplay sa page natin
          $users_result = mysqli_query($conn, "SELECT * FROM users");
          if (mysqli_num_rows($users_result) > 0) {
            while ($user = mysqli_fetch_assoc($users_result)) {
          ?>
              <div class="card account-card">
                <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23ffffff'%3E%3Cpath d='M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z'/%3E%3C/svg%3E" alt="User Avatar">
            <!-- ito yung code para display yung information ng users-->
                <p><strong>ID:</strong> <?php echo htmlspecialchars($user['id']); ?></p>
                <p><strong>Name:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                <div class="account-actions">
                  <form method="POST" class="delete-form">
                    <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($user['id']); ?>">
                    <button type="submit" name="delete_btn" class="btn btn-delete"
                      onclick="return confirm('Are you sure you want to delete user: <?php echo addslashes($user['username']); ?>? This action cannot be undone.')">
                      Delete
                    </button>
                  </form>
                </div>
              </div>
          <?php
            }
          } else {
            echo "<div class='card'>No users found</div>";
          }
          ?>
        </div>
      </section>

      <section id="edit">
        <h2>Edit User Account</h2>
        <?php if (isset($_SESSION['message'])): ?>
          <div class="alert success"><?= $_SESSION['message'];
                                      unset($_SESSION['message']); ?></div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
          <div class="alert error"><?= $_SESSION['error'];
                                    unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <form class="edit-form" method="POST" action="admin.php">
          <div class="form-group">
            <label for="id">User ID</label>
            <input type="number" id="id" name="id" placeholder="Enter User ID" required>
          </div>

          <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="Enter new username" required>
          </div>

          <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="Enter new email" required>
          </div>

          <div class="form-actions">
            <button type="button" class="btn btn-cancel">Cancel</button>
            <button type="submit" name="update" class="btn btn-save">Save Changes</button>
          </div>
        </form>
      </section>
    </main>
  </div>



  <script>
    //Para mapaganda ang page need ng JS
    // PAg iscroll ng page
    document.querySelectorAll('nav a').forEach(anchor => {
      anchor.addEventListener('click', function(e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
          target.scrollIntoView({
            behavior: 'smooth'
          });
        }
      });
    });

    // Pagvalidate ng form since sa pag eedit ng form need ng confirmation
    document.querySelector('.edit-form').addEventListener('submit', function(e) {
      const id = document.getElementById('id').value;
      const username = document.getElementById('username').value;
      const email = document.getElementById('email').value;

      if (!id || !username || !email) {
        e.preventDefault();
        alert('Please fill in all fields');
        return false;
      }
    });

    // Habang nag iinput sa edit account form, kapag clinick ng cancel mawawala ang mga data na nainput
    document.querySelector('.btn-cancel').addEventListener('click', function() {
      document.querySelector('.edit-form').reset();
    });
  </script>
</body>

</html>