<?php 
include 'auth.php';
include 'db_conecta.php'; 
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cadastrar Veículo – Sistema Rezende</title>
  <meta name="description" content="Cadastre veículos e motoristas para o cálculo de frete Rezende.">
  <link rel="stylesheet" href="style.css">
  <script src="https://unpkg.com/lucide@latest"></script>
  <script>
    if (localStorage.getItem('theme') === 'dark') {
      document.documentElement.setAttribute('data-theme', 'dark');
    }
  </script>
  <style>
    .form-page { max-width: 560px; margin: 0 auto; padding-top: 8px; }
    .input-icon { position: relative; }
    .input-icon span {
      position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
      font-size: 16px; pointer-events: none;
    }
    .input-icon input { padding-left: 42px; }
    .preview-card {
      background: linear-gradient(135deg, var(--vermelho), var(--vermelho-escuro));
      border-radius: var(--radius-lg);
      padding: 24px;
      color: #fff;
      margin-top: 24px;
      display: none;
      animation: fadeInUp .3s ease;
    }
    .preview-card.visible { display: block; }
    .preview-card h3 { font-size: 20px; font-weight: 800; margin-bottom: 4px; }
    .preview-card p  { font-size: 13px; opacity: .8; }
    .preview-row { display: flex; justify-content: space-between; align-items: center; margin-top: 16px; padding-top: 16px; border-top: 1px solid rgba(255,255,255,.2); }
    .preview-stat strong { font-size: 22px; font-weight: 900; display: block; }
    .preview-stat span { font-size: 11px; opacity: .7; text-transform: uppercase; letter-spacing: .5px; }
  </style>
</head>
<body>

<!-- HEADER -->
<header class="site-header">
  <div class="header-inner">
    <a href="index.php" class="logo">
      <div class="logo-icon"><i data-lucide="truck"></i></div>
      <div class="logo-text">
        <strong>REZENDE</strong>
        <span>Tudo para construção</span>
      </div>
    </a>
    <button id="themeToggle" class="action-btn toggle" style="margin-left:auto; border-radius:50%; width:40px; height:40px;" title="Alternar Tema">
      <i data-lucide="moon" id="themeIcon" style="width:18px;height:18px;"></i>
    </button>
  </div>
</header>

<!-- NAV -->
<nav class="site-nav">
  <div class="nav-inner">
    <a href="index.php" class="nav-link">
      <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
      Calcular Frete
    </a>
    <a href="listar.php" class="nav-link">
      <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
      Lista de Fretes
    </a>
    <a href="cadastro_veiculo.php" class="nav-link active highlight">
      <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path d="M12 4v16m8-8H4"/></svg>
      Cadastrar Veículo
    </a>
  </div>
</nav>

<!-- HERO -->
<div class="hero">
  <div class="hero-inner">
    <div class="hero-icon-wrap"><i data-lucide="tractor" style="width:40px;height:40px;"></i></div>
    <div class="hero-text">
      <h1>Cadastrar Veículo</h1>
      <p>Adicione caminhões e motoristas para usar no cálculo de frete.</p>
    </div>
    <?php
      $totalVeiculos = $conn->query("SELECT COUNT(*) as c FROM veiculos")->fetch_assoc()['c'] ?? 0;
    ?>
    <div class="hero-badge">
      <strong><?php echo $totalVeiculos; ?></strong>
      veículos cadastrados
    </div>
  </div>
</div>

