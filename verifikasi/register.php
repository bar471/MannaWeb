  <!DOCTYPE html>
  <html lang="id">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <style>
      * {margin:0; padding:0; box-sizing:border-box;}
      body {
        font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;
        background:linear-gradient(135deg,#f97316,#ef4444);
        display:flex; justify-content:center; align-items:center; height:100vh;
        overflow:hidden;
      }
      canvas#particles {
        position:fixed; top:0; left:0; width:100%; height:100%;
        z-index:-1; background:transparent;
      }
      .register-container {
        background:#fff; padding:40px 35px; border-radius:12px;
        box-shadow:0 6px 20px rgba(0,0,0,0.15);
        width:400px; text-align:center; animation:fadeIn .6s ease-in-out;
        position:relative; z-index:1;
      }
      .register-container h2 {margin-bottom:25px; color:#333; font-size:26px; font-weight:700;}
      .register-form {display:flex; flex-direction:column; gap:18px;}
      .register-form input {
        padding:14px; border:1px solid #ddd; border-radius:8px;
        font-size:15px; transition:border .3s ease;
      }
      .register-form input:focus {border-color:#f97316; outline:none;}
      .register-form button {
        padding:14px; border:none; border-radius:8px;
        background:linear-gradient(135deg,#f97316,#ea580c);
        color:#fff; font-size:16px; font-weight:600; cursor:pointer;
        transition:transform .2s ease, background .3s ease;
      }
      .register-form button:hover {transform:translateY(-2px); background:linear-gradient(135deg,#ea580c,#c2410c);}
      .login-btn {
        padding:12px; border-radius:8px; border:1px solid #e5e7eb;
        background:#f9fafb; color:#374151; font-size:15px; font-weight:600;
        cursor:pointer; transition:.3s ease; display:inline-block;
        text-decoration:none; width:100%; margin-top:15px;
      }
      .login-btn:hover {background:#f3f4f6; border-color:#d1d5db;}
      .error-message {
        color:#b91c1c; background:#fee2e2; border:1px solid #fecaca;
        padding:12px; border-radius:8px; margin-bottom:20px;
        font-size:14px; text-align:left;
      }
          .login-btn {
      padding: 12px;
      border-radius: 8px;
      border: 1px solid #e5e7eb;
      background-color: #f9fafb;
      color: #374151;
      font-size: 15px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      display: inline-block;
      text-decoration: none;
      width: 100%;
      margin-top: 15px;
    }

    .login-btn:hover {
      background-color: #f3f4f6;
      border-color: #d1d5db;
    }
      @keyframes fadeIn {from{opacity:0; transform:translateY(-10px);} to{opacity:1; transform:translateY(0);}}
    </style>
  </head>
  <body>
    <!-- Canvas Partikel Abu -->
    <canvas id="particles"></canvas>

    <div class="register-container">
      <h2>Register</h2>

      <?php if (isset($_GET['error'])): ?>
        <div class="error-message">
          <?php
            if ($_GET['error']=='user_exists') echo "⚠️ Username atau email sudah terdaftar.";
            elseif ($_GET['error']=='mismatch') echo "❌ Konfirmasi password tidak cocok.";
          ?>
        </div>
      <?php endif; ?>

      <form class="register-form" action="process_register.php" method="POST">
        <input type="text" name="username" placeholder="Masukkan Username" required>
        <input type="email" name="email" placeholder="Masukkan Email" required>
        <input type="password" name="password" placeholder="Masukkan Password" required>
        <input type="password" name="confirm_password" placeholder="Konfirmasi Password" required>
        <button type="submit">Daftar</button>
      </form>

      <p style="margin-top:25px; font-size:14px; color:#6b7280;">Sudah punya akun?</p>
      <a href="Login.php" class="login-btn">Login Sekarang</a>
      <a href="../index.php" class="login-btn">Halaman Utama</a>
    </div>

    <script>
      const canvas = document.getElementById('particles');
      const ctx = canvas.getContext('2d');
      canvas.width = window.innerWidth;
      canvas.height = window.innerHeight;

      let particles = [];
      const particleCount = 100;

      class Particle {
        constructor() {
          this.x = Math.random() * canvas.width;
          this.y = Math.random() * canvas.height;
          this.size = Math.random() * 3 + 1;
          this.speedY = Math.random() * 1 + 0.5;
          this.opacity = Math.random() * 0.5 + 0.3;
        }
        update() {
          this.y += this.speedY;
          if (this.y > canvas.height) {
            this.y = 0;
            this.x = Math.random() * canvas.width;
          }
        }
        draw() {
          ctx.fillStyle = `rgba(200,200,200,${this.opacity})`;
          ctx.beginPath();
          ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
          ctx.fill();
        }
      }

      function initParticles() {
        particles = [];
        for (let i = 0; i < particleCount; i++) {
          particles.push(new Particle());
        }
      }

      function animateParticles() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        particles.forEach(p => { p.update(); p.draw(); });
        requestAnimationFrame(animateParticles);
      }

      window.addEventListener('resize', () => {
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
        initParticles();
      });

      initParticles();
      animateParticles();
    </script>
  </body>

  </html>
