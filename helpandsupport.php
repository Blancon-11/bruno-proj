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
    <title>Help & Support - BLANCON</title>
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
      .faq-item {
        margin-bottom: 16px;
        padding: 16px;
        background: #f8fafc;
        border-radius: 8px;
      }
      .faq-question {
        font-weight: 600;
        color: #0f172a;
        margin: 0 0 8px 0;
        cursor: pointer;
      }
      .faq-answer {
        color: #6b7280;
        margin: 0;
        display: none;
      }
      .contact {
        text-align: center;
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid #e6e9ef;
      }
      .contact p {
        margin: 0 0 8px 0;
        color: #6b7280;
      }
      .contact-btn {
        display: inline-block;
        padding: 10px 20px;
        background: #0066ff;
        color: #fff;
        text-decoration: none;
        border-radius: 6px;
        font-weight: 600;
      }
      .contact-btn:hover {
        background: #0052d4;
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
      <h2 class="page-title">Help & Support</h2>
    </header>
    <main class="content">
      <div class="panel">
        <h1>Help & Support</h1>
        <div class="faq-item">
          <div class="faq-question" onclick="toggleAnswer(this)">How do I check my balance?</div>
          <div class="faq-answer">Go to Manage Account > View Balance to see your current balance.</div>
        </div>
        <div class="faq-item">
          <div class="faq-question" onclick="toggleAnswer(this)">How to add a new account?</div>
          <div class="faq-answer">Visit Manage Account > View & Add Account and click 'Add New Account'.</div>
        </div>
        <div class="faq-item">
          <div class="faq-question" onclick="toggleAnswer(this)">Need more help?</div>
          <div class="faq-answer">Contact our support team for assistance.</div>
        </div>
        <div class="contact">
          <p>Still need help? Reach out to us.</p>
          <a href="mailto:support@blancon.rw" class="contact-btn">Contact Support</a>
        </div>
      </div>
    </main>
    <script>
      function toggleAnswer(el) {
        var answer = el.nextElementSibling;
        answer.style.display = answer.style.display === 'block' ? 'none' : 'block';
      }
    </script>
  </body>
</html>