<!-- MAIN -->
<div class="container">
  <div class="form-page">

    <div class="card">
      <div class="card-header">
        <div class="card-icon"><i data-lucide="truck"></i></div>
        <div>
          <h2>Dados do Veículo</h2>
          <p>Preencha as informações do caminhão</p>
        </div>
      </div>
      <div class="card-body">
        <form action="salvar_veiculo.php" method="POST" id="veiculoForm">

          <div class="form-row">
            <div>
              <label for="marca">Marca</label>
              <div class="input-icon">
                <span><i data-lucide="factory" style="width:16px;height:16px;"></i></span>
                <input type="text" id="marca" name="marca" placeholder="Ex: Volvo" required oninput="updatePreview()">
              </div>
            </div>
            <div>
              <label for="modelo">Modelo</label>
              <div class="input-icon">
                <span><i data-lucide="tag" style="width:16px;height:16px;"></i></span>
                <input type="text" id="modelo" name="modelo" placeholder="Ex: FH 540" required oninput="updatePreview()">
              </div>
            </div>
          </div>

          <div class="form-row">
            <div>
              <label for="km_litro">Consumo (KM/Litro)</label>
              <div class="input-icon">
                <span><i data-lucide="fuel" style="width:16px;height:16px;"></i></span>
                <input type="number" id="km_litro" name="km_litro" step="0.01" placeholder="Ex: 3.5" required oninput="updatePreview()">
              </div>
            </div>
            <div>
              <label for="motorista">Nome do Motorista</label>
              <div class="input-icon">
                <span><i data-lucide="user" style="width:16px;height:16px;"></i></span>
                <input type="text" id="motorista" name="motorista" placeholder="Nome completo" required oninput="updatePreview()">
              </div>
            </div>
          </div>

          <!-- PREVIEW CARD -->
          <div class="preview-card" id="previewCard">
            <h3 id="prevMarca">Veículo</h3>
            <p id="prevMotorista">Motorista</p>
            <div class="preview-row">
              <div class="preview-stat">
                <strong id="prevKm">—</strong>
                <span>km/litro</span>
              </div>
              <div><i data-lucide="truck" style="width:40px;height:40px;opacity:.8;"></i></div>
            </div>
          </div>

          <div style="margin-top:24px;">
            <button type="submit" class="btn btn-primary" id="submitBtn">
              <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M5 13l4 4L19 7"/></svg>
              Confirmar Cadastro
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- VEÍCULOS CADASTRADOS -->
    <?php $veics = $conn->query("SELECT * FROM veiculos ORDER BY id DESC"); ?>
    <?php if ($veics->num_rows > 0): ?>
    <div class="card" style="margin-top:24px;animation-delay:.15s;">
      <div class="card-header">
        <div class="card-icon"><i data-lucide="clipboard-list"></i></div>
        <div>
          <h2>Frota Cadastrada</h2>
          <p><?php echo $veics->num_rows; ?> veículo(s) no sistema</p>
        </div>
      </div>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Motorista</th>
              <th>Veículo</th>
              <th>Consumo</th>
              <th style="text-align:center;">Ações</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($v = $veics->fetch_assoc()): ?>
            <tr>
              <td style="font-weight:700;display:flex;align-items:center;gap:6px;"><i data-lucide="user" style="width:14px;height:14px;color:var(--cinza-500);"></i> <?php echo htmlspecialchars($v['motorista']); ?></td>
              <td style="color:var(--cinza-500);"><?php echo htmlspecialchars($v['marca'] . ' ' . $v['modelo']); ?></td>
              <td>
                <span class="badge badge-success" style="display:inline-flex;align-items:center;gap:4px;"><i data-lucide="fuel" style="width:12px;height:12px;"></i> <?php echo $v['km_litro']; ?> km/l</span>
              </td>
              <td style="text-align:center;">
                <button type="button" class="action-btn toggle" title="Editar Veículo" onclick="openAuthModal(<?php echo $v['id']; ?>, '<?php echo htmlspecialchars(addslashes($v['marca'])); ?>', '<?php echo htmlspecialchars(addslashes($v['modelo'])); ?>', <?php echo $v['km_litro']; ?>, '<?php echo htmlspecialchars(addslashes($v['motorista'])); ?>')">
                  <i data-lucide="edit-2" style="width:16px;height:16px;"></i>
                </button>
              </td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
    <?php endif; ?>

  </div>
</div>

