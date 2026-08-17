<?php
include_once(__DIR__ . '/auth_guard.php');
$activePage = 'dashboard';
$pageTitle  = 'Dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Dashboard | Members Payment Admin</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
:root{
  --red:#e53935;--red-dark:#c62828;
  --blue:#1565c0;--blue-light:#1976d2;--blue-btn:#1e88e5;
  --bg:#f5f6fa;--white:#ffffff;--border:#e0e0e0;
  --text:#212121;--text-sec:#757575;--text-head:#424242;
  --success:#2e7d32;--fail:#c62828;
  --radius:6px;--shadow:0 1px 4px rgba(0,0,0,.10);
  --sidebar-w:210px;
}
body{font-family:'Inter',sans-serif;background:var(--bg);color:var(--text);min-height:100vh;display:flex;}

/* SIDEBAR */
.sidebar{width:var(--sidebar-w);background:#1a237e;min-height:100vh;position:fixed;left:0;top:0;display:flex;flex-direction:column;z-index:200;transition:transform .3s;}
.nav-item:hover{background:rgba(255,255,255,.08);}
.nav-item:hover span, .nav-item:hover svg{color:#fff!important;}

/* MAIN */
.main{margin-left:var(--sidebar-w);flex:1;display:flex;flex-direction:column;min-height:100vh;min-width:0;}

/* TOPBAR */
.topbar{background:var(--white);border-bottom:1px solid var(--border);padding:0 16px;height:48px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:100;box-shadow:var(--shadow);}

/* PAGE */
.page{padding:14px 16px 24px;flex:1;min-width:0;}
.page-header{display:flex;align-items:center;gap:10px;margin-bottom:12px;}
.page-header-bar{width:4px;height:22px;background:var(--red);border-radius:2px;flex-shrink:0;}
.page-header h1{font-size:17px;font-weight:700;}

/* DATE FILTER */
.date-filter-card{background:var(--white);border-radius:var(--radius);padding:10px 14px;box-shadow:var(--shadow);margin-bottom:12px;display:flex;align-items:center;flex-wrap:wrap;gap:10px;}
.date-filter-card label{font-size:11px;font-weight:600;color:var(--text-sec);text-transform:uppercase;letter-spacing:.4px;white-space:nowrap;}
.date-pair{display:flex;align-items:center;border:1.5px solid var(--border);border-radius:var(--radius);overflow:hidden;background:var(--white);}
.date-pair input[type="date"]{border:none;outline:none;padding:6px 8px;font-size:12px;font-family:'Inter',sans-serif;color:var(--text);background:transparent;width:130px;}
.date-pair .date-sep{padding:0 5px;color:var(--text-sec);font-size:11px;}
.btn-apply{background:var(--blue-btn);color:#fff;border:none;border-radius:var(--radius);padding:6px 14px;font-size:12px;font-weight:600;font-family:'Inter',sans-serif;cursor:pointer;transition:background .2s;}
.btn-apply:hover{background:var(--blue);}

/* STAT CARDS */
.stats-row{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:16px;}
.stat-card{background:var(--white);border-radius:var(--radius);padding:14px 12px 12px;box-shadow:var(--shadow);text-align:center;transition:box-shadow .2s;}
.stat-card:hover{box-shadow:0 4px 16px rgba(0,0,0,.12);}
.stat-val{font-size:18px;font-weight:700;color:var(--text);margin-bottom:4px;line-height:1.1;word-break:break-all;}
.stat-val.green{color:#1b5e20;}
.stat-lbl{font-size:11px;color:var(--text-sec);}
.stat-divider{width:36px;height:2px;background:var(--border);margin:8px auto 0;}

/* CHART CARD */
.chart-card{background:var(--white);border-radius:var(--radius);box-shadow:var(--shadow);overflow:hidden;}
.chart-header{padding:10px 16px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;}
.chart-header h2{font-size:14px;font-weight:600;color:var(--text);}
.chart-toggle{display:flex;gap:4px;}
.chart-toggle-btn{padding:4px 9px;border:1.5px solid var(--border);background:var(--white);border-radius:4px;cursor:pointer;font-size:11px;font-family:'Inter',sans-serif;color:var(--text-sec);transition:all .2s;}
.chart-toggle-btn.active{background:var(--blue-btn);border-color:var(--blue-btn);color:#fff;}
.chart-body{padding:4px 14px 16px;position:relative;min-height:220px;}

/* LOADING */
.loading-overlay{display:none;position:absolute;inset:0;background:rgba(255,255,255,.75);z-index:50;align-items:center;justify-content:center;border-radius:var(--radius);}
.loading-overlay.show{display:flex;}
.spinner{width:32px;height:32px;border:3px solid var(--border);border-top-color:var(--blue-btn);border-radius:50%;animation:spin .7s linear infinite;}
@keyframes spin{to{transform:rotate(360deg);}}

/* ── RESPONSIVE ── */
@media(max-width:1100px){
  .stats-row{grid-template-columns:repeat(2,1fr);}
}

@media(max-width:768px){
  .sidebar{transform:translateX(-100%);}
  .sidebar.open{transform:translateX(0);}
  .main{margin-left:0;width:100%;}
  .page{padding:10px 10px 24px;}
  .page-header{margin-bottom:10px;}
  .page-header h1{font-size:15px;}
  .date-filter-card{flex-direction:column;align-items:stretch;gap:8px;padding:10px 12px;}
  .date-pair{width:100%;justify-content:space-between;}
  .date-pair input[type="date"]{flex:1;width:auto;min-width:0;font-size:13px;padding:8px 6px;}
  .btn-apply{width:100%;padding:9px;font-size:13px;justify-content:center;}
  .stats-row{grid-template-columns:repeat(2,1fr);gap:8px;margin-bottom:12px;}
  .stat-card{padding:12px 10px 10px;}
  .stat-val{font-size:15px;}
  .stat-lbl{font-size:10px;}
  .chart-header{padding:10px 12px;}
  .chart-body{min-height:200px;padding:4px 8px 14px;}
}

@media(max-width:480px){
  .page{padding:8px 8px 20px;}
  .stats-row{gap:6px;}
  .stat-card{padding:10px 8px 9px;}
  .stat-val{font-size:14px;}
  .stat-lbl{font-size:9.5px;}
  .date-pair input[type="date"]{font-size:12px;padding:7px 4px;}
  .chart-body{min-height:180px;}
  .chart-header h2{font-size:13px;}
}
</style>
</head>
<body>

<?php include_once __DIR__ . '/sidebar.php'; ?>

<div class="main">
  <?php include_once __DIR__ . '/topbar.php'; ?>

  <div class="page">
    <div class="page-header">
      <div class="page-header-bar"></div>
      <h1>Dashboard</h1>
    </div>

    <!-- DATE FILTER -->
    <div class="date-filter-card">
      <label>Date Range:</label>
      <div class="date-pair">
        <input type="date" id="dateFrom"/>
        <span class="date-sep">—</span>
        <input type="date" id="dateTo"/>
      </div>
      <button class="btn-apply" onclick="loadDashboard()">Apply</button>
    </div>

    <!-- STATS -->
    <div class="stats-row">
      <div class="stat-card">
        <div class="stat-val" id="s-success">—</div>
        <div class="stat-divider"></div>
        <div class="stat-lbl">Success Transactions</div>
      </div>
      <div class="stat-card">
        <div class="stat-val" id="s-amount">—</div>
        <div class="stat-divider"></div>
        <div class="stat-lbl">Transaction Amount</div>
      </div>
      <div class="stat-card">
        <div class="stat-val" id="s-settlement">—</div>
        <div class="stat-divider"></div>
        <div class="stat-lbl">Settlement Amount</div>
      </div>
      <div class="stat-card">
        <div class="stat-val green" id="s-pct">—</div>
        <div class="stat-divider"></div>
        <div class="stat-lbl">Success %</div>
      </div>
    </div>

    <!-- CHART CARD -->
    <div class="chart-card" style="position:relative;">
      <div class="loading-overlay" id="chartLoading"><div class="spinner"></div></div>
      <div class="chart-header">
        <h2>Transactions</h2>
        <div class="chart-toggle">
          <button class="chart-toggle-btn active" id="btn-area" onclick="switchChart('area')">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
          </button>
          <button class="chart-toggle-btn" id="btn-bar" onclick="switchChart('bar')">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="12" width="4" height="9"/><rect x="10" y="7" width="4" height="14"/><rect x="17" y="3" width="4" height="18"/></svg>
          </button>
        </div>
      </div>
      <div class="chart-body">
        <canvas id="txnChart"></canvas>
      </div>
    </div>

  </div>
</div>

<script>
let chartInstance = null;
let chartType = 'area';
let lastChartData = null;

(function(){
  const today = new Date();
  const from  = new Date(today); from.setDate(from.getDate() - 5);
  document.getElementById('dateFrom').value = fmt(from);
  document.getElementById('dateTo').value   = fmt(today);
  loadDashboard();
})();

function fmt(d){ return d.toISOString().split('T')[0]; }

function loadDashboard(){
  const df = document.getElementById('dateFrom').value;
  const dt = document.getElementById('dateTo').value;
  document.getElementById('chartLoading').classList.add('show');

  fetch('api/get_dashboard.php?date_from='+df+'&date_to='+dt)
    .then(r => r.json())
    .then(d => {
      document.getElementById('chartLoading').classList.remove('show');
      if (!d.success) return;
      document.getElementById('s-success').textContent    = d.success_count;
      document.getElementById('s-amount').textContent     = '₹' + fmtAmt(d.total_amount);
      document.getElementById('s-settlement').textContent = '₹' + fmtAmt(d.settlement);
      document.getElementById('s-pct').textContent        = d.success_pct + '%';
      lastChartData = d.chart;
      renderChart(d.chart, chartType);
    })
    .catch(e => {
      document.getElementById('chartLoading').classList.remove('show');
      console.error(e);
    });
}

function fmtAmt(v){
  return parseFloat(v||0).toLocaleString('en-IN',{minimumFractionDigits:2,maximumFractionDigits:2});
}

function switchChart(type){
  chartType = type;
  document.getElementById('btn-area').classList.toggle('active', type==='area');
  document.getElementById('btn-bar').classList.toggle('active',  type==='bar');
  if (lastChartData) renderChart(lastChartData, type);
}

function renderChart(data, type){
  const labels  = data.map(d => d.date);
  const success = data.map(d => d.success);
  const failed  = data.map(d => d.failed);

  if (chartInstance) { chartInstance.destroy(); chartInstance = null; }

  const ctx = document.getElementById('txnChart').getContext('2d');
  const gradSuccess = ctx.createLinearGradient(0, 0, 0, 280);
  gradSuccess.addColorStop(0, 'rgba(100,120,220,0.45)');
  gradSuccess.addColorStop(1, 'rgba(100,120,220,0.05)');
  const gradFailed = ctx.createLinearGradient(0, 0, 0, 280);
  gradFailed.addColorStop(0, 'rgba(229,83,83,0.45)');
  gradFailed.addColorStop(1, 'rgba(229,83,83,0.05)');

  const isArea = type === 'area';

  chartInstance = new Chart(ctx, {
    type: isArea ? 'line' : 'bar',
    data: {
      labels,
      datasets: [
        {
          label: 'Success',
          data: success,
          borderColor: '#6478dc',
          backgroundColor: isArea ? gradSuccess : 'rgba(100,120,220,0.7)',
          fill: isArea, tension: isArea ? 0.45 : 0,
          borderWidth: isArea ? 2 : 0,
          pointBackgroundColor: '#6478dc',
          pointRadius: isArea ? 3 : 0, pointHoverRadius: 5,
        },
        {
          label: 'Failure',
          data: failed,
          borderColor: '#e55353',
          backgroundColor: isArea ? gradFailed : 'rgba(229,83,83,0.7)',
          fill: isArea, tension: isArea ? 0.45 : 0,
          borderWidth: isArea ? 2 : 0,
          pointBackgroundColor: '#e55353',
          pointRadius: isArea ? 3 : 0, pointHoverRadius: 5,
        }
      ]
    },
    options: {
      responsive: true, maintainAspectRatio: true,
      interaction: { mode: 'index', intersect: false },
      plugins: {
        legend: {
          display: true, position: 'bottom',
          labels: {
            usePointStyle: true, pointStyle: 'line', boxWidth: 18,
            font: { family: 'Inter', size: 11 }, color: '#616161',
            generateLabels: function(chart) {
              return chart.data.datasets.map((ds, i) => ({
                text: i===0 ? '— Success' : '— Failure',
                fillStyle: ds.borderColor, strokeStyle: ds.borderColor,
                lineWidth: 2, hidden: false, datasetIndex: i,
              }));
            }
          }
        },
        tooltip: {
          backgroundColor: '#fff', titleColor: '#212121', bodyColor: '#424242',
          borderColor: '#e0e0e0', borderWidth: 1, padding: 10,
          titleFont: { family: 'Inter', weight: '600', size: 12 },
          bodyFont: { family: 'Inter', size: 11 },
          callbacks: {
            title: items => items[0].label,
            label: item => ' ' + item.dataset.label + ' : ' + item.raw,
          },
        }
      },
      scales: {
        x: {
          grid: { display: false },
          ticks: { font: { family: 'Inter', size: 10 }, color: '#9e9e9e', maxRotation: 45 },
          border: { display: false }
        },
        y: {
          grid: { color: 'rgba(0,0,0,.05)' },
          ticks: { font: { family: 'Inter', size: 10 }, color: '#9e9e9e' },
          border: { display: false }, beginAtZero: true,
        }
      }
    }
  });
}
</script>
</body>
</html>