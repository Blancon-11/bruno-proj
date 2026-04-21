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
    <title>Manage Account - BLANCON</title>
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

      /* Content */
      .content {
        margin-top: 80px;
        padding: 20px;
      }

      .options-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        max-width: 800px;
        margin: 0 auto;
      }

      .option-card {
        background: #ffffff;
        padding: 24px;
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(16,24,40,0.06);
        text-align: center;
        transition: transform 0.2s, box-shadow 0.2s;
        cursor: pointer;
        text-decoration: none;
        color: inherit;
        display: block;
      }

      .option-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 30px rgba(16,24,40,0.08);
      }

      .option-icon {
        width: 60px;
        height: 60px;
        margin: 0 auto 16px auto;
        background: #0066ff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
      }

      .option-icon svg {
        width: 30px;
        height: 30px;
        color: #fff;
      }

      .option-heading {
        font-size: 18px;
        font-weight: 700;
        color: #0f172a;
        margin: 0 0 8px 0;
      }

      .option-description {
        font-size: 14px;
        color: #6b7280;
        margin: 0;
        line-height: 1.4;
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
        .content {
          margin-top: 70px;
          padding: 15px;
        }
        .options-grid {
          grid-template-columns: 1fr;
          gap: 15px;
        }
        .option-card {
          padding: 20px;
        }
        .option-icon {
          width: 50px;
          height: 50px;
        }
        .option-icon svg {
          width: 25px;
          height: 25px;
        }
        .option-heading {
          font-size: 16px;
        }
        .option-description {
          font-size: 13px;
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
        <h2 class="page-title">Manage Account</h2>
      </div>
    </header>

    <main class="content">
      <div class="options-grid">
        <a href="viewbalance.php" class="option-card">
          <div class="option-icon">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path d="M12 2L2 7L12 12L22 7L12 2Z" fill="currentColor"/>
              <path d="M2 17L12 22L22 17" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M2 12L12 17L22 12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <h3 class="option-heading">View Balance</h3>
          <p class="option-description">View your current account balance</p>
        </a>

        <a href="viewaddaccount.php" class="option-card">
          <div class="option-icon">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path d="M16 21V19C16 17.9391 15.5786 16.9217 14.8284 16.1716C14.0783 15.4214 13.0609 15 12 15H5C3.93913 15 2.92172 15.4214 2.17157 16.1716C1.42143 16.9217 1 17.9391 1 19V21" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M8.5 11C10.7091 11 12.5 9.20914 12.5 7C12.5 4.79086 10.7091 3 8.5 3C6.29086 3 4.5 4.79086 4.5 7C4.5 9.20914 6.29086 11 8.5 11Z" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M20 8V14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M23 11H17" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <h3 class="option-heading">View & Add Account</h3>
          <p class="option-description">View and add more accounts</p>
        </a>

        <a href="helpandsupport.php" class="option-card">
          <div class="option-icon">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path d="M21 15C21 15.5304 20.7893 16.0391 20.4142 16.4142C20.0391 16.7893 19.5304 17 19 17H7L3 21V5C3 4.46957 3.21071 3.96086 3.58579 3.58579C3.96086 3.21071 4.46957 3 5 3H19C19.5304 3 20.0391 3.21071 20.4142 3.58579C20.7893 3.96086 21 4.46957 21 5V15Z" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M9 9H15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M9 13H12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <h3 class="option-heading">Help & Support</h3>
          <p class="option-description">Help on your fingertips</p>
        </a>

        <a href="transactionhistory.php" class="option-card">
          <div class="option-icon">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path d="M14 2H6C5.46957 2 4.96086 2.21071 4.58579 2.58579C4.21071 2.96086 4 3.46957 4 4V20C4 20.5304 4.21071 21.0391 4.58579 21.4142C4.96086 21.7893 5.46957 22 6 22H18C18.5304 22 19.0391 21.7893 19.4142 21.4142C19.7893 21.0391 20 20.5304 20 20V8L14 2Z" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M14 2V8H20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M16 13H8" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M16 17H8" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M10 9H8" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <h3 class="option-heading">Transaction History</h3>
          <p class="option-description">View transaction history</p>
        </a>

        <a href="simsettings.php" class="option-card">
          <div class="option-icon">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path d="M12 1L3 5V11C3 16.55 6.84 21.74 12 23C17.16 21.74 21 16.55 21 11V5L12 1Z" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M9 12L11 14L15 10" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <h3 class="option-heading">SIM Settings</h3>
          <p class="option-description">SIM settings and others</p>
        </a>
      </div>
    </main>
  </body>
</html>