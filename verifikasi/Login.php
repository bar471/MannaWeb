<!DOCTYPE html>
<html lang="id">
<head>
 <link rel="stylesheet" href="../style.css">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #f97316, #ef4444);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      overflow: hidden;
    }

    /* canvas partikel */
    #particles {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: 0;
    }

    .login-container {
      background-color: #fff;
      padding: 40px 35px;
      border-radius: 12px;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
      width: 380px;
      text-align: center;
      animation: fadeIn 0.6s ease-in-out;
      position: relative;
      z-index: 1; /* agar di atas partikel */
    }

    .login-container h2 {
      margin-bottom: 25px;
      color: #333;
      font-size: 26px;
      font-weight: 700;
    }

    .login-form {
      display: flex;
      flex-direction: column;
      gap: 18px;
    }

    .login-form input {
      padding: 14px;
      border: 1px solid #ddd;
      border-radius: 8px;
      font-size: 15px;
      transition: border 0.3s ease;
    }

    .login-form input:focus {
      border-color: #f97316;
      outline: none;
    }

    .login-form button {
      padding: 14px;
      border: none;
      border-radius: 8px;
      background: linear-gradient(135deg, #f97316, #ea580c);
      color: #fff;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: transform 0.2s ease, background 0.3s ease;
    }

    .login-form button:hover {
      transform: translateY(-2px);
      background: linear-gradient(135deg, #ea580c, #c2410c);
    }

    .register-btn {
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

    .register-btn:hover {
      background-color: #f3f4f6;
      border-color: #d1d5db;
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

    .error-message {
      color: #b91c1c;
      background-color: #fee2e2;
      border: 1px solid #fecaca;
      padding: 12px;
      border-radius: 8px;
      margin-bottom: 20px;
      font-size: 14px;
      text-align: left;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-10px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>
  
  <canvas id="particles"></canvas>

  <div class="login-container">
    <h2>Login</h2>

    <?php if (isset($_GET['error'])): ?>
      <div class="error-message">
        <?php
        if ($_GET['error'] == 'username_tidak_terdaftar') {
          echo "❌ Username tidak terdaftar.";
        } elseif ($_GET['error'] == 'password_salah') {
          echo "⚠️ Password salah.";
        } else {
          echo "Terjadi kesalahan.";
        }
        ?>
      </div>
    <?php endif; ?>

    <form class="login-form" action="authenticate.php" method="POST">
      <input type="text" name="login" placeholder="Masukkan Username atau Email" required>
      <input type="password" name="password" placeholder="Masukkan Password" required>
      <button type="submit">Login</button>
    </form>

    <p style="margin-top: 25px; font-size: 14px; color: #6b7280;">Belum punya akun?</p>
    <a href="register.php" class="register-btn">Daftar Sekarang</a>
    <a href="../index.php" class="login-btn">Halaman Utama</a>
  </div>

  <script>
    const canvas = document.getElementById("particles");
    const ctx = canvas.getContext("2d");

    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;

    const particles = [];

    class Particle {
      constructor() {
        this.x = Math.random() * canvas.width;
        this.y = Math.random() * canvas.height;
        this.radius = Math.random() * 2 + 1;
        this.dx = (Math.random() - 0.5) * 1;
        this.dy = (Math.random() - 0.5) * 1;
        this.color = "rgba(255,255,255,0.8)";
      }

      draw() {
        ctx.beginPath();
        ctx.arc(this.x, this.y, this.radius, 0, Math.PI * 2);
        ctx.fillStyle = this.color;
        ctx.fill();
      }

      update() {
        this.x += this.dx;
        this.y += this.dy;

        if (this.x < 0 || this.x > canvas.width) this.dx *= -1;
        if (this.y < 0 || this.y > canvas.height) this.dy *= -1;

        this.draw();
      }
    }

    for (let i = 0; i < 60; i++) {
      particles.push(new Particle());
    }

    function animate() {
      ctx.clearRect(0, 0, canvas.width, canvas.height);
      particles.forEach(p => p.update());
      requestAnimationFrame(animate);
    }

    animate();

    window.addEventListener("resize", () => {
      canvas.width = window.innerWidth;
      canvas.height = window.innerHeight;
    });
  </script>
</body>
</html>
