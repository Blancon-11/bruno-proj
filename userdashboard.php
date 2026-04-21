<?php
session_start();
$number = isset($_SESSION['registered_number']) ? $_SESSION['registered_number'] : null;
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>User Dashboard - BLANCON</title>
    <style>
      /* Reset and base */
      html, body {
        height: 100%;
        margin: 0;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif;
        background: linear-gradient(135deg, #f3f6fb 0%, #eef5ff 100%);
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
      }

      /* Header */
      .header {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        background: #ffffff;
        box-shadow: 0 2px 10px rgba(16,24,40,0.08);
        padding: 12px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        z-index: 1000;
      }

      .header-left {
        display: flex;
        align-items: center;
        gap: 12px;
      }

      .logo-sm {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: radial-gradient(circle at 30% 20%, #00a86b 0%, #00875a 60%);
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: inset 0 -4px 10px rgba(0,0,0,0.06);
        flex: 0 0 48px;
      }

      .logo-sm svg {
        width: 28px;
        height: 28px;
      }

      .brand-name {
        font-weight: 700;
        font-size: 18px;
        color: #0f172a;
        letter-spacing: 1px;
        margin: 0;
      }

      .header-right {
        display: flex;
        align-items: center;
      }

      .notification-icon {
        width: 40px;
        height: 40px;
        background: #f8fafc;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        border: 1px solid rgba(15,23,42,0.04);
        transition: background 0.2s;
      }

      .notification-icon:hover {
        background: #e2e8f0;
      }

      .notification-icon svg {
        width: 20px;
        height: 20px;
        color: #0f172a;
      }

      /* Content */
      .content {
        margin-top: 80px;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: calc(100vh - 80px);
        padding: 20px;
      }

      .panel {
        background: #ffffff;
        padding: 28px;
        border-radius: 14px;
        box-shadow: 0 12px 30px rgba(16,24,40,0.08);
        width: 420px;
        max-width: calc(100% - 32px);
        text-align: center;
      }

      .dashboard-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid #e6e9ef;
      }

      .user-num {
        font-weight: 600;
        color: #0f172a;
        font-size: 14px;
      }

      .manage-account {
        color: #0066ff;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        padding: 8px 16px;
        border: 1px solid #0066ff;
        border-radius: 6px;
        transition: background 0.2s;
      }

      .manage-account:hover {
        background: #0066ff;
        color: #fff;
      }

      h1 {
        margin: 0 0 8px 0;
        font-size: 20px;
        color: #0f172a;
      }

      p {
        margin: 0 0 12px 0;
        color: #6b7280;
        font-size: 14px;
      }

      .num {
        font-weight: 700;
        color: #0f172a;
      }

      a {
        color: #0066ff;
        text-decoration: none;
      }

      a:hover {
        text-decoration: underline;
      }

      /* Responsive */
      @media (max-width: 480px) {
        .header {
          padding: 10px 15px;
        }
        .logo-sm {
          width: 40px;
          height: 40px;
        }
        .logo-sm svg {
          width: 24px;
          height: 24px;
        }
        .brand-name {
          font-size: 16px;
        }
        .notification-icon {
          width: 36px;
          height: 36px;
        }
        .notification-icon svg {
          width: 18px;
          height: 18px;
        }
        .content {
          margin-top: 70px;
          padding: 15px;
        }
        .panel {
          padding: 20px;
        }
      }
    </style>
  </head>
  <body>
    <header class="header">
      <div class="header-left">
        <div class="logo-sm" aria-hidden="true">
          <svg width="28" height="28" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg">
            <path d="M22 34c2-4 6-7 12-7 4 0 8 2 10 6" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M20 40h24" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round"/>
          </svg>
        </div>
        <h2 class="brand-name">BLANCON</h2>
      </div>
      <div class="header-right">
        <a href="notifications.php" class="notification-icon" aria-label="Notifications">
          <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 2C10.896 2 10 2.896 10 4V5.586L8.707 6.879C8.316 7.27 8 7.816 8 8.414V15C8 16.103 8.897 17 10 17H11.5C11.5 18.379 12.621 19.5 14 19.5C15.379 19.5 16.5 18.379 16.5 17H18C19.103 17 20 16.103 20 15V8.414C20 7.816 19.684 7.27 19.293 6.879L18 5.586V4C18 2.896 17.104 2 16 2H12ZM14 21C13.448 21 13 20.552 13 20H15C15 20.552 14.552 21 14 21Z" fill="currentColor"/>
          </svg>
        </a>
      </div>
    </header>

    <main class="content">
      <div class="panel">
        <?php if ($number): ?>
          <h1>Welcome to your dashboard</h1>
          <p>Your registered number is <span class="num"><?php echo htmlspecialchars($number); ?></span></p>
          <div class="dashboard-info">
            <span class="user-num">Registered Number: <?php echo htmlspecialchars($number); ?></span>
            <a href="manageaccount.php" class="manage-account">Manage Account</a>
          </div>
        <?php else: ?>
          <h1>No active session</h1>
          <p>Please return to the <a href="index.php">home</a> and start again.</p>
        <?php endif; ?>
      </div>
    </main>
  </body>
</html>
