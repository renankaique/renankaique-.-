<?php 
include 'db_conecta.php'; 
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Calcular Frete – Sistema Rezende</title>
  <meta name="description" content="Sistema interno de cálculo de frete – Home Center Rezende.">
  <link rel="stylesheet" href="style.css">
  <script src="https://unpkg.com/lucide@latest"></script>
  <script>
    if (localStorage.getItem('theme') === 'dark') {
      document.documentElement.setAttribute('data-theme', 'dark');
    }
  </script>
  <link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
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
    <a href="index.php" class="nav-link active">
      <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
      Calcular Frete
    </a>
    <a href="listar.php" class="nav-link">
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
    <div class="hero-icon-wrap"><i data-lucide="truck" style="width:40px;height:40px;"></i></div>
    <div class="hero-text">
      <h1>Cálculo de Frete</h1>
      <p>Registre e valorize suas entregas de forma rápida e precisa.</p>
    </div>
    <div class="hero-badge">
      <?php
        $total = $conn->query("SELECT COUNT(*) as c FROM fretes")->fetch_assoc()['c'] ?? 0;
      ?>
      <strong><?php echo $total; ?></strong>
      fretes registrados
    </div>
  </div>
</div>

<!-- MAIN -->
<div class="container">
  <div class="page-grid">

    <!-- DASHBOARD PANEL -->
    <div style="animation: fadeInUp .4s ease both;">
      <div class="dashboard-panel">
        <div class="dash-header">
          <div>
            <h3>Painel de Operações</h3>
            <p>Resumo de atividades do sistema</p>
          </div>
          <div class="dash-date">
            <i data-lucide="calendar"></i>
            <?php echo date('d/m/Y'); ?>
          </div>
        </div>
        
        <div class="dash-grid">
          <div class="dash-card-mini">
            <div class="icon-wrap" style="color: #38bdf8;"><i data-lucide="truck"></i></div>
            <div class="dash-info">
              <span class="label">Veículos Ativos</span>
              <strong><?php echo $conn->query("SELECT COUNT(*) as c FROM veiculos")->fetch_assoc()['c'] ?? 0; ?></strong>
            </div>
          </div>
          <div class="dash-card-mini">
            <div class="icon-wrap" style="color: #4ade80;"><i data-lucide="activity"></i></div>
            <div class="dash-info">
              <span class="label">Fretes Hoje</span>
              <strong><?php echo $conn->query("SELECT COUNT(*) as c FROM fretes WHERE DATE(data_registro) = CURDATE()")->fetch_assoc()['c'] ?? 0; ?></strong>
            </div>
          </div>
          <div class="dash-card-mini">
            <div class="icon-wrap" style="color: #facc15;"><i data-lucide="star"></i></div>
            <div class="dash-info">
              <span class="label">Total Faturado</span>
              <?php $totalValorDash = $conn->query("SELECT SUM(valor_total) as s FROM fretes")->fetch_assoc()['s'] ?? 0; ?>
              <strong>R$ <?php echo number_format($totalValorDash, 0, ',', '.'); ?></strong>
            </div>
          </div>
        </div>
        
        <div class="dash-activity">
          <h4>Últimas Movimentações</h4>
          <ul class="activity-list">
            <?php
              $recentes = $conn->query("SELECT * FROM fretes ORDER BY id DESC LIMIT 3");
              if($recentes->num_rows > 0):
                while($r = $recentes->fetch_assoc()):
            ?>
            <li>
               <div class="act-icon"><i data-lucide="package"></i></div>
               <div class="act-text">
                 <strong><?php echo htmlspecialchars($r['material']); ?></strong>
                 <span><?php echo number_format($r['distancia'], 1, ',', '.'); ?> km — R$ <?php echo number_format($r['valor_total'], 2, ',', '.'); ?></span>
               </div>
               <div class="act-status"><span class="badge <?php echo $r['status'] == 'Entregue' ? 'badge-success' : 'badge-warning'; ?>" style="font-size:10px;padding:2px 8px;"><?php echo $r['status']; ?></span></div>
            </li>
            <?php 
                endwhile;
              else:
            ?>
            <li style="justify-content:center;color:rgba(255,255,255,0.5);font-size:13px;padding:12px;">Nenhuma movimentação recente.</li>
            <?php endif; ?>
          </ul>
        </div>
      </div>
    </div>

    <!-- FORM CARD -->
    <div class="card" style="animation-delay:.1s;">
      <div class="card-header">
        <div class="card-icon"><i data-lucide="calculator"></i></div>
        <div>
          <h2>Novo Cálculo</h2>
          <p>Preencha os dados da entrega</p>
        </div>
      </div>
      <div class="card-body">
        <form action="calcular.php" method="POST" id="freteForm">

          <div class="form-group">
            <label for="material">Material Predominante</label>
            <input type="text" id="material" name="material" placeholder="Ex: Milheiro de Tijolo" required>
          </div>

          <div class="form-row">
            <div>
              <label for="distancia">Distância (KM)</label>
              <input type="number" id="distancia" name="distancia" step="0.1" placeholder="Ida e volta" required>
            </div>
            <div>
              <label for="peso">Peso (KG)</label>
              <input type="number" id="peso" name="peso" step="1" placeholder="Opcional">
            </div>
          </div>

          <div class="form-group">
            <label for="veiculo_id">Veículo / Motorista</label>
            <select id="veiculo_id" name="veiculo_id" required>
              <option value="">Selecione um veículo...</option>
              <?php
                $veiculos = $conn->query("SELECT * FROM veiculos ORDER BY motorista");
                while ($v = $veiculos->fetch_assoc()):
              ?>
              <option value="<?php echo $v['id']; ?>" data-km="<?php echo $v['km_litro']; ?>">
                <?php echo htmlspecialchars($v['motorista'] . ' – ' . $v['marca'] . ' ' . $v['modelo'] . ' (' . $v['km_litro'] . ' km/l)'); ?>
              </option>
              <?php endwhile; ?>
            </select>
          </div>

          <div class="form-group">
            <label for="urgencia">Urgência</label>
            <select id="urgencia" name="urgencia" required>
              <option value="Normal">Normal (Padrão)</option>
              <option value="Alta">Alta (Imediata - Adicional R$ 30,00)</option>
            </select>
          </div>

          <button type="submit" class="btn btn-primary" id="submitBtn">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
            Calcular Valor Total
          </button>
        </form>
      </div>
    </div>

  </div>
