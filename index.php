<?php
// Handle form submission and redirect to login page using PHP
// include DB helper so this page can access the database if needed
require_once __DIR__ . '/db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['start'])) {
  header('Location: login.php');
  exit;
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BLANCON - Selfcare App</title>
    <style>
      /* Reset and base */
      html, body {
        height: 100%;
      }
      body {
        margin: 0;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial;
        background: linear-gradient(135deg, #f6f8fb 0%, #eef5ff 100%);
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
        display: flex;
        align-items: center;
        justify-content: center;
      }

      /* Card container */
      .card {
        width: 380px;
        max-width: calc(100% - 40px);
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(16,24,40,0.08);
        padding: 40px 32px;
        text-align: center;
      }

      /* Logo circle */
      .logo {
        width: 92px;
        height: 92px;
        margin: 0 auto 18px auto;
        border-radius: 50%;
        background: radial-gradient(circle at 30% 20%, #00a86b 0%, #00875a 60%);
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: inset 0 -6px 18px rgba(0,0,0,0.06);
      }

      /* MobileMoney simplified mark */
      .logo svg {
        width: 56px;
        height: 56px;
        display: block;
      }

      /* Brand title */
      .brand {
        font-size: 22px;
        font-weight: 700;
        letter-spacing: 2px;
        color: #0f172a;
        margin: 6px 0 4px 0;
      }

      /* Subtitle */
      .subtitle {
        font-size: 13px;
        color: #6b7280;
        margin: 0 0 22px 0;
      }

      /* CTA Button */
      .cta {
        display: inline-block;
        width: 100%;
        padding: 14px 18px;
        border-radius: 10px;
        background: linear-gradient(90deg, #0066ff 0%, #0052d4 100%);
        color: #ffffff;
        text-decoration: none;
        font-weight: 600;
        box-shadow: 0 6px 18px rgba(37,78,255,0.16);
        border: none;
        cursor: pointer;
        font-size: 15px;
      }

      .cta:active {
        transform: translateY(1px);
      }

      .terms {
        margin-top: 12px;
        font-size: 12px;
        color: #6b7280;
      }

      .terms a {
        color: #374151;
        text-decoration: none;
        font-weight: 600;
      }

      /* Small devices */
      @media (max-width:420px) {
        .card {
          padding: 28px 20px;
        }
        .brand {
          font-size: 20px;
        }
      }
    </style>
  </head>
  <body>
    <main class="card" role="main">
      <div class="logo" aria-hidden="true">
        <!-- Simple mobile money style mark (SVG) -->
        <svg viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
          <circle cx="32" cy="32" r="30" fill="none" />
          <path d="M22 34c2-4 6-7 12-7 4 0 8 2 10 6" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
          <path d="M20 40h24" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round"/>
        </svg>
      </div>

      <h1 class="brand">BLANCON</h1>
      <p class="subtitle">(selfcare app)</p>

      <form method="post" style="margin:0">
        <input type="hidden" name="start" value="1">
        <button class="cta" id="startBtn" name="start" type="submit">Let's get started</button>
      </form>

      <p class="terms">By continuing,
        <a href="#" id="termsLink">I agree to the Terms &amp; Conditions</a>
      </p>
    </main>

    <script>
      (function(){
        var btn = document.getElementById('startBtn');
        var link = document.getElementById('termsLink');

        btn.addEventListener('click', function(e){
          e.preventDefault();
          btn.innerText = 'Loading...';
          var form = btn.form || btn.closest('form');
          if (form) {
            setTimeout(function(){
              form.submit();
            }, 250);
          } else {
            setTimeout(function(){
              window.location.href = 'login.php';
            }, 700);
          }
        });

        link.addEventListener('click', function(e){
          e.preventDefault();
          alert('Terms & Conditions:\n\nPlaceholder for terms.');
        });
      })();
    </script>
  </body>
</html>
