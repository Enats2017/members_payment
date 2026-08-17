<?php
include_once(__DIR__ . '/auth_guard.php');
$activePage = 'invoices';
$pageTitle  = 'Pending Invoices';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Invoices | Members Payment Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    *,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
    :root{
      --red:#e53935;--blue:#1565c0;--blue-light:#1976d2;--blue-btn:#1e88e5;--blue-row:#e3f2fd;
      --bg:#f5f6fa;--white:#fff;--border:#e0e0e0;
      --text:#212121;--text-sec:#616161;--text-head:#424242;
      --success:#2e7d32;--fail:#c62828;
      --radius:6px;--shadow:0 1px 4px rgba(0,0,0,.10);
      --sidebar-w:210px;
    }
    html,body{height:100%;}
    body{font-family:'Inter',sans-serif;background:var(--bg);color:var(--text);min-height:100vh;}

/* ── SIDEBAR ── */
.sidebar{width:var(--sidebar-w);background:#1a237e;min-height:100vh;position:fixed;left:0;top:0;display:flex;flex-direction:column;z-index:200;transition:transform .3s;}
.nav-item:hover{background:rgba(255,255,255,.08);}
.nav-item:hover span, .nav-item:hover svg{color:#fff!important;}

/* ── MAIN ── */
.main{margin-left:var(--sidebar-w);display:flex;flex-direction:column;min-height:100vh;}

/* ── TOPBAR ── */
.topbar{background:var(--white);border-bottom:1px solid var(--border);padding:0 14px;height:44px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:100;box-shadow:var(--shadow);}

/* ── PAGE ── */
.page{padding:12px 14px;flex:1;}
.page-header{display:flex;align-items:center;gap:10px;margin-bottom:10px;}
.page-header-bar{width:4px;height:20px;background:var(--red);border-radius:2px;flex-shrink:0;}
.page-header h1{font-size:16px;font-weight:700;}

/* ── STATS ── */
.stats-row{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;margin-bottom:10px;}
.stat-card{background:var(--white);border-radius:var(--radius);padding:10px 10px 8px;box-shadow:var(--shadow);border-top:3px solid var(--blue-btn);display:flex;flex-direction:column;gap:2px;min-width:0;}
.stat-card.paid-total{border-top-color:#2e7d32;}
.stat-card.pending-total{border-top-color:#d32f2f;}
.stat-card.amount{border-top-color:#f57c00;}
.stat-label{font-size:10px;color:var(--text-sec);font-weight:600;text-transform:uppercase;letter-spacing:.4px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.stat-value{font-size:17px;font-weight:700;color:var(--text);word-break:break-all;line-height:1.2;}
.stat-sub{font-size:10px;color:var(--text-sec);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}

/* ── FILTER CARD ── */
.filter-card{background:var(--white);border-radius:var(--radius);padding:10px 12px;box-shadow:var(--shadow);margin-bottom:10px;}
.filter-row{display:flex;flex-wrap:wrap;gap:8px;align-items:flex-end;}
.filter-group{display:flex;flex-direction:column;gap:4px;min-width:0;}
.filter-label{font-size:10px;font-weight:600;color:var(--text-sec);text-transform:uppercase;letter-spacing:.4px;}
.input-field{border:1.5px solid var(--border);border-radius:var(--radius);padding:6px 8px;font-size:12px;font-family:'Inter',sans-serif;color:var(--text);outline:none;transition:border-color .2s;width:100%;}
.input-field:focus{border-color:var(--blue-btn);}
.select-field{border:1.5px solid var(--border);border-radius:var(--radius);padding:6px 26px 6px 8px;font-size:12px;font-family:'Inter',sans-serif;color:var(--text);outline:none;background:var(--white);appearance:none;cursor:pointer;width:100%;
  background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='11' height='11' viewBox='0 0 24 24' fill='none' stroke='%23616161' stroke-width='2'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
  background-repeat:no-repeat;background-position:right 7px center;}
  .select-field:focus{border-color:var(--blue-btn);}
  .search-input-wrap{position:relative;display:flex;align-items:center;}
  .search-input-wrap .input-field{padding-right:30px;}
  .search-btn{position:absolute;right:0;top:0;bottom:0;width:30px;background:var(--blue-btn);border:none;border-radius:0 var(--radius) var(--radius) 0;cursor:pointer;display:flex;align-items:center;justify-content:center;color:#fff;}
  .search-btn:hover{background:var(--blue);}
  .filter-actions{display:flex;gap:6px;align-items:flex-end;margin-left:auto;}
  .btn{display:inline-flex;align-items:center;gap:5px;padding:6px 11px;border-radius:var(--radius);font-size:12px;font-weight:600;font-family:'Inter',sans-serif;cursor:pointer;border:none;transition:all .2s;text-decoration:none;white-space:nowrap;}
  .btn svg{width:13px;height:13px;flex-shrink:0;}
  .btn-outline{background:var(--white);color:var(--text-sec);border:1.5px solid var(--border);}
  .btn-outline:hover{background:var(--bg);}
  .btn-icon{padding:6px;background:var(--white);color:var(--text-sec);border:1.5px solid var(--border);border-radius:var(--radius);cursor:pointer;display:inline-flex;align-items:center;justify-content:center;}
  .btn-icon:hover{background:var(--bg);}
  .btn-icon svg{width:14px;height:14px;}

/* ── TABLE ── */
.table-card{background:var(--white);border-radius:var(--radius);box-shadow:var(--shadow);overflow:hidden;}
.table-card-header{padding:9px 14px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;gap:8px;}
.table-card-header h2{font-size:13px;font-weight:600;}
.table-count{font-size:11px;color:var(--text-sec);}
.table-wrapper{overflow-x:auto;-webkit-overflow-scrolling:touch;}
table{width:100%;border-collapse:collapse;font-size:12px;}
thead tr{background:#f5f6fa;border-bottom:2px solid var(--border);}
thead th{padding:8px 11px;text-align:left;font-size:11px;font-weight:600;color:var(--text-head);white-space:nowrap;}
tbody tr{border-bottom:1px solid #f0f0f0;transition:background .15s;}
tbody tr:hover{background:#fafafa;}
tbody td{padding:8px 11px;vertical-align:middle;}
.td-inv{font-family:'Courier New',monospace;font-size:11px;color:var(--blue-light);font-weight:600;}
.td-mid{font-family:'Courier New',monospace;font-size:11px;color:var(--text-sec);font-weight:600;}
.fy-tag{background:#e3f2fd;border-radius:20px;padding:2px 8px;font-size:11px;font-weight:600;color:#1565c0;display:inline-block;white-space:nowrap;}
.badge{display:inline-flex;align-items:center;padding:2px 7px;border-radius:20px;font-size:11px;font-weight:600;}
.badge-pending{background:#fff8e1;color:#e65100;}
.badge-paid{background:#1FFF1F;color:#064e3b;}

/* ── PAGINATION ── */
.pagination-wrap{padding:9px 14px;border-top:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;}
.pagination-info{font-size:11px;color:var(--text-sec);}
.pagination{display:flex;gap:3px;align-items:center;flex-wrap:wrap;}
.page-btn{min-width:26px;height:26px;border-radius:4px;border:1.5px solid var(--border);background:var(--white);font-size:12px;font-family:'Inter',sans-serif;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;color:var(--text);transition:all .15s;padding:0 4px;}
.page-btn:hover:not(:disabled){background:var(--bg);}
.page-btn.active{background:var(--blue-btn);color:#fff;border-color:var(--blue-btn);font-weight:600;}
.page-btn:disabled{opacity:.4;cursor:not-allowed;}

/* ── LOADING ── */
.loading-overlay{display:none;position:absolute;inset:0;background:rgba(255,255,255,.7);z-index:50;align-items:center;justify-content:center;border-radius:var(--radius);}
.loading-overlay.show{display:flex;}
.spinner{width:30px;height:30px;border:3px solid var(--border);border-top-color:var(--blue-btn);border-radius:50%;animation:spin .7s linear infinite;}
@keyframes spin{to{transform:rotate(360deg);}}

/* ── EMPTY STATE ── */
.empty-state{padding:40px 20px;text-align:center;}
.empty-state svg{color:#bdbdbd;margin-bottom:10px;}
.empty-state p{color:var(--text-sec);font-size:13px;}

/* ── TOAST ── */
.toast{position:fixed;bottom:18px;right:18px;background:#323232;color:#fff;padding:9px 14px;border-radius:var(--radius);font-size:12px;font-weight:500;z-index:9999;box-shadow:0 4px 14px rgba(0,0,0,.2);transform:translateY(70px);opacity:0;transition:all .3s;pointer-events:none;}
.toast.show{transform:translateY(0);opacity:1;}
.toast.success{background:var(--success);}
.toast.error{background:var(--fail);}

/* ── RESPONSIVE ── */
@media(max-width:1100px){
  .stats-row{grid-template-columns:repeat(2,minmax(0,1fr));}
}
@media(max-width:768px){
  .sidebar{transform:translateX(-100%);}
  .sidebar.open{transform:translateX(0);}
  .main{margin-left:0!important;}
  .topbar{padding:0 10px;}
  .page{padding:8px 10px;}
  .page-header h1{font-size:14px;}
  .page-header{margin-bottom:8px;}
  .stats-row{grid-template-columns:repeat(1,minmax(0,1fr))!important;gap:8px;margin-bottom:8px;}
  .stat-card{padding:8px 8px 7px;}
  .stat-value{font-size:15px;}
  .stat-label{font-size:9px;}
  .stat-sub{display:none;}
  .filter-row{flex-direction:column;}
  .filter-group{width:100%;}
  .filter-actions{width:100%;margin-left:0;}
  .pagination-wrap{flex-direction:column;align-items:flex-start;}
}
@media(max-width:400px){
  .stats-row{grid-template-columns:repeat(1,minmax(0,1fr))!important;}
  .stat-card:last-child{grid-column:auto;}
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
        <h1>Invoices</h1>
      </div>

      <!-- STATS -->
      <div class="stats-row">
        <div class="stat-card">
          <div class="stat-label" id="stat-label-total">Total Pending</div>
          <div class="stat-value" id="stat-total">—</div>
          <div class="stat-sub" id="stat-sub-total">Invoices</div>
        </div>
        <div class="stat-card paid-total">
          <div class="stat-label">Paid Invoices</div>
          <div class="stat-value" id="stat-paid-total">—</div>
          <div class="stat-sub">Always visible</div>
        </div>
        <div class="stat-card pending-total">
          <div class="stat-label">Pending Invoices</div>
          <div class="stat-value" id="stat-pending-total">—</div>
          <div class="stat-sub">Always visible</div>
        </div>
        <div class="stat-card amount">
          <div class="stat-label" id="stat-label-amount">Total Pending Amt</div>
          <div class="stat-value" id="stat-amount">—</div>
          <div class="stat-sub" id="stat-sub-amount">Unpaid</div>
        </div>
      </div>

      <!-- FILTERS -->
      <div class="filter-card">
        <div class="filter-row">

          <div class="filter-group">
            <span class="filter-label">Financial Year</span>
            <select class="select-field" id="yearFilter" style="width:155px;" onchange="doSearch()">
              <option value="">All Years</option>
            </select>
          </div>
          <div class="filter-group">
            <span class="filter-label">Status</span>
            <select class="select-field" id="statusFilter" style="width:130px;" onchange="doSearch()">
              <option value="">All</option>
              <option value="pending" selected>Pending</option>
              <option value="completed">Paid</option>
            </select>
          </div>
          <div class="filter-group">
            <span class="filter-label">Member Name</span>
            <div class="search-input-wrap">
              <input type="text" class="input-field" id="searchName" placeholder="e.g. Sharma" style="width:180px;"/>
              <button class="search-btn" onclick="doSearch()">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
              </button>
            </div>
          </div>

          <div class="filter-group">
            <span class="filter-label">Member ID</span>
            <div class="search-input-wrap">
              <input type="text" class="input-field" id="searchMemberId" placeholder="e.g. 1042" style="width:160px;"/>
              <button class="search-btn" onclick="doSearch()">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
              </button>
            </div>
          </div>

          <div class="filter-actions">
            <button class="btn btn-outline" onclick="resetFilters()">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-3.7"/></svg>
              Reset
            </button>
            <button class="btn-icon" title="Export CSV" onclick="exportCSV()">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            </button>
            <button class="btn-icon" title="Refresh" onclick="loadData()">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-3.7"/></svg>
            </button>
          </div>

        </div>
      </div>

      <!-- TABLE -->
      <div class="table-card" style="position:relative;">
        <div class="loading-overlay" id="loadingOverlay"><div class="spinner"></div></div>
        <div class="table-card-header">
          <h2>Invoice List <span class="table-count" id="tableCount"></span></h2>
        </div>
        <div class="table-wrapper">
          <table>
            <thead>
              <tr>
                <th>#</th>
                <th>Invoice No</th>
                <th>Member ID</th>
                <th>Member Name</th>
                <th>Financial Year</th>
                <th>Amount</th>
                <th>Contact</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody id="invoiceBody">
              <tr><td colspan="8"><div class="empty-state">
                <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                <p>Loading invoices...</p>
              </div></td></tr>
            </tbody>
          </table>
        </div>
        <div class="pagination-wrap">
          <div class="pagination-info" id="paginationInfo"></div>
          <div class="pagination" id="pagination"></div>
        </div>
      </div>

    </div><!-- /page -->
  </div><!-- /main -->

  <div class="toast" id="toast"></div>

  <script>
    let currentPage = 1;

    loadData();

    function buildParams() {
      return {
        year:      document.getElementById('yearFilter').value,
        name:      document.getElementById('searchName').value.trim(),
        member_id: document.getElementById('searchMemberId').value.trim(),
        status:    document.getElementById('statusFilter').value,
        page:      currentPage,
      };
    }

    function loadData(page) {
      if (page) currentPage = page;
      showLoading(true);
      fetch('api/get_invoices.php?' + new URLSearchParams(buildParams()))
      .then(r => r.json())
      .then(json => {
        showLoading(false);
        if (!json.success) { showToast('Failed to load data', 'error'); return; }

        if (json.years && json.years.length) {
          const sel = document.getElementById('yearFilter');
          const saved = sel.value;
          while (sel.options.length > 1) sel.remove(1);
          json.years.forEach(y => {
            const label = y + '–' + (parseInt(y) + 1);
            sel.add(new Option(label, y));
          });
          sel.value = saved;
          if (sel.value !== saved) {
            sel.value = '';
            currentPage = 1;
          }
        }

        renderStats(json.stats, json.total);
        renderTable(json.data, json.total, json.page, json.per_page);
        renderPagination(json.page, json.total_pages, json.total);
      })
      .catch(e => { showLoading(false); showToast('Network error: ' + e.message, 'error'); });
    }

    function doSearch() { currentPage = 1; loadData(); }

    function resetFilters() {
      document.getElementById('yearFilter').value     = '';
      document.getElementById('searchName').value     = '';
      document.getElementById('searchMemberId').value = '';
      document.getElementById('statusFilter').value = 'pending';
      currentPage = 1;
      loadData();
    }

    function renderStats(s, total) {
      if (!s) return;
      const statusVal = document.getElementById('statusFilter').value;
      const isPaid    = statusVal === 'completed';
      const isAll     = statusVal === '';

      document.getElementById('stat-label-total').textContent   = isAll ? 'Total Invoices'      : isPaid ? 'Total Completed'    : 'Total Pending';
      document.getElementById('stat-sub-total').textContent     = 'Invoices';

      document.getElementById('stat-label-amount').textContent  = isAll ? 'Total Amount'        : isPaid ? 'Total Completed Amt': 'Total Pending Amt';
      document.getElementById('stat-sub-amount').textContent    = isAll ? 'All invoices'        : isPaid ? 'Paid'               : 'Unpaid';

      document.getElementById('stat-total').textContent   = Number(total || 0).toLocaleString();
      document.getElementById('stat-paid-total').textContent = Number(s.total_paid_invoices || 0).toLocaleString();
      document.getElementById('stat-pending-total').textContent = Number(s.total_pending_invoices || 0).toLocaleString();
      const amt = parseFloat(s.total_amount || 0);
      document.getElementById('stat-amount').textContent  = '₹' + amt.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    }

    function renderTable(rows, total, page, perPage) {
      const tbody = document.getElementById('invoiceBody');
      document.getElementById('tableCount').textContent = total ? '(' + total + ' records)' : '';
      if (!rows || !rows.length) {
        tbody.innerHTML = '<tr><td colspan="8"><div class="empty-state">' +
        '<svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>' +
        '<p>No pending invoices found.</p></div></td></tr>';
        return;
      }
      const start = ((page - 1) * perPage) + 1;
      tbody.innerHTML = rows.map((r, i) => {
        const year    = r.year;
        const yearFin = year + '–' + (parseInt(year) + 1);
        const amount  = r.Amount ? '₹' + parseFloat(r.Amount).toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2}) : '—';
        const name    = esc((r.member_name || '').trim()) || '—';
        const phone   = esc(r.Mobile || '') || '—';
        const email   = esc(r.Email  || '') || '';
        return '<tr>' +
        '<td style="color:var(--text-sec);font-size:11px;">' + (start + i) + '</td>' +
        '<td><span class="td-inv">#' + esc(r.Invoice_Id) + '</span></td>' +
        '<td><span class="td-mid">' + esc(r.Membership_number) + '</span></td>' +
        '<td style="font-weight:500;font-size:12px;">' + name + '</td>' +
        '<td><span class="fy-tag">' + yearFin + '</span></td>' +
        '<td style="font-weight:600;font-size:12px;">' + amount + '</td>' +
        '<td>' +
        '<div style="font-size:11px;font-weight:500;">' + phone + '</div>' +
        '<div style="font-size:10px;color:var(--text-sec);">' + email + '</div>' +
        '</td>' +
        '<td><span class="badge ' + (r.status == 1 ? "badge-paid" : "badge-pending") + '">' + (r.status == 1 ? "Completed" : "Pending") + '</span></td>' +
        '<td>' +
        '<a href="print_invoice.php?invId=' + esc(r.Invoice_Id) + '" target="_blank" ' +
        'style="display:inline-flex;align-items:center;gap:5px;padding:4px 10px;' +
        'border-radius:4px;background:#fff3e0;color:#e65100;font-size:11px;font-weight:600;' +
        'text-decoration:none;border:1.5px solid #ffcc80;transition:all .2s;" ' +
        'onmouseover="this.style.background=\'#ffe0b2\'" onmouseout="this.style.background=\'#fff3e0\'">' +
        '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">' +
        '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>' +
        '<polyline points="14 2 14 8 20 8"/></svg>' +
        'Invoice</a>' +
        '</td>' +
        '</tr>';
      }).join('');
    }

    function renderPagination(page, pages, total) {
      const perPage = 20;
      const start   = ((page - 1) * perPage) + 1;
      const end     = Math.min(page * perPage, total);
      document.getElementById('paginationInfo').textContent = total ? 'Showing ' + start + '–' + end + ' of ' + total : '';
      const pg = document.getElementById('pagination');
      if (pages <= 1) { pg.innerHTML = ''; return; }
      let html = '<button class="page-btn" onclick="loadData(1)" ' + (page===1?'disabled':'') + '>«</button>';
      html += '<button class="page-btn" onclick="loadData(' + (page-1) + ')" ' + (page===1?'disabled':'') + '>‹</button>';
      pageRange(page, pages).forEach(p => {
        if (p === '...') html += '<span class="page-btn" style="cursor:default;border:none;">…</span>';
        else html += '<button class="page-btn ' + (p===page?'active':'') + '" onclick="loadData(' + p + ')">' + p + '</button>';
      });
      html += '<button class="page-btn" onclick="loadData(' + (page+1) + ')" ' + (page===pages?'disabled':'') + '>›</button>';
      html += '<button class="page-btn" onclick="loadData(' + pages + ')" ' + (page===pages?'disabled':'') + '>»</button>';
      pg.innerHTML = html;
    }

    function pageRange(cur, total) {
      if (total <= 7) return Array.from({length: total}, (_, i) => i + 1);
      if (cur <= 4)         return [1,2,3,4,5,'...',total];
      if (cur >= total - 3) return [1,'...',total-4,total-3,total-2,total-1,total];
      return [1,'...',cur-1,cur,cur+1,'...',total];
    }

    function exportCSV() {
      const p = buildParams(); delete p.page;
      window.location.href = 'api/export_invoices_csv.php?' + new URLSearchParams(p);
      showToast('Downloading CSV...', 'success');
    }

    function esc(s) {
      if (!s) return '';
      return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }
    function showLoading(show) { document.getElementById('loadingOverlay').classList.toggle('show', show); }
    function showToast(msg, type) {
      const t = document.getElementById('toast');
      t.textContent = msg; t.className = 'toast show ' + (type || '');
      setTimeout(() => { t.className = 'toast'; }, 3000);
    }
    ['searchName','searchMemberId'].forEach(id => {
      document.getElementById(id).addEventListener('keydown', e => { if (e.key === 'Enter') doSearch(); });
    });
  </script>
</body>
</html>