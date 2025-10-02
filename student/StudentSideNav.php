<?php
  require_once __DIR__ . "/../Database/session-checker.php";
  require_once __DIR__ . "/../Database/connection.php";

  $current_page = basename($_SERVER['PHP_SELF']);

  if (!isset($_SESSION['user_id'])) {
      header("Location: ../login.php");
      exit();
  }

  $user_id = $_SESSION['user_id'];
  $stmt = $conn->prepare("
      SELECT u.username, r.name AS role_name
      FROM users u
      JOIN roles r ON u.role_id = r.role_id
      WHERE u.user_id = ?
  ");
  $stmt->bind_param("i", $user_id);
  $stmt->execute();
  $result = $stmt->get_result();
  $user = $result->fetch_assoc();

  $staffName = $user['username'] ?? "Unknown User";
  $staffRole = $user['role_name'] ?? "Unknown Role";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Responsive Sidebar</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      margin: 0;
      font-family: 'Outfit', sans-serif;
      background: #f9f9f9;
      color: #333;
      display: flex;
    }

    /* Sidebar */
    .sidebar {
      position: fixed;
      top: 0;
      left: 0;
      height: 100%;
      width: 240px;
      background: #fff;
      box-shadow: 2px 0 8px rgba(0,0,0,0.1);
      padding: 20px 10px;
      transition: width 0.3s ease;
      z-index: 1000;
      overflow-y: auto;
    }
    .sidebar.collapsed {
      width: 70px;
    }
    .sidebar.collapsed .sidebar-text {
      display: none;
    }

    /* Sidebar header */
    .sidebar-header {
      text-align: center;
      margin-bottom: 20px;
    }
    .sidebar-header h3 {
      margin: 0;
      font-size: 16px;
      font-weight: 600;
      color: #0056d2;
    }
    .sidebar-header p {
      font-size: 13px;
      color: #666;
      margin: 4px 0 0;
    }

    .sidebar-section h4 {
      margin: 10px 15px;
      font-size: 12px;
      text-transform: uppercase;
      color: #888;
      letter-spacing: 1px;
    }

    .sidebar a {
      display: flex;
      align-items: center;
      text-decoration: none;
      color: #333;
      padding: 10px 15px;
      border-radius: 8px;
      margin: 4px 0;
      transition: background 0.3s, color 0.3s;
      font-size: 15px;
    }
    .sidebar a i {
      font-size: 16px;
      width: 20px;
      text-align: center;
    }
    .sidebar a:hover {
      background: #e6f0ff;
      color: #0056d2;
    }
    .sidebar a.active {
      background: #d6e4ff;
      color: #003b99;
      font-weight: bold;
    }
    .sidebar a.logout {
      color: #c62828;
    }
    .sidebar a.logout:hover {
      background: #ffe6e6;
      color: #b71c1c;
    }

    /* Toggle button */
    .toggle-btn {
      position: fixed;
      top: 20px;
      left: 250px;
      background: #0056d2;
      color: white;
      border: none;
      padding: 8px 12px;
      border-radius: 50%;
      cursor: pointer;
      transition: left 0.3s ease, transform 0.3s ease;
      z-index: 1100;
    }
    .toggle-btn i { font-size: 18px; }
    .sidebar.collapsed + .toggle-btn { left: 80px; }
    .sidebar.collapsed + .toggle-btn i { transform: rotate(180deg); }

    /* Content */
    .content {
      margin-left: 240px;
      padding: 20px;
      transition: margin-left 0.3s ease;
      flex: 1;
    }
    .sidebar.collapsed ~ .content {
      margin-left: 70px;
    }

    /* Mobile */
    @media (max-width: 768px) {
      .sidebar {
        width: 200px;
        transform: translateX(-100%);
        position: fixed;
      }
      .sidebar.show {
        transform: translateX(0);
      }
      .content {
        margin-left: 0 !important;
      }
      .toggle-btn {
        left: 20px !important;
      }
    }
  </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
  <div class="sidebar-header">
    <h3 class="sidebar-text"><?= htmlspecialchars($staffName) ?></h3>
    <p class="sidebar-text"><?= htmlspecialchars($staffRole) ?></p>
  </div>

  <div class="sidebar-section">
    <h4 class="sidebar-text">MAIN</h4>
    <a href="index.php" class="<?= $current_page=='index.php' ? 'active' : '' ?>">
      <i class="fas fa-th-large"></i><span class="sidebar-text">Dashboard</span>
    </a>
    <a href="Request.php" class="<?= $current_page=='Request.php' ? 'active' : '' ?>">
      <i class="fas fa-file-alt"></i><span class="sidebar-text">Request</span>
    </a>
    <a href="Forms.php" class="<?= $current_page=='Forms.php' ? 'active' : '' ?>">
      <i class="fa-solid fa-file-lines"></i><span class="sidebar-text">Forms</span>
    </a>
  </div>

  <div class="sidebar-section">
    <h4 class="sidebar-text">ACCOUNT</h4>
    <a href="#"><i class="fas fa-cog"></i><span class="sidebar-text">Settings</span></a>
    <a href="../Database/logout.php" class="logout">
      <i class="fas fa-sign-out-alt"></i><span class="sidebar-text">Logout</span>
    </a>
  </div>
</div>

<!-- Toggle Button -->
<button class="toggle-btn" id="toggleBtn">
  <i class="fas fa-angle-left"></i>
</button>


<script>
const sidebar = document.getElementById("sidebar");
const toggleBtn = document.getElementById("toggleBtn");

toggleBtn.addEventListener("click", () => {
  if (window.innerWidth <= 768) {
    sidebar.classList.toggle("show");
  } else {
    sidebar.classList.toggle("collapsed");
  }
});
</script>

</body>
</html>
