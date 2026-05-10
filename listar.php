<?php 
include 'auth.php';
include 'db_conecta.php'; 
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lista de Fretes – Sistema Rezende</title>
  <meta name="description" content="Listagem completa de fretes registrados no sistema Rezende.">
  <link rel="stylesheet" href="style.css">
  <script src="https://unpkg.com/lucide@latest"></script>
  <script>
    if (localStorage.getItem('theme') === 'dark') {
      document.documentElement.setAttribute('data-theme', 'dark');
    }
  </script>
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
    <a href="listar.php" class="nav-link active">
      <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
      Lista de Fretes
    </a>
    <a href="cadastro_veiculo.php" class="nav-link highlight">
      <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path d="M12 4v16m8-8H4"/></svg>
      Cadastrar Veículo
    </a>
  </div>
</nav>

<!-- HERO -->
<div class="hero">
  <div class="hero-inner">
    <div class="hero-icon-wrap"><i data-lucide="clipboard-list" style="width:40px;height:40px;"></i></div>
    <div class="hero-text">
      <h1>Lista de Fretes</h1>
      <p>Acompanhe todas as entregas registradas e altere o status.</p>
    </div>
    <?php
      $total = $conn->query("SELECT COUNT(*) as c FROM fretes")->fetch_assoc()['c'] ?? 0;
      $valorTotal = $conn->query("SELECT SUM(valor_total) as s FROM fretes")->fetch_assoc()['s'] ?? 0;
    ?>
    <div class="hero-badge">
      <strong><?php echo $total; ?></strong>
      entregas · R$ <?php echo number_format($valorTotal, 0, ',', '.'); ?>
    </div>
  </div>
</div>