</div>

<!-- MODAL CÁLCULO -->
<div class="modal-overlay" id="calcModal">
  <div class="modal-content">
    <div class="modal-header">
      <h3 style="display:flex;align-items:center;gap:8px;"><i data-lucide="calculator"></i> Resumo do Cálculo</h3>
      <button class="modal-close" type="button" onclick="closeModal()"><i data-lucide="x"></i></button>
    </div>
    <div class="modal-body" id="modalCalcBody">
      <!-- Injetado via JS -->
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancelar</button>
      <button type="button" class="btn btn-success" onclick="confirmForm()">
        <i data-lucide="check"></i> Confirmar e Salvar
      </button>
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

<script>
  // Dashboard script loaded
  // Form loading state
  document.getElementById('freteForm').addEventListener('submit', function(e) {
    if(!this.dataset.confirmed) {
      e.preventDefault();
      openModal();
      return;
    }
    const btn = document.getElementById('submitBtn');
    btn.innerHTML = '<i data-lucide="loader" class="spin"></i> Calculando...';
    lucide.createIcons();
    btn.disabled = true;
  });

  function openModal() {
    const distancia = parseFloat(document.getElementById('distancia').value) || 0;
    const peso = parseFloat(document.getElementById('peso').value) || 0;
    const select = document.getElementById('veiculo_id');
    const selectedValue = select.value;
    const option = Array.from(select.options).find(opt => opt.value === selectedValue);
    const km_litro = option ? (parseFloat(option.getAttribute('data-km')) || 4) : 4;
    const urgencia = document.getElementById('urgencia').value;

    const preco_diesel = 6.10;
    const custo_combustivel = (distancia / km_litro) * preco_diesel;
    const taxa_fixa = 50.00;
    const adicional_peso = (peso > 500) ? (peso - 500) * 0.10 : 0;
    const adicional_urgencia = (urgencia === 'Alta') ? 30.00 : 0;
    const lucro = (custo_combustivel + taxa_fixa + adicional_urgencia) * 0.40;
    const valor_total = custo_combustivel + taxa_fixa + adicional_peso + adicional_urgencia + lucro;

    const format = (v) => v.toLocaleString('pt-BR', {style: 'currency', currency: 'BRL'});

    let html = `
      <div class="calc-breakdown">
        <div class="calc-row"><span>Custo Combustível:</span> <strong>${format(custo_combustivel)}</strong></div>
        <div class="calc-row"><span>Taxa Fixa:</span> <strong>${format(taxa_fixa)}</strong></div>
        ${adicional_peso > 0 ? `<div class="calc-row"><span>Adicional por Peso:</span> <strong>${format(adicional_peso)}</strong></div>` : ''}
        ${adicional_urgencia > 0 ? `<div class="calc-row"><span style="color:var(--vermelho);"><i data-lucide="alert-triangle" style="width:14px;height:14px;"></i> Taxa de Urgência:</span> <strong style="color:var(--vermelho);">${format(adicional_urgencia)}</strong></div>` : ''}
        <div class="calc-row"><span>Margem de Lucro:</span> <strong>${format(lucro)}</strong></div>
        <div class="calc-total"><span>Total do Frete:</span> <strong style="color:var(--vermelho);font-size:20px;">${format(valor_total)}</strong></div>
      </div>
    `;
    document.getElementById('modalCalcBody').innerHTML = html;
    document.getElementById('calcModal').classList.add('show');
    lucide.createIcons();
  }

  function closeModal() {
    document.getElementById('calcModal').classList.remove('show');
  }

  function confirmForm() {
    const form = document.getElementById('freteForm');
    form.dataset.confirmed = 'true';
    form.submit();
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

  // Initialize Tom Select
  new TomSelect("#veiculo_id", {
    create: false,
    placeholder: "Selecione um veículo...",
    dropdownParent: "body",
    sortField: {
      field: "text",
      direction: "asc"
    }
  });
</script>
<style>
  @keyframes spin { to { transform: rotate(360deg); } }
  .spin { animation: spin 1s linear infinite; }
</style>
</body>
</html>