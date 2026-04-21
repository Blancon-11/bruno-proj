<?php
session_start();
$number = isset($_SESSION['registered_number']) ? $_SESSION['registered_number'] : null;
if (!$number) {
    header('Location: index.php');
    exit;
}
require_once __DIR__ . '/db.php';
$user_id = get_user_id($number);
$notifications = get_notifications($user_id);

// Handle clear all
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['clear_all'])) {
    clear_notifications($user_id);
    header('Location: notifications.php');
    exit;
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Notifications - BLANCON</title>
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

      .back-arrow {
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

      .back-arrow:hover {
        background: #e2e8f0;
      }

      .back-arrow svg {
        width: 20px;
        height: 20px;
        color: #0f172a;
      }

      .page-title {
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

      .clear-all {
        background: #ff4757;
        color: #fff;
        border: none;
        padding: 8px 16px;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        font-size: 14px;
        transition: background 0.2s;
      }

      .clear-all:hover {
        background: #ff3742;
      }

      /* Content */
      .content {
        margin-top: 80px;
        padding: 20px;
      }

      .notifications-list {
        max-width: 600px;
        margin: 0 auto;
      }

      .notification-item {
        background: #ffffff;
        padding: 16px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(16,24,40,0.04);
        margin-bottom: 12px;
        border-left: 4px solid #0066ff;
      }

      .notification-message {
        font-size: 14px;
        color: #0f172a;
        margin: 0 0 8px 0;
      }

      .notification-date {
        font-size: 12px;
        color: #6b7280;
        margin: 0;
      }

      .no-notifications {
        text-align: center;
        color: #6b7280;
        font-size: 16px;
        margin-top: 40px;
      }

      /* Responsive */
      @media (max-width: 480px) {
        .header {
          padding: 10px 15px;
        }
        .back-arrow {
          width: 36px;
          height: 36px;
        }
        .back-arrow svg {
          width: 18px;
          height: 18px;
        }
        .page-title {
          font-size: 16px;
        }
        .clear-all {
          padding: 6px 12px;
          font-size: 13px;
        }
        .content {
          margin-top: 70px;
          padding: 15px;
        }
        .notification-item {
          padding: 12px;
        }
      }
    </style>
  </head>
  <body>
    <header class="header">
      <div class="header-left">
        <a href="userdashboard.php" class="back-arrow" aria-label="Back to Dashboard">
          <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M15 18L9 12L15 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </a>
        <h2 class="page-title">Notifications</h2>
      </div>
      <div class="header-right">
        <form method="post" style="margin:0;">
          <button class="clear-all" name="clear_all" type="submit">Clear All</button>
        </form>
      </div>
    </header>

    <main class="content">
      <div class="notifications-list">
        <?php if (empty($notifications)): ?>
          <p class="no-notifications">No notifications available.</p>
        <?php else: ?>
          <?php foreach ($notifications as $notif): ?>
            <div class="notification-item">
              <p class="notification-message"><?php echo htmlspecialchars($notif['message']); ?></p>
              <p class="notification-date"><?php echo htmlspecialchars(date('M d, Y H:i', strtotime($notif['created_at']))); ?></p>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </main>
  </body>
</html>