<!-- MODAL DE AUTENTICAÇÃO (Para Editar) -->
<div class="modal-overlay" id="authEditModal">
  <div class="modal-content" style="max-width:350px;">
    <div class="modal-header">
      <h3 style="display:flex;align-items:center;gap:8px;"><i data-lucide="lock"></i> Autorização</h3>
      <button class="modal-close" type="button" onclick="closeAuthModal()"><i data-lucide="x"></i></button>
    </div>
    <div class="modal-body">
      <p style="font-size:13px;color:var(--cinza-500);margin-bottom:16px;">Insira o usuário e a senha para liberar a edição deste veículo.</p>
      <div id="authErrorMsg" style="display:none;color:#DC2626;background:#FEE2E2;padding:8px 12px;border-radius:8px;font-size:13px;font-weight:600;margin-bottom:16px;"></div>
      <div class="form-group">
        <label for="authUsuario">Usuário</label>
        <input type="text" id="authUsuario" placeholder="Seu usuário" required>
      </div>
      <div class="form-group" style="margin-bottom:0;">
        <label for="authSenha">Senha</label>
        <input type="password" id="authSenha" placeholder="Sua senha" required>
      </div>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-secondary" onclick="closeAuthModal()">Cancelar</button>
      <button type="button" class="btn btn-primary" onclick="submitAuth()" id="btnAuthSubmit">Liberar <i data-lucide="unlock"></i></button>
    </div>
  </div>
</div>

<!-- MODAL DE EDIÇÃO DO VEÍCULO -->
<div class="modal-overlay" id="editVeiculoModal">
  <div class="modal-content">
    <div class="modal-header">
      <h3 style="display:flex;align-items:center;gap:8px;"><i data-lucide="edit-3"></i> Editar Veículo</h3>
      <button class="modal-close" type="button" onclick="closeEditModal()"><i data-lucide="x"></i></button>
    </div>
    <form action="editar_veiculo.php" method="POST" id="formEditarVeiculo">
      <div class="modal-body">
        <input type="hidden" id="edit_id" name="id">
        <div class="form-row" style="margin-bottom:16px;">
          <div>
            <label for="edit_marca">Marca</label>
            <input type="text" id="edit_marca" name="marca" required>
          </div>
          <div>
            <label for="edit_modelo">Modelo</label>
            <input type="text" id="edit_modelo" name="modelo" required>
          </div>
        </div>
        <div class="form-row" style="margin-bottom:0;">
          <div>
            <label for="edit_km_litro">Consumo (KM/L)</label>
            <input type="number" id="edit_km_litro" name="km_litro" step="0.01" required>
          </div>
          <div>
            <label for="edit_motorista">Motorista</label>
            <input type="text" id="edit_motorista" name="motorista" required>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="closeEditModal()">Cancelar</button>
        <button type="submit" class="btn btn-success" onclick="this.innerHTML='Salvando...'">Salvar Alterações</button>
      </div>
    </form>
  </div>
</div>

<footer>
  <div style="display:flex; justify-content:center; gap:24px; margin-bottom:8px; font-weight:600; color:var(--cinza-700); font-size:13px;">
    <span style="display:inline-flex;align-items:center;gap:4px;"><i data-lucide="map-pin" style="width:14px;height:14px;color:var(--vermelho);"></i> Planaltina</span>
    <span style="display:inline-flex;align-items:center;gap:4px;"><i data-lucide="map-pin" style="width:14px;height:14px;color:var(--vermelho);"></i> Sobradinho</span>
    <span style="display:inline-flex;align-items:center;gap:4px;"><i data-lucide="map-pin" style="width:14px;height:14px;color:var(--vermelho);"></i> Posse - GO</span>
  </div>
  <p>© <?php echo date('Y'); ?> Sistema de Frete Interno – Home Center Rezende. Todos os direitos reservados.</p>
</footer>

