<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $senha = $_POST['senha'] ?? '';
    
    // Credenciais padrão para acessar o sistema
    if ($usuario === 'admin' && ($senha === '1234' || $senha === 'rezende')) {
        $_SESSION['logado'] = true;
        // Redireciona para a lista de fretes após logar, já que a calculadora é livre
        header("Location: listar.php");
        exit;
    } else {
        $erro = "Usuário ou senha incorretos!";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login – Sistema Rezende</title>
  <link rel="stylesheet" href="style.css">
  <script src="https://unpkg.com/lucide@latest"></script>
  <script>
    if (localStorage.getItem('theme') === 'dark') {
      document.documentElement.setAttribute('data-theme', 'dark');
    }
  </script>
  <style>
    body {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      background: #F0F2F5;
      padding: 16px;
    }
    .site-header { width: 100%; position: absolute; top: 0; padding: 20px; }
    .header-inner { max-width: 1200px; margin: 0 auto; display: flex; align-items: center; }
    .login-card {
      width: 100%;
      max-width: 400px;
      background: #fff;
      border-radius: var(--radius-lg);
      padding: 32px;
      box-shadow: var(--sombra-md);
      text-align: center;
      animation: fadeInUp .4s ease;
    }
    .login-icon {
      width: 64px;
      height: 64px;
      background: linear-gradient(135deg, var(--vermelho), var(--vermelho-escuro));
      color: #fff;
      border-radius: 16px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 24px;
      box-shadow: 0 8px 24px rgba(192,57,43,.3);
    }
    .login-card h1 {
      font-size: 24px;
      font-weight: 800;
      color: var(--cinza-900);
      margin-bottom: 8px;
    }
    .login-card p {
      color: var(--cinza-500);
      font-size: 14px;
      margin-bottom: 32px;
    }
    .erro-msg {
      background: #FEE2E2;
      color: #DC2626;
      padding: 12px;
      border-radius: var(--radius);
      font-size: 13px;
      font-weight: 600;
      margin-bottom: 24px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
    }
  </style>
</head>
<body>

<header class="site-header">
  <div class="header-inner">
    <div class="logo">
      <div class="logo-text">
        <strong>REZENDE</strong>
      </div>
    </div>
    <button id="themeToggle" class="action-btn toggle" style="margin-left:auto; border-radius:50%; width:40px; height:40px;" title="Alternar Tema">
      <i data-lucide="moon" id="themeIcon" style="width:18px;height:18px;"></i>
    </button>
  </div>
</header>

<div class="login-card">
  <div class="login-icon">
    <i data-lucide="lock" style="width:32px;height:32px;"></i>
  </div>
  <h1>Acesso Restrito</h1>
  <p>Faça login para gerenciar fretes e veículos.</p>

  <?php if(isset($erro)): ?>
  <div class="erro-msg"><i data-lucide="alert-circle" style="width:16px;height:16px;"></i> <?php echo $erro; ?></div>
  <?php endif; ?>

  <form method="POST">
    <div class="form-group" style="text-align:left;">
      <label for="usuario">Usuário</label>
      <input type="text" id="usuario" name="usuario" placeholder="Ex: admin" required style="padding: 12px; font-size:16px;">
    </div>
    <div class="form-group" style="text-align:left;">
      <label for="senha">Senha</label>
      <input type="password" id="senha" name="senha" placeholder="••••••••" required style="padding: 12px; font-size:16px;">
    </div>
    <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center; padding:12px; font-size:15px; margin-top:8px;">
      Entrar no Sistema <i data-lucide="arrow-right"></i>
    </button>
  </form>
</div>

<script>
  lucide.createIcons();

  const themeToggle = document.getElementById('themeToggle');
  const themeIcon = document.getElementById('themeIcon');
  const html = document.documentElement;
  
  function updateThemeIcon() {
    if (html.getAttribute('data-theme') === 'dark') {
      themeIcon.setAttribute('data-lucide', 'sun');
    } else {
      themeIcon.setAttribute('data-lucide', 'moon');
    }
    lucide.createIcons();
  }
  
  if (themeToggle) {
    updateThemeIcon();
    themeToggle.addEventListener('click', () => {
      if (html.getAttribute('data-theme') === 'dark') {
        html.removeAttribute('data-theme');
        localStorage.setItem('theme', 'light');
      } else {
        html.setAttribute('data-theme', 'dark');
        localStorage.setItem('theme', 'dark');
      }
      updateThemeIcon();
    });
  }
</script>

</body>
</html>