<!-- MAIN -->
<div class="container">

  <!-- STATS -->
  <?php
    $pendentes = $conn->query("SELECT COUNT(*) as c FROM fretes WHERE status='Pendente'")->fetch_assoc()['c'] ?? 0;
    $entregues = $conn->query("SELECT COUNT(*) as c FROM fretes WHERE status='Entregue'")->fetch_assoc()['c'] ?? 0;
    $semana    = $conn->query("SELECT COUNT(*) as c FROM fretes WHERE data_registro >= DATE_SUB(NOW(), INTERVAL 7 DAY)")->fetch_assoc()['c'] ?? 0;
  ?>
  <div class="stats-row">
    <div class="stat-card">
      <div class="stat-icon" style="color:var(--cinza-700)"><i data-lucide="package"></i></div>
      <div class="stat-info">
        <strong><?php echo $total; ?></strong>
        <span>Total de fretes</span>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon" style="color:var(--amarelo)"><i data-lucide="hourglass"></i></div>
      <div class="stat-info">
        <strong><?php echo $pendentes; ?></strong>
        <span>Pendentes</span>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon" style="color:var(--verde)"><i data-lucide="check-circle"></i></div>
      <div class="stat-info">
        <strong><?php echo $entregues; ?></strong>
        <span>Entregues</span>
      </div>
    </div>
  </div>

  <!-- TABLE CARD -->
  <div class="card">
    <div class="card-header">
      <div class="card-icon"><i data-lucide="clipboard-list"></i></div>
      <div>
        <h2>Fretes Registrados</h2>
        <p>Acompanhe e gerencie as entregas</p>
      </div>
      <a href="index.php" class="btn btn-secondary" style="margin-left:auto;padding:8px 18px;font-size:13px;">
        + Novo Frete
      </a>
    </div>

    <div class="table-wrap">
      <?php
        $res = $conn->query("SELECT * FROM fretes ORDER BY id DESC");
        $count = $res->num_rows;
      ?>

      <?php if ($count === 0): ?>
        <div class="empty-state">
          <div class="empty-icon"><i data-lucide="truck" style="width:56px;height:56px;"></i></div>
          <h3>Nenhum frete registrado</h3>
          <p>Calcule seu primeiro frete para começar.</p>
        </div>
      <?php else: ?>
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Material</th>
            <th>Distância</th>
            <th>Peso</th>
            <th style="text-align:center;">Urgência</th>
            <th>Valor Total</th>
            <th style="text-align:center;">Status</th>
            <th style="text-align:center;">Ações</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $res->fetch_assoc()):
            $isEntregue    = $row['status'] === 'Entregue';
            $proximoStatus = $isEntregue ? 'Pendente' : 'Entregue';
            $badgeClass    = $isEntregue ? 'badge-success' : 'badge-warning';
            $statusIcon    = $isEntregue ? 'check-circle' : 'hourglass';
            $statusEmoji   = $isEntregue ? '[OK]' : '[Pendente]';
            $data_fmt      = isset($row['data_registro']) && $row['data_registro'] ? date('d/m/Y', strtotime($row['data_registro'])) : date('d/m/Y');
            $valor_fmt     = 'R$ ' . number_format($row['valor_total'], 2, ',', '.');
            $dist_fmt      = number_format($row['distancia'], 1, ',', '.') . ' km';
            $peso_fmt      = ($row['peso'] > 0) ? number_format($row['peso'], 0, ',', '.') . ' kg' : 'Não informado';
            $id_fmt        = str_pad($row['id'], 4, '0', STR_PAD_LEFT);

            $whatsappMsg = urlencode(
              "*COMPROVANTE DE FRETE — HOME CENTER REZENDE*\n" .
              "━━━━━━━━━━━━━━━━━━━━━━━━\n" .
              "*Frete Nº:* #{$id_fmt}\n" .
              "*Material:* {$row['material']}\n" .
              "*Distância:* {$dist_fmt}\n" .
              "*Peso da Carga:* {$peso_fmt}\n" .
              (isset($row['urgencia']) && $row['urgencia'] === 'Alta' ? "*Urgência:* ALTA (Imediata)\n" : "") .
              "*Data:* {$data_fmt}\n" .
              "{$statusEmoji} *Status:* {$row['status']}\n" .
              "━━━━━━━━━━━━━━━━━━━━━━━━\n" .
              "*VALOR TOTAL: {$valor_fmt}*\n" .
              "━━━━━━━━━━━━━━━━━━━━━━━━\n" .
              "_Este comprovante é emitido pelo sistema interno da Home Center Rezende._\n" .
              "_Para mais informações, entre em contato conosco._"
            );

          ?>
          <tr>
            <td style="color:var(--cinza-500);font-size:12px;font-weight:600;">#<?php echo $row['id']; ?></td>
            <td style="font-weight:700;color:var(--cinza-900);"><?php echo htmlspecialchars($row['material']); ?></td>
            <td style="color:var(--cinza-500);"><?php echo number_format($row['distancia'], 1, ',', '.'); ?> km</td>
            <td style="color:var(--cinza-500);"><?php echo $row['peso'] > 0 ? number_format($row['peso'], 0, ',', '.') . ' kg' : '—'; ?></td>
            <td style="text-align:center;">
              <?php if(isset($row['urgencia']) && $row['urgencia'] === 'Alta'): ?>
                <span class="badge" style="background:#FEE2E2;color:#DC2626;border:1px solid #FECACA;"><i data-lucide="alert-triangle" style="width:12px;height:12px;"></i> Alta</span>
              <?php else: ?>
                <span style="color:var(--cinza-500);font-size:13px;">Normal</span>
              <?php endif; ?>
            </td>
            <td style="font-weight:800;color:var(--vermelho);font-size:15px;">
              R$ <?php echo number_format($row['valor_total'], 2, ',', '.'); ?>
            </td>
            <td style="text-align:center;">
              <span class="badge <?php echo $badgeClass; ?>"><i data-lucide="<?php echo $statusIcon; ?>" style="width:14px;height:14px;"></i> <?php echo $row['status']; ?></span>
            </td>
            <td style="text-align:center;">
              <div style="display:flex;justify-content:center;gap:6px;flex-wrap:wrap;">
                <a href="javascript:void(0)" onclick="openAuthModal('acoes_frete.php?id=<?php echo $row['id']; ?>&status=<?php echo $proximoStatus; ?>')"
                   class="action-btn toggle" title="Mudar status para <?php echo $proximoStatus; ?>"><i data-lucide="refresh-cw" style="width:16px;height:16px;"></i></a>
                <a href="https://api.whatsapp.com/send?text=<?php echo $whatsappMsg; ?>"
                   target="_blank" class="action-btn whatsapp" title="Enviar via WhatsApp"><i data-lucide="message-circle" style="width:16px;height:16px;"></i></a>
                <a href="pdf_frete.php?id=<?php echo $row['id']; ?>"
                   target="_blank" class="action-btn pdf" title="Gerar PDF do Frete"><i data-lucide="file-text" style="width:16px;height:16px;"></i></a>
                <a href="javascript:void(0)" onclick="if(confirm('Excluir este frete?')) openAuthModal('acoes_frete.php?excluir=<?php echo $row['id']; ?>')"
                   class="action-btn delete" title="Excluir"><i data-lucide="trash-2" style="width:16px;height:16px;"></i></a>
              </div>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
      <?php endif; ?>
    </div>
  </div>

