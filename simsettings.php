<?php
session_start();
$number = isset($_SESSION['registered_number']) ? $_SESSION['registered_number'] : null;
if (!$number) {
    header('Location: index.php');
    exit;
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIM Settings - BLANCON</title>
    <style>
      html, body {
        height: 100%;
        margin: 0;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif;
        background: linear-gradient(135deg, #f3f6fb 0%, #eef5ff 100%);
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
      }
      .header {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        background: #ffffff;
        box-shadow: 0 2px 10px rgba(16,24,40,0.08);
        padding: 12px 20px;
        display: flex;
        align-items: center;
        gap: 12px;
        z-index: 1000;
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
      .content {
        margin-top: 80px;
        padding: 20px;
      }
      .panel {
        background: #ffffff;
        padding: 28px;
        border-radius: 14px;
        box-shadow: 0 12px 30px rgba(16,24,40,0.08);
        max-width: 600px;
        margin: 0 auto;
      }
      h1 {
        margin: 0 0 20px 0;
        font-size: 20px;
        color: #0f172a;
        text-align: center;
      }
      .setting-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px 0;
        border-bottom: 1px solid #e6e9ef;
      }
      .setting-label {
        font-weight: 600;
        color: #0f172a;
      }
      .setting-toggle {
        width: 50px;
        height: 26px;
        background: #e6e9ef;
        border-radius: 13px;
        position: relative;
        cursor: pointer;
        transition: background 0.2s;
      }
      .setting-toggle.active {
        background: #0066ff;
      }
      .setting-toggle::after {
        content: '';
        width: 22px;
        height: 22px;
        background: #fff;
        border-radius: 50%;
        position: absolute;
        top: 2px;
        left: 2px;
        transition: transform 0.2s;
      }
      .setting-toggle.active::after {
        transform: translateX(24px);
      }
      .setting-desc {
        color: #6b7280;
        font-size: 12px;
        margin-top: 4px;
      }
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
      <a href="manageaccount.php" class="back-arrow" aria-label="Back">
        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
          <path d="M15 18L9 12L15 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </a>
      <h2 class="page-title">SIM Settings</h2>
    </header>
    <main class="content">
      <div class="panel">
        <h1>SIM Settings</h1>
        <div class="setting-item">
          <div>
            <div class="setting-label">Data Roaming</div>
            <div class="setting-desc">Enable data roaming when abroad</div>
          </div>
          <div class="setting-toggle" onclick="toggleSetting(this)"></div>
        </div>
        <div class="setting-item">
          <div>
            <div class="setting-label">Call Forwarding</div>
            <div class="setting-desc">Forward calls to another number</div>
          </div>
          <div class="setting-toggle" onclick="toggleSetting(this)"></div>
        </div>
        <div class="setting-item">
          <div>
            <div class="setting-label">Voicemail</div>
            <div class="setting-desc">Activate voicemail service</div>
          </div>
          <div class="setting-toggle active" onclick="toggleSetting(this)"></div>
        </div>
      </div>
    </main>
    <script>
      function toggleSetting(el) {
        el.classList.toggle('active');
      }
    </script>
  </body>
</html>