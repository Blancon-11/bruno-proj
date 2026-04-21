<?php
session_start();

// Server-side handling for registered-number login
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['proceed'])) {
    $num = isset($_POST['reg_number']) ? trim($_POST['reg_number']) : '';
    // keep digits only
    $digits = preg_replace('/\D/', '', $num);

    if (strlen($digits) !== 10) {
      $error = 'Registered number must be exactly 10 digits.';
    } elseif ($digits[2] !== '5') {
      $error = 'The third digit must be 5.';
    } else {
      // Passed format validation — verify against database
      require_once __DIR__ . '/db.php';
      if (user_exists($digits)) {
        $_SESSION['registered_number'] = $digits;
        header('Location: userdashboard.php');
        exit;
      } else {
        $error = 'Access denied: number not registered.';
      }
    }
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - BLANCON</title>
    <style>
      /* Page layout */
      html, body {
        height: 100%;
      }
      body {
        margin: 0;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif;
        background: linear-gradient(135deg, #f3f6fb 0%, #eef5ff 100%);
        display: flex;
        align-items: center;
        justify-content: center;
      }

      /* Card */
      .card {
        width: 420px;
        max-width: calc(100% - 32px);
        background: #ffffff;
        border-radius: 14px;
        box-shadow: 0 12px 30px rgba(16,24,40,0.08);
        padding: 28px;
      }

      /* Header: logo + brand */
      .header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 14px;
      }

      .logo-sm {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        background: radial-gradient(circle at 30% 20%, #00a86b 0%, #00875a 60%);
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: inset 0 -6px 14px rgba(0,0,0,0.06);
        flex: 0 0 64px;
      }

      .brand-block {
        display: flex;
        flex-direction: column;
      }

      .brand-name {
        font-weight: 700;
        font-size: 20px;
        color: #0f172a;
        letter-spacing: 1px;
        margin: 0;
      }

      .brand-sub {
        font-size: 13px;
        color: #6b7280;
        margin: 2px 0 0 0;
      }

      /* Welcome / labels */
      .title {
        font-size: 16px;
        font-weight: 600;
        color: #0f172a;
        margin: 8px 0 4px 0;
      }

      .muted {
        font-size: 13px;
        color: #6b7280;
        margin: 0 0 12px 0;
      }

      /* Input area */
      .input-wrap {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 12px;
      }

      input.reg-field {
        flex: 1 1 auto;
        padding: 12px 14px;
        font-size: 16px;
        border-radius: 8px;
        border: 1px solid #e6e9ef;
        outline: none;
        box-sizing: border-box;
      }

      input.reg-field:focus {
        border-color: #86a8ff;
        box-shadow: 0 6px 18px rgba(37,78,255,0.06);
      }

      .kbd {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
        margin-bottom: 12px;
      }

      .key {
        background: #f8fafc;
        border-radius: 8px;
        padding: 12px 0;
        text-align: center;
        font-weight: 600;
        color: #0f172a;
        cursor: pointer;
        user-select: none;
        border: 1px solid rgba(15,23,42,0.04);
      }

      .key:active { transform: translateY(1px); }

      .key.del {
        grid-column: span 2;
        background: #ffefef;
        color: #c02626;
      }

      .proceed {
        display: block;
        width: 100%;
        padding: 12px;
        border-radius: 10px;
        border: none;
        background: linear-gradient(90deg,#0066ff 0%,#0052d4 100%);
        color: #fff;
        font-weight: 700;
        cursor: pointer;
        font-size: 15px;
      }

      .error {
        color: #b91c1c;
        font-size: 13px;
        margin: 8px 0 12px 0;
      }

      @media (max-width:480px) {
        .card { padding: 18px; }
        .logo-sm { width:56px; height:56px }
      }
    </style>
  </head>
  <body>
    <div class="card">
      <div class="header">
        <div class="logo-sm" aria-hidden="true">
          <!-- reuse simple SVG mark -->
          <svg width="38" height="38" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg">
            <path d="M22 34c2-4 6-7 12-7 4 0 8 2 10 6" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M20 40h24" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round"/>
          </svg>
        </div>
        <div class="brand-block">
          <p class="brand-name">BLANCON</p>
          <p class="brand-sub">selfcare app</p>
        </div>
      </div>

      <p class="title">Welcome to BLANCON Rwanda</p>
      <p class="muted">Registered number</p>

      <?php if ($error): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
      <?php endif; ?>

      <form method="post" action="">
        <div class="input-wrap">
          <input class="reg-field" id="regNumber" name="reg_number" type="text" inputmode="numeric" autocomplete="tel" placeholder="Enter registered number" maxlength="10" pattern="\d{10}" aria-label="Registered number" value="<?php echo isset($_POST['reg_number']) ? htmlspecialchars($_POST['reg_number']) : ''; ?>">
        </div>

        <div class="kbd" id="keypad" aria-hidden="false">
          <div class="key" data-key="1" tabindex="0">1</div>
          <div class="key" data-key="2" tabindex="0">2</div>
          <div class="key" data-key="3" tabindex="0">3</div>
          <div class="key" data-key="4" tabindex="0">4</div>
          <div class="key" data-key="5" tabindex="0">5</div>
          <div class="key" data-key="6" tabindex="0">6</div>
          <div class="key" data-key="7" tabindex="0">7</div>
          <div class="key" data-key="8" tabindex="0">8</div>
          <div class="key" data-key="9" tabindex="0">9</div>
          <div class="key del" id="delKey" tabindex="0">Delete</div>
          <div class="key" data-key="0" tabindex="0">0</div>
          <div class="key" id="clearKey" tabindex="0">Clear</div>
        </div>

        <button class="proceed" name="proceed" type="submit">Proceed to login</button>
      </form>

    </div>

    <script>
      (function(){
        var input = document.getElementById('regNumber');
        var keypad = document.getElementById('keypad');
        var del = document.getElementById('delKey');
        var clearKey = document.getElementById('clearKey');

        // Click/tap on on-screen keypad
        keypad.addEventListener('click', function(e){
          var target = e.target;
          var key = target.getAttribute('data-key');
          if (key !== null) {
            if ((input.value.replace(/\D/g,'')).length < 10) {
              input.value = input.value + key;
            }
            input.focus();
          }
        });

        // Make keypad usable via keyboard (Enter / Space)
        keypad.addEventListener('keydown', function(e){
          var t = e.target;
          if (!t.classList || !t.classList.contains('key')) return;
          if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            t.click();
          }
        });

        del.addEventListener('click', function(){
          input.value = input.value.slice(0, -1);
          input.focus();
        });

        clearKey.addEventListener('click', function(){
          input.value = '';
          input.focus();
        });

        // Keyboard input handling on the text field: allow digits and common controls
        input.addEventListener('keydown', function(e){
          var allowed = ['Backspace','Delete','ArrowLeft','ArrowRight','Tab','Enter'];
          if (allowed.indexOf(e.key) !== -1) return;
          // Allow numeric keys only
          if (/^[0-9]$/.test(e.key)) {
            if ((input.value.replace(/\D/g,'')).length >= 10) {
              e.preventDefault();
            }
            return;
          }
          // For any other key, prevent input
          e.preventDefault();
        });

        // Sanitize pasted content and typed input to digits only, max 10
        input.addEventListener('input', function(){
          input.value = input.value.replace(/\D/g,'').slice(0,10);
        });

        // Improve paste (strip non-digits immediately)
        input.addEventListener('paste', function(e){
          e.preventDefault();
          var pasted = (e.clipboardData || window.clipboardData).getData('text') || '';
          var digits = pasted.replace(/\D/g,'').slice(0, 10 - input.value.replace(/\D/g,'').length);
          if (digits) {
            input.value = (input.value + digits).replace(/\D/g,'').slice(0,10);
          }
        });
      })();
    </script>
  </body>
</html>