<script>
  // Variáveis para armazenar temporariamente o veículo sendo editado
  let editingVeiculo = null;

  function openAuthModal(id, marca, modelo, km, motorista) {
    editingVeiculo = {id, marca, modelo, km, motorista};
    document.getElementById('authUsuario').value = '';
    document.getElementById('authSenha').value = '';
    document.getElementById('authErrorMsg').style.display = 'none';
    document.getElementById('authEditModal').classList.add('show');
    lucide.createIcons();
  }

  function closeAuthModal() {
    document.getElementById('authEditModal').classList.remove('show');
    editingVeiculo = null;
  }

  function submitAuth() {
    const user = document.getElementById('authUsuario').value;
    const pass = document.getElementById('authSenha').value;
    const btn = document.getElementById('btnAuthSubmit');
    const erroMsg = document.getElementById('authErrorMsg');

    if(!user || !pass) return;

    btn.innerHTML = '<i data-lucide="loader" class="spin" style="width:16px;height:16px;"></i> Verificando...';
    lucide.createIcons();
    btn.disabled = true;

    // Fazer chamada AJAX para validar credenciais
    fetch('auth_ajax.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: 'usuario=' + encodeURIComponent(user) + '&senha=' + encodeURIComponent(pass)
    })
    .then(res => res.json())
    .then(data => {
      btn.innerHTML = 'Liberar <i data-lucide="unlock"></i>';
      lucide.createIcons();
      btn.disabled = false;

      if (data.success) {
        // Sucesso: fecha o modal de auth e abre o de edição
        document.getElementById('authEditModal').classList.remove('show');
        openEditModal();
      } else {
        erroMsg.textContent = data.message || 'Usuário ou senha incorretos.';
        erroMsg.style.display = 'block';
      }
    })
    .catch(err => {
      btn.disabled = false;
      btn.innerHTML = 'Liberar <i data-lucide="unlock"></i>';
      lucide.createIcons();
      erroMsg.textContent = 'Erro ao conectar. Tente novamente.';
      erroMsg.style.display = 'block';
    });
  }

  function openEditModal() {
    if(!editingVeiculo) return;
    
    document.getElementById('edit_id').value = editingVeiculo.id;
    document.getElementById('edit_marca').value = editingVeiculo.marca;
    document.getElementById('edit_modelo').value = editingVeiculo.modelo;
    document.getElementById('edit_km_litro').value = editingVeiculo.km;
    document.getElementById('edit_motorista').value = editingVeiculo.motorista;

    document.getElementById('editVeiculoModal').classList.add('show');
    lucide.createIcons();
  }

  function closeEditModal() {
    document.getElementById('editVeiculoModal').classList.remove('show');
    editingVeiculo = null;
  }

  function updatePreview() {
    const marca     = document.getElementById('marca').value;
    const modelo    = document.getElementById('modelo').value;
    const km        = document.getElementById('km_litro').value;
    const motorista = document.getElementById('motorista').value;
    const card      = document.getElementById('previewCard');

    if (marca || modelo || motorista) {
      card.classList.add('visible');
      document.getElementById('prevMarca').textContent     = [marca, modelo].filter(Boolean).join(' ') || 'Veículo';
      document.getElementById('prevMotorista').textContent = motorista || 'Motorista';
      document.getElementById('prevKm').textContent        = km ? parseFloat(km).toFixed(2) : '—';
    } else {
      card.classList.remove('visible');
    }
  }

  document.getElementById('veiculoForm').addEventListener('submit', function() {
    const btn = document.getElementById('submitBtn');
    btn.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="animation:spin .8s linear infinite"><path d="M21 12a9 9 0 11-6.219-8.56"/></svg> Salvando...';
    btn.disabled = true;
  });
</script>
<style>@keyframes spin { to { transform: rotate(360deg); } }</style>

<?php if (isset($_GET['msg'])): ?>
<div class="toast success" id="toast">
  <i data-lucide="check-circle"></i> <?php echo htmlspecialchars($_GET['msg']); ?>
</div>
<script>setTimeout(() => document.getElementById('toast').remove(), 3500);</script>
<?php endif; ?>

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