</div>

<!-- MODAL DE AUTENTICAÇÃO (Para Ações) -->
<div class="modal-overlay" id="authActionModal">
  <div class="modal-content" style="max-width:350px;">
    <div class="modal-header">
      <h3 style="display:flex;align-items:center;gap:8px;"><i data-lucide="lock"></i> Autorização</h3>
      <button class="modal-close" type="button" onclick="closeAuthModal()"><i data-lucide="x"></i></button>
    </div>
    <div class="modal-body">
      <p style="font-size:13px;color:var(--cinza-500);margin-bottom:16px;">Insira o usuário e a senha para liberar esta ação.</p>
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

<footer>
  <div style="display:flex; justify-content:center; gap:24px; margin-bottom:8px; font-weight:600; color:var(--cinza-700); font-size:13px;">
    <span style="display:inline-flex;align-items:center;gap:4px;"><i data-lucide="map-pin" style="width:14px;height:14px;color:var(--vermelho);"></i> Planaltina</span>
    <span style="display:inline-flex;align-items:center;gap:4px;"><i data-lucide="map-pin" style="width:14px;height:14px;color:var(--vermelho);"></i> Sobradinho</span>
    <span style="display:inline-flex;align-items:center;gap:4px;"><i data-lucide="map-pin" style="width:14px;height:14px;color:var(--vermelho);"></i> Posse - GO</span>
  </div>
  <p>© <?php echo date('Y'); ?> Sistema de Frete Interno – Home Center Rezende. Todos os direitos reservados.</p>
</footer>

<?php if (isset($_GET['msg'])): ?>
<div class="toast success" id="toast">
  <i data-lucide="check-circle"></i> <?php echo htmlspecialchars($_GET['msg']); ?>
</div>
<script>setTimeout(() => document.getElementById('toast').remove(), 3500);</script>
<?php endif; ?>

<script>
  let pendingActionUrl = null;

  function openAuthModal(url) {
    pendingActionUrl = url;
    document.getElementById('authUsuario').value = '';
    document.getElementById('authSenha').value = '';
    document.getElementById('authErrorMsg').style.display = 'none';
    document.getElementById('authActionModal').classList.add('show');
    lucide.createIcons();
  }

  function closeAuthModal() {
    document.getElementById('authActionModal').classList.remove('show');
    pendingActionUrl = null;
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

    fetch('auth_ajax.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: 'usuario=' + encodeURIComponent(user) + '&senha=' + encodeURIComponent(pass)
    })
    .then(res => res.json())
    .then(data => {
      if (data.success && pendingActionUrl) {
        window.location.href = pendingActionUrl;
      } else {
        btn.innerHTML = 'Liberar <i data-lucide="unlock"></i>';
        lucide.createIcons();
        btn.disabled = false;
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
<style>@keyframes spin { to { transform: rotate(360deg); } } .spin { animation: spin 1s linear infinite; }</style>

</body>
</html>