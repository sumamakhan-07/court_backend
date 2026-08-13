<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>LexVault — Legal Case Retrieval & Verification System</title>
  <link rel="stylesheet" href="{{ asset('css/app.css') }}" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=IM+Fell+English:ital@0;1&family=Inter:wght@300;400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
</head>
<body class="login-page">

  <div class="login-container">
    <div class="login-brand">
      <div class="brand-seal">
        <svg viewBox="0 0 80 80" width="80" height="80" fill="none">
          <circle cx="40" cy="40" r="38" stroke="#C8A96A" stroke-width="1.5"/>
          <line x1="40" y1="20" x2="40" y2="60" stroke="#C8A96A" stroke-width="1.5"/>
          <line x1="25" y1="30" x2="55" y2="30" stroke="#C8A96A" stroke-width="1.5"/>
        </svg>
      </div>
      <h1 class="brand-name">LexVault</h1>
      <p class="brand-sub">Legal Case Retrieval &amp; Verification System</p>
      <div class="brand-divider"></div>
      <blockquote class="brand-quote">
        "Justice requires not only the right ruling, but the right record."
      </blockquote>
    </div>

    <div class="login-form-panel">
      <h2 class="form-title">Sign In</h2>
      <p class="form-subtitle">Access is restricted to authorized personnel only.</p>

      <div id="auth-error" style="display:none;color:var(--danger);margin-bottom:1rem;font-size:0.85rem;"></div>

      <form class="auth-form" id="login-form" action="#" method="POST">
        @csrf
        <div class="field-group">
          <label for="username">Email</label>
          <input type="text" id="username" name="email" placeholder="Enter your email" required />
        </div>
        <div class="field-group">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" placeholder="Enter your password" required />
        </div>
        <button type="submit" class="btn-primary btn-full">Sign In</button>
      </form>

      <div class="mt-4" style="text-align:center;">
        <button type="button" id="show-signup" style="background:transparent;border:1px solid #e5e7eb;padding:8px 12px;border-radius:8px;cursor:pointer;color:#111827;font-weight:600;font-size:12px;">
          Create an account (Sign Up)
        </button>
      </div>

      <div id="signup-panel" class="mt-4" style="display:none;">
        <h3 class="form-title" style="font-size:16px;margin-bottom:8px;">Sign Up</h3>
        <form class="auth-form" id="register-form" action="#" method="POST">
          @csrf
          <div class="field-group">
            <label for="reg-name">Full Name</label>
            <input type="text" id="reg-name" name="name" placeholder="Full Name" required />
          </div>
          <div class="field-group">
            <label for="reg-email">Email</label>
            <input type="email" id="reg-email" name="email" placeholder="Email Address" required />
          </div>
          <div class="field-group">
            <label for="reg-password">Password</label>
            <input type="password" id="reg-password" name="password" placeholder="Password (min 6 chars)" required />
          </div>
          <div class="field-group">
            <label for="reg-password-confirm">Confirm Password</label>
            <input type="password" id="reg-password-confirm" name="password_confirmation" placeholder="Confirm Password" required />
          </div>
          <button type="submit" class="btn-primary btn-full">Sign Up</button>
        </form>
      </div>

      <script>
        const authError = document.getElementById('auth-error');
        function showError(msg) {
          authError.textContent = msg;
          authError.style.display = 'block';
        }
        function clearError() {
          authError.textContent = '';
          authError.style.display = 'none';
        }

        document.getElementById('show-signup').addEventListener('click', () => {
          document.getElementById('signup-panel').style.display = 'block';
          document.getElementById('show-signup').style.display = 'none';
        });

        document.getElementById('register-form').addEventListener('submit', async (e) => {
          e.preventDefault();
          clearError();

          const name = document.getElementById('reg-name').value.trim();
          const email = document.getElementById('reg-email').value.trim();
          const password = document.getElementById('reg-password').value;
          const password_confirmation = document.getElementById('reg-password-confirm').value;

          try {
            const res = await fetch('/api/register', {
              method: 'POST',
              headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
              },
              body: JSON.stringify({
                name,
                email,
                password,
                password_confirmation
              })
            });

            const data = await res.json();
            if (!res.ok) {
              showError(data.message || 'Registration failed');
              return;
            }

            localStorage.setItem('token', data.access_token);
            localStorage.setItem('role', 'ADMIN');
            localStorage.setItem('user_name', name || 'Officer');

            window.location.href = '/dashboard';
          } catch (err) {
            console.error(err);
            showError('Network error during sign up');
          }
        });

        document.getElementById('login-form').addEventListener('submit', async (e) => {
          e.preventDefault();
          clearError();
          const username = document.getElementById('username').value.trim();
          const password = document.getElementById('password').value;

          try {
            const res = await fetch('/api/login', {
              method: 'POST',
              headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
              },
              body: JSON.stringify({
                email: username,
                password: password
              })
            });

            const data = await res.json();
            if (!res.ok) {
              showError(data.message || 'Invalid login credentials');
              return;
            }

            localStorage.setItem('token', data.access_token);
            // Role: decide based on email suffix for quick testing.
            // admin@... => ADMIN, legal@... => LEGAL_OFFICER
            const role = username.toLowerCase().includes('legal@') ? 'LEGAL_OFFICER' : 'ADMIN';
            localStorage.setItem('role', role);
            localStorage.setItem('user_name', role === 'LEGAL_OFFICER' ? 'Legal Officer' : 'Administrator');

            window.location.href = '/dashboard';
          } catch (err) {
            console.error(err);
            showError('Network error during login');
          }
        });
      </script>
    </div>
  </div>
</body>
</html>

