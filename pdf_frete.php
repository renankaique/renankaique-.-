<?php
include 'auth.php';
include 'db_conecta.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { header('Location: listar.php'); exit; }

// Tenta JOIN com veiculos; cai para query simples se veiculo_id não existir
mysqli_report(MYSQLI_REPORT_OFF);
$stmt = $conn->prepare("SELECT f.*, v.motorista, v.marca, v.modelo, v.km_litro FROM fretes f LEFT JOIN veiculos v ON f.veiculo_id = v.id WHERE f.id = ?");
if ($stmt) {
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if (!isset($row['motorista'])) {
        $row['motorista'] = ''; $row['marca'] = ''; $row['modelo'] = ''; $row['km_litro'] = 4;
    }
} else {
    // Fallback: tabela fretes sem veiculo_id
    $stmt = $conn->prepare("SELECT * FROM fretes WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $row['motorista'] = ''; $row['marca'] = ''; $row['modelo'] = ''; $row['km_litro'] = 4;
}

if (!$row) { header('Location: listar.php'); exit; }

// Recalcular breakdown
$distancia      = (float)$row['distancia'];
$peso           = (float)($row['peso'] ?? 0);
$km_litro       = (float)($row['km_litro'] ?? 4);
$urgencia       = $row['urgencia'] ?? 'Normal';
$preco_diesel   = 6.10;
$custo_comb     = ($distancia / $km_litro) * $preco_diesel;
$taxa_fixa      = 50.00;
$adicional_peso = ($peso > 500) ? ($peso - 500) * 0.10 : 0;
$adicional_urgencia = ($urgencia === 'Alta') ? 30.00 : 0;
$lucro          = ($custo_comb + $taxa_fixa + $adicional_urgencia) * 0.40;
$valor_total    = (float)$row['valor_total'];

$data_fmt = isset($row['data_registro']) && $row['data_registro']
    ? date('d/m/Y H:i', strtotime($row['data_registro']))
    : date('d/m/Y');
$motorista_str = trim(($row['motorista'] ?? '') . ' ' . ($row['marca'] ?? '') . ' ' . ($row['modelo'] ?? ''));
if (empty(trim($motorista_str, ' '))) $motorista_str = '—';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Comprovante de Frete #<?php echo $id; ?> – Rezende</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  <!-- print-to-PDF: usa window.print() nativo -->
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'Inter', sans-serif;
      background: #F0F2F5;
      min-height: 100vh;
      display: flex; flex-direction: column;
      align-items: center;
      padding: 32px 16px 60px;
      -webkit-font-smoothing: antialiased;
    }

    /* ─── Toolbar ─── */
    .toolbar {
      width: 100%; max-width: 700px;
      display: flex; align-items: center; justify-content: space-between;
      margin-bottom: 24px; gap: 12px; flex-wrap: wrap;
    }
    .toolbar-left { display: flex; align-items: center; gap: 10px; }
    .back-link {
      display: inline-flex; align-items: center; gap: 6px;
      text-decoration: none; color: #6B7280;
      font-size: 13px; font-weight: 600;
      padding: 8px 14px; border-radius: 10px;
      background: #fff; border: 1px solid #E5E7EB;
      transition: all .2s;
    }
    .back-link:hover { background: #F3F4F6; color: #374151; }
    .btn-download {
      display: inline-flex; align-items: center; gap: 8px;
      padding: 10px 22px; border-radius: 10px;
      font-family: 'Inter', sans-serif;
      font-size: 14px; font-weight: 700;
      cursor: pointer; border: none;
      background: linear-gradient(135deg, #C0392B, #96281B);
      color: #fff;
      box-shadow: 0 4px 15px rgba(192,57,43,.35);
      transition: all .22s;
    }
    .btn-download:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(192,57,43,.5); }
    .btn-download svg { width: 17px; height: 17px; }

    /* ─── Document / A4 ─── */
    #pdf-doc {
      width: 700px;
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 20px 60px rgba(0,0,0,.12), 0 8px 20px rgba(0,0,0,.08);
      overflow: hidden;
      position: relative;
    }

    /* Header strip */
    .doc-header {
      background: linear-gradient(135deg, #C0392B 0%, #7B1A12 100%);
      padding: 36px 48px 32px;
      position: relative; overflow: hidden;
    }
    .doc-header::before {
      content: '';
      position: absolute; inset: 0;
      background: url("data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M50 50v-8h-4v8h-8v4h8v8h4v-8h8v-4h-8zM50 0v-8h-4v8h-8v4h8v8h4V4h8V0h-8z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    }
    .doc-header-inner {
      position: relative; z-index: 1;
      display: flex; align-items: flex-start; justify-content: space-between;
      gap: 20px;
    }
    .doc-logo { display: flex; align-items: center; gap: 14px; }
    .doc-logo-icon {
      width: 52px; height: 52px;
      background: rgba(255,255,255,.18);
      border-radius: 14px;
      display: flex; align-items: center; justify-content: center;
      backdrop-filter: blur(8px);
      border: 1px solid rgba(255,255,255,.25);
    }
    .doc-logo-icon svg { width: 28px; height: 28px; color: #fff; }
    .doc-logo-text { color: #fff; }
    .doc-logo-text strong { display: block; font-size: 22px; font-weight: 900; letter-spacing: -.5px; }
    .doc-logo-text span { font-size: 11px; font-weight: 500; opacity: .75; text-transform: uppercase; letter-spacing: 1.5px; }
    .doc-header-badge {
      text-align: right; color: #fff;
    }
    .doc-header-badge .badge-label {
      font-size: 11px; font-weight: 600; opacity: .7; text-transform: uppercase; letter-spacing: 1px;
    }
    .doc-header-badge .badge-num {
      font-size: 30px; font-weight: 900; line-height: 1;
      letter-spacing: -1px;
    }
    .doc-header-badge .badge-status {
      display: inline-block; margin-top: 6px;
      padding: 3px 12px; border-radius: 99px;
      font-size: 11px; font-weight: 700; letter-spacing: .4px;
      text-transform: uppercase;
    }
    .status-pendente { background: rgba(243,156,18,.25); color: #FFC947; border: 1px solid rgba(243,156,18,.4); }
    .status-entregue { background: rgba(22,163,74,.25); color: #4ADE80; border: 1px solid rgba(22,163,74,.4); }

    /* Divider wave */
    .doc-wave {
      width: 100%; display: block;
      margin-top: -2px;
    }

    /* Body */
    .doc-body { padding: 40px 48px; }

    /* Section title */
    .section-title {
      font-size: 10px; font-weight: 800; color: #C0392B;
      text-transform: uppercase; letter-spacing: 1.5px;
      margin-bottom: 16px;
      display: flex; align-items: center; gap: 8px;
    }
    .section-title::after {
      content: '';
      flex: 1; height: 1px;
      background: linear-gradient(to right, #C0392B33, transparent);
    }

    /* Info grid */
    .info-grid {
      display: grid;
      grid-template-columns: 1fr 1fr 1fr;
      gap: 16px;
      margin-bottom: 36px;
    }
    .info-cell {
      background: #F9FAFB;
      border: 1px solid #E5E7EB;
      border-radius: 12px;
      padding: 16px 18px;
    }
    .info-cell.full { grid-column: 1 / -1; }
    .info-cell.half { grid-column: span 1; }
    .info-label {
      font-size: 10px; font-weight: 700; color: #9CA3AF;
      text-transform: uppercase; letter-spacing: 1px;
      margin-bottom: 5px;
    }
    .info-value {
      font-size: 15px; font-weight: 700; color: #111827;
      line-height: 1.3;
    }
    .info-value.highlight {
      font-size: 22px; font-weight: 900; color: #C0392B;
    }
    .info-icon {
      width: 28px; height: 28px; border-radius: 8px;
      background: #FEE2E2;
      display: flex; align-items: center; justify-content: center;
      margin-bottom: 10px;
    }
    .info-icon svg { width: 15px; height: 15px; color: #C0392B; }

    /* Breakdown table */
    .breakdown {
      background: #F9FAFB;
      border: 1px solid #E5E7EB;
      border-radius: 16px;
      overflow: hidden;
      margin-bottom: 36px;
    }
    .breakdown-row {
      display: flex; align-items: center; justify-content: space-between;
      padding: 14px 22px;
      border-bottom: 1px solid #E5E7EB;
      font-size: 14px;
    }
    .breakdown-row:last-child { border-bottom: none; }
    .breakdown-row .label { color: #6B7280; font-weight: 500; display: flex; align-items: center; gap: 8px; }
    .breakdown-row .label .dot { width: 8px; height: 8px; border-radius: 50%; background: #D1D5DB; flex-shrink: 0; }
    .breakdown-row .value { font-weight: 700; color: #374151; }
    .breakdown-row.total {
      background: linear-gradient(135deg, #C0392B 0%, #8B1A14 100%);
      padding: 18px 22px;
    }
    .breakdown-row.total .label { color: rgba(255,255,255,.85); font-weight: 700; font-size: 15px; }
    .breakdown-row.total .label .dot { background: rgba(255,255,255,.5); }
    .breakdown-row.total .value { color: #fff; font-size: 22px; font-weight: 900; letter-spacing: -.5px; }

    /* Footer strip */
    .doc-footer {
      border-top: 1px solid #E5E7EB;
      padding: 22px 48px;
      display: flex; align-items: center; justify-content: space-between;
      background: #F9FAFB;
    }
    .doc-footer-left { font-size: 11px; color: #9CA3AF; }
    .doc-footer-left strong { display: block; font-size: 12px; color: #6B7280; font-weight: 700; margin-bottom: 2px; }
    .doc-footer-right {
      font-size: 10px; color: #9CA3AF; text-align: right;
    }
    .qr-placeholder {
      width: 48px; height: 48px; background: #E5E7EB; border-radius: 8px;
      display: flex; align-items: center; justify-content: center;
      font-size: 8px; color: #9CA3AF; text-align: center; font-weight: 600;
      border: 1px solid #D1D5DB;
    }

    /* Watermark */
    .watermark {
      position: absolute; bottom: 80px; right: 40px;
      font-size: 80px; font-weight: 900;
      color: rgba(192,57,43,.03);
      transform: rotate(-25deg);
      pointer-events: none; user-select: none;
      letter-spacing: -3px;
    }

    /* ─── PRINT / PDF ─── */
    @media print {
      @page {
        size: A4;
        margin: 0;
      }
      html, body {
        width: 210mm;
        min-height: 297mm;
        background: #fff !important;
        padding: 0 !important;
        margin: 0 !important;
        display: block !important;
        align-items: unset !important;
      }
      .toolbar, .print-tip { display: none !important; }
      #pdf-doc {
        box-shadow: none !important;
        border-radius: 0 !important;
        width: 210mm !important;
        min-height: 297mm !important;
        margin: 0 !important;
        page-break-after: avoid;
      }
      .doc-header { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
      .breakdown-row.total { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
      .breakdown { border: 1px solid #E5E7EB !important; }
    }
  </style>
</head>
<body>

<!-- Toolbar -->
<div class="toolbar">
  <div class="toolbar-left">
    <a href="listar.php" class="back-link">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" width="15" height="15"><path d="M15 18l-6-6 6-6"/></svg>
      Voltar para Lista
    </a>
  </div>
  <div style="display:flex;align-items:center;gap:10px;">
    <button class="btn-download" onclick="imprimirPDF()">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
        <path d="M12 15V3m0 12l-4-4m4 4l4-4M2 17l.621 2.485A2 2 0 004.561 21h14.878a2 2 0 001.94-1.515L22 17"/>
      </svg>
      Salvar como PDF
    </button>
  </div>
</div>
<!-- Dica impressão -->
<div class="print-tip" id="printTip" style="width:100%;max-width:700px;margin-bottom:16px;background:#EFF6FF;border:1px solid #BFDBFE;border-radius:10px;padding:10px 16px;font-size:12px;color:#1D4ED8;display:flex;align-items:center;gap:8px;">
  <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
  <span>Na janela de impressão: selecione <strong>"Salvar como PDF"</strong> no destino, ative <strong>"Gráficos de fundo"</strong> para preservar as cores e clique em <strong>Salvar</strong>.</span>
  <button onclick="document.getElementById('printTip').remove()" style="margin-left:auto;background:none;border:none;cursor:pointer;color:#93C5FD;font-size:16px;line-height:1;">×</button>
</div>

<!-- Document -->
<div id="pdf-doc">

  <!-- Watermark -->
  <div class="watermark">REZENDE</div>

  <!-- Header -->
  <div class="doc-header">
    <div class="doc-header-inner">
      <div class="doc-logo">
        <div class="doc-logo-icon">
          <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <path d="M1 3h15v13H1zM16 8h4l3 3v5h-7V8z"/>
            <circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/>
          </svg>
        </div>
        <div class="doc-logo-text">
          <strong>HOME CENTER REZENDE</strong>
          <span>Tudo para construção</span>
        </div>
      </div>
      <div class="doc-header-badge">
        <div class="badge-label">Comprovante de Frete</div>
        <div class="badge-num">#<?php echo str_pad($id, 4, '0', STR_PAD_LEFT); ?></div>
        <div>
          <span class="badge-status <?php echo $row['status'] === 'Entregue' ? 'status-entregue' : 'status-pendente'; ?>">
            <?php echo $row['status'] ?? 'Pendente'; ?>
          </span>
        </div>
      </div>
    </div>
  </div>

  <!-- Wave separator -->
  <svg class="doc-wave" viewBox="0 0 700 40" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
    <path d="M0,40 L0,20 Q175,0 350,20 Q525,40 700,20 L700,40 Z" fill="#7B1A12"/>
    <path d="M0,40 L0,30 Q175,10 350,28 Q525,46 700,28 L700,40 Z" fill="#fff"/>
  </svg>

  <!-- Body -->
  <div class="doc-body">

    <!-- Informações da Entrega -->
    <div class="section-title">
      <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M20 7H4a2 2 0 00-2 2v6a2 2 0 002 2h16a2 2 0 002-2V9a2 2 0 00-2-2z"/><path d="M16 21V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v16"/></svg>
      Informações da Entrega
    </div>
    <div class="info-grid">
      <div class="info-cell full">
        <div class="info-icon">
          <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M20 7H4a2 2 0 00-2 2v6a2 2 0 002 2h16a2 2 0 002-2V9a2 2 0 00-2-2z"/></svg>
        </div>
        <div class="info-label">Material / Carga</div>
        <div class="info-value" style="font-size:18px;"><?php echo htmlspecialchars($row['material']); ?></div>
      </div>
      <div class="info-cell">
        <div class="info-label">Distância</div>
        <div class="info-value"><?php echo number_format($distancia, 1, ',', '.'); ?> km</div>
      </div>
      <div class="info-cell">
        <div class="info-label">Peso da Carga</div>
        <div class="info-value"><?php echo $peso > 0 ? number_format($peso, 0, ',', '.') . ' kg' : '—'; ?></div>
      </div>
      <div class="info-cell">
        <div class="info-label">Data do Registro</div>
        <div class="info-value"><?php echo $data_fmt; ?></div>
      </div>
      <?php if ($urgencia === 'Alta'): ?>
      <div class="info-cell full" style="background:#FEF2F2;border-color:#FECACA;">
        <div class="info-label" style="color:#DC2626;"><svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" style="display:inline;vertical-align:middle;margin-right:4px;"><path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg> Nível de Urgência</div>
        <div class="info-value" style="color:#DC2626;font-size:18px;font-weight:900;">ALTA (Entrega Imediata)</div>
      </div>
      <?php endif; ?>
      <?php if ($motorista_str !== '—'): ?>
      <div class="info-cell" style="grid-column: span 3;">
        <div class="info-label">Motorista / Veículo</div>
        <div class="info-value"><?php echo htmlspecialchars($motorista_str); ?></div>
      </div>
      <?php endif; ?>
    </div>

    <!-- Composição do Valor -->
    <div class="section-title">
      <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
      Composição do Valor
    </div>
    <div class="breakdown">
      <div class="breakdown-row">
        <span class="label"><span class="dot" style="background:#3B82F6;"></span>Custo de Combustível (Diesel R$ 6,10/L)</span>
        <span class="value">R$ <?php echo number_format($custo_comb, 2, ',', '.'); ?></span>
      </div>
      <div class="breakdown-row">
        <span class="label"><span class="dot" style="background:#8B5CF6;"></span>Taxa Fixa de Serviço</span>
        <span class="value">R$ <?php echo number_format($taxa_fixa, 2, ',', '.'); ?></span>
      </div>
      <div class="breakdown-row">
        <span class="label"><span class="dot" style="background:#F59E0B;"></span>Adicional por Peso <?php echo $adicional_peso > 0 ? '(acima de 500kg)' : '(não aplicável)'; ?></span>
        <span class="value"><?php echo $adicional_peso > 0 ? 'R$ ' . number_format($adicional_peso, 2, ',', '.') : '—'; ?></span>
      </div>
      <?php if ($adicional_urgencia > 0): ?>
      <div class="breakdown-row" style="background:#FEF2F2;">
        <span class="label" style="color:#B91C1C;font-weight:700;"><span class="dot" style="background:#DC2626;"></span>Taxa de Urgência</span>
        <span class="value" style="color:#DC2626;">R$ <?php echo number_format($adicional_urgencia, 2, ',', '.'); ?></span>
      </div>
      <?php endif; ?>
      <div class="breakdown-row">
        <span class="label"><span class="dot" style="background:#10B981;"></span>Margem Operacional (40%)</span>
        <span class="value">R$ <?php echo number_format($lucro, 2, ',', '.'); ?></span>
      </div>
      <div class="breakdown-row total">
        <span class="label"><span class="dot"></span>VALOR TOTAL DO FRETE</span>
        <span class="value">R$ <?php echo number_format($valor_total, 2, ',', '.'); ?></span>
      </div>
    </div>

    <!-- Valor em destaque -->
    <div style="background: linear-gradient(135deg, #FEF2F2, #FFF5F5); border: 2px solid #FECACA; border-radius: 16px; padding: 24px 28px; display: flex; align-items: center; justify-content: space-between; margin-bottom: 0;">
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #C0392B; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">Valor Total a Cobrar</div>
        <div style="font-size: 36px; font-weight: 900; color: #C0392B; letter-spacing: -1px; line-height: 1;">
          R$ <?php echo number_format($valor_total, 2, ',', '.'); ?>
        </div>
        <div style="font-size: 12px; color: #9CA3AF; margin-top: 4px;">Frete #<?php echo str_pad($id, 4, '0', STR_PAD_LEFT); ?> · <?php echo $data_fmt; ?></div>
      </div>
      <div style="text-align: center;">
        <div style="width: 70px; height: 70px; border-radius: 50%; background: linear-gradient(135deg, #C0392B, #8B1A14); display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 24px rgba(192,57,43,.35);">
          <svg width="32" height="32" fill="none" viewBox="0 0 24 24" stroke="#fff" stroke-width="2">
            <path d="M1 3h15v13H1zM16 8h4l3 3v5h-7V8z"/>
            <circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/>
          </svg>
        </div>
      </div>
    </div>

  </div>

  <!-- Footer -->
  <div class="doc-footer">
    <div class="doc-footer-left">
      <strong>Home Center Rezende</strong>
      <span style="display:inline-block; margin-bottom: 2px;">Lojas: Planaltina • Sobradinho • Posse - GO</span><br>
      Sistema interno de frete · <?php echo date('Y'); ?> · Documento gerado em <?php echo date('d/m/Y H:i'); ?>
    </div>
    <div class="doc-footer-right">
      Este é um documento interno.<br>
      Sujeito a confirmação da empresa.
    </div>
  </div>

</div>

<script>
function imprimirPDF() {
  // Seta o título da aba para ser o nome sugerido do arquivo PDF
  const tituloOriginal = document.title;
  document.title = 'Frete_<?php echo str_pad($id, 4, "0", STR_PAD_LEFT); ?>_Rezende';
  window.print();
  // Restaura título após impressão
  setTimeout(() => { document.title = tituloOriginal; }, 1000);
}
</script>
</body>
</html>
