<?php
include_once(__DIR__ . '/auth_guard.php');
$activePage = 'transactions';
$pageTitle  = 'Transactions';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Transactions | Members Payment Admin</title>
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

/* SIDEBAR */
.sidebar{width:var(--sidebar-w);background:#1a237e;min-height:100vh;position:fixed;left:0;top:0;display:flex;flex-direction:column;z-index:200;transition:transform .3s;}
.nav-item:hover{background:rgba(255,255,255,.08);}
.nav-item:hover span, .nav-item:hover svg{color:#fff!important;}

/* MAIN WRAPPER */
.main{margin-left:var(--sidebar-w);display:flex;flex-direction:column;min-height:100vh;}

/* TOPBAR */
.topbar{background:var(--white);border-bottom:1px solid var(--border);padding:0 14px;height:44px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:100;box-shadow:var(--shadow);}

/* PAGE */
.page{padding:12px 14px;flex:1;}
.page-header{display:flex;align-items:center;gap:10px;margin-bottom:10px;}
.page-header-bar{width:4px;height:20px;background:var(--red);border-radius:2px;flex-shrink:0;}
.page-header h1{font-size:16px;font-weight:700;}

/* STATS */
.stats-row{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;margin-bottom:10px;}
.stat-card{background:var(--white);border-radius:var(--radius);padding:10px 10px 8px;box-shadow:var(--shadow);border-top:3px solid var(--blue-btn);display:flex;flex-direction:column;gap:2px;min-width:0;}
.stat-card.success{border-top-color:var(--success);}
.stat-card.failed{border-top-color:var(--fail);}
.stat-card.amount{border-top-color:#f57c00;}
.stat-label{font-size:10px;color:var(--text-sec);font-weight:600;text-transform:uppercase;letter-spacing:.4px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.stat-value{font-size:17px;font-weight:700;color:var(--text);word-break:break-all;line-height:1.2;}
.stat-sub{font-size:10px;color:var(--text-sec);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}

/* FILTER CARD */
.filter-card{background:var(--white);border-radius:var(--radius);padding:10px 12px;box-shadow:var(--shadow);margin-bottom:10px;}
.filter-row{display:flex;flex-wrap:wrap;gap:8px;align-items:flex-end;}
.filter-group{display:flex;flex-direction:column;gap:4px;min-width:0;}
.filter-label{font-size:10px;font-weight:600;color:var(--text-sec);text-transform:uppercase;letter-spacing:.4px;}
.date-pair{display:flex;align-items:center;border:1.5px solid var(--border);border-radius:var(--radius);overflow:hidden;}
.date-pair input[type="date"]{border:none;outline:none;padding:6px 6px;font-size:12px;font-family:'Inter',sans-serif;color:var(--text);background:transparent;width:120px;}
.date-pair .date-sep{padding:0 3px;color:var(--text-sec);font-size:11px;}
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

/* TABLE */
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
tbody tr.highlight{background:var(--blue-row);}
tbody td{padding:8px 11px;vertical-align:middle;}
.td-id{font-family:'Courier New',monospace;font-size:11px;color:var(--blue-light);font-weight:600;max-width:130px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.td-txn{font-family:'Courier New',monospace;font-size:11px;color:var(--text-sec);max-width:140px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.badge{display:inline-flex;align-items:center;padding:2px 7px;border-radius:20px;font-size:11px;font-weight:600;text-transform:capitalize;}
.badge-success{background:#e8f5e9;color:var(--success);}
.badge-failed{background:#ffebee;color:var(--fail);}
.badge-pending{background:#fff8e1;color:#e65100;}
.badge-usercancelled{background:#f3e5f5;color:#6a1b9a;}
.error-cell{max-width:170px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;color:var(--text-sec);font-size:11px;}
.error-cell.is-success{color:var(--success);font-weight:600;}

/* PAGINATION */
.pagination-wrap{padding:9px 14px;border-top:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;}
.pagination-info{font-size:11px;color:var(--text-sec);}
.pagination{display:flex;gap:3px;align-items:center;flex-wrap:wrap;}
.page-btn{min-width:26px;height:26px;border-radius:4px;border:1.5px solid var(--border);background:var(--white);font-size:12px;font-family:'Inter',sans-serif;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;color:var(--text);transition:all .15s;padding:0 4px;}
.page-btn:hover:not(:disabled){background:var(--bg);}
.page-btn.active{background:var(--blue-btn);color:#fff;border-color:var(--blue-btn);font-weight:600;}
.page-btn:disabled{opacity:.4;cursor:not-allowed;}

/* LOADING */
.loading-overlay{display:none;position:absolute;inset:0;background:rgba(255,255,255,.7);z-index:50;align-items:center;justify-content:center;border-radius:var(--radius);}
.loading-overlay.show{display:flex;}
.spinner{width:30px;height:30px;border:3px solid var(--border);border-top-color:var(--blue-btn);border-radius:50%;animation:spin .7s linear infinite;}
@keyframes spin{to{transform:rotate(360deg);}}

/* EMPTY STATE */
.empty-state{padding:40px 20px;text-align:center;}
.empty-state svg{color:#bdbdbd;margin-bottom:10px;}
.empty-state p{color:var(--text-sec);font-size:13px;}

/* TOAST */
.toast{position:fixed;bottom:18px;right:18px;background:#323232;color:#fff;padding:9px 14px;border-radius:var(--radius);font-size:12px;font-weight:500;z-index:9999;box-shadow:0 4px 14px rgba(0,0,0,.2);transform:translateY(70px);opacity:0;transition:all .3s;pointer-events:none;}
.toast.show{transform:translateY(0);opacity:1;}
.toast.success{background:var(--success);}
.toast.error{background:var(--fail);}

/* MODAL */
.modal-bg{display:none;position:fixed;inset:0;background:rgba(0,0,0,.4);z-index:500;align-items:center;justify-content:center;padding:14px;}
.modal-bg.show{display:flex;}
.modal{background:var(--white);border-radius:8px;width:100%;max-width:520px;box-shadow:0 8px 32px rgba(0,0,0,.18);overflow:hidden;animation:modalIn .2s ease;}
@keyframes modalIn{from{transform:scale(.95);opacity:0;}}
.modal-header{display:flex;align-items:center;justify-content:space-between;padding:12px 16px;border-bottom:1px solid var(--border);}
.modal-header h3{font-size:14px;font-weight:700;}
.modal-close{background:none;border:none;cursor:pointer;color:var(--text-sec);padding:3px;display:flex;align-items:center;}
.modal-body{padding:14px 16px;max-height:65vh;overflow-y:auto;}
.detail-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px;}
.detail-item label{display:block;font-size:10px;font-weight:600;text-transform:uppercase;letter-spacing:.5px;color:var(--text-sec);margin-bottom:2px;}
.detail-item p{font-size:13px;color:var(--text);word-break:break-all;}
.detail-item.full{grid-column:1/-1;}

/* ===================== RESPONSIVE ===================== */
@media(max-width:1100px){
  .stats-row{grid-template-columns:repeat(4,minmax(0,1fr));}
}
@media(max-width:768px){
  .sidebar{transform:translateX(-100%);}
  .sidebar.open{transform:translateX(0);}
  .main{margin-left:0!important;}
  .topbar{padding:0 10px;}
  .page{padding:8px 10px;}
  .page-header h1{font-size:14px;}
  .page-header{margin-bottom:8px;}
  .stats-row{grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:8px;margin-bottom:8px;}
  .stat-card{padding:8px 8px 7px;}
  .stat-value{font-size:15px;}
  .stat-label{font-size:9px;}
  .stat-sub{display:none;}
  .filter-row{flex-direction:column;}
  .filter-group{width:100%;}
  .date-pair{width:100%;}
  .date-pair input[type="date"]{flex:1;width:auto;min-width:0;}
  .input-field,.select-field{width:100%;}
  .filter-actions{width:100%;margin-left:0;}
  .detail-grid{grid-template-columns:1fr;}
  .detail-item.full{grid-column:1;}
  .pagination-wrap{flex-direction:column;align-items:flex-start;}
}
@media(max-width:400px){
  .stats-row{grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:6px;}
  .stat-card{padding:7px 6px;}
  .stat-value{font-size:13px;}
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
      <h1>Transactions</h1>
    </div>

    <!-- STATS -->
    <div class="stats-row">
      <div class="stat-card">
        <div class="stat-label">Total</div>
        <div class="stat-value" id="stat-total">—</div>
        <div class="stat-sub">In period</div>
      </div>
      <div class="stat-card success">
        <div class="stat-label">Successful</div>
        <div class="stat-value" id="stat-success">—</div>
        <div class="stat-sub">Completed</div>
      </div>
      <div class="stat-card failed">
        <div class="stat-label">Failed</div>
        <div class="stat-value" id="stat-failed">—</div>
        <div class="stat-sub">Failed</div>
      </div>
      <div class="stat-card amount">
        <div class="stat-label">Amount</div>
        <div class="stat-value" id="stat-amount">—</div>
        <div class="stat-sub">Success only</div>
      </div>
    </div>

    <!-- FILTER CARD -->
    <div class="filter-card">
      <div class="filter-row">
        <div class="filter-group">
          <span class="filter-label">Date Range</span>
          <div class="date-pair">
            <input type="date" id="dateFrom"/>
            <span class="date-sep">—</span>
            <input type="date" id="dateTo"/>
          </div>
        </div>
        <div class="filter-group">
          <span class="filter-label">Status</span>
          <select class="select-field" id="statusFilter" onchange="doSearch()">
            <option value="">All Status</option>
            <option value="success">Success</option>
            <option value="failed">Failed</option>
            <option value="pending">Pending</option>
            <option value="usercancelled">Cancelled</option>
          </select>
        </div>
        <div class="filter-group">
          <span class="filter-label">Easebuzz ID</span>
          <div class="search-input-wrap">
            <input type="text" class="input-field" id="searchEasebuzz" placeholder="E2605200ZONJJB"/>
            <button class="search-btn" onclick="doSearch()">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </button>
          </div>
        </div>
        <div class="filter-group">
          <span class="filter-label">Transaction ID</span>
          <div class="search-input-wrap">
            <input type="text" class="input-field" id="searchTxn" placeholder="2f46cf6faaeb94..."/>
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

    <!-- TABLE CARD -->
    <div class="table-card" style="position:relative;">
      <div class="loading-overlay" id="loadingOverlay"><div class="spinner"></div></div>
      <div class="table-card-header">
        <h2>Transaction List <span class="table-count" id="tableCount"></span></h2>
      </div>
      <div class="table-wrapper">
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>Easebuzz ID</th>
              <th>Transaction ID</th>
              <th>Name / Phone</th>
              <th>Amount</th>
              <th>Payment Category</th>
              <th>Type</th>
              <th>Status</th>
              <th>Error / Note</th>
              <th>Date</th>
            </tr>
          </thead>
          <tbody id="txnBody">
            <tr><td colspan="10"><div class="empty-state">
              <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
              <p>Loading transactions...</p>
            </div></td></tr>
          </tbody>
        </table>
      </div>
      <div class="pagination-wrap">
        <div class="pagination-info" id="paginationInfo"></div>
        <div class="pagination" id="pagination"></div>
      </div>
    </div>
  </div>
</div>

<!-- Detail Modal -->
<div class="modal-bg" id="detailModal">
  <div class="modal">
    <div class="modal-header">
      <h3>Transaction Detail</h3>
      <button class="modal-close" onclick="closeModal()">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>
    <div class="modal-body">
      <div class="detail-grid" id="detailGrid"></div>
    </div>
  </div>
</div>

<div class="toast" id="toast"></div>

<script>
let currentPage=1,currentData=[];
(function init(){
  const today=new Date(),from=new Date(today);
  from.setDate(from.getDate()-7);
  document.getElementById('dateFrom').value=fmtDate(from);
  document.getElementById('dateTo').value=fmtDate(today);
  loadData();
})();
function fmtDate(d){return d.toISOString().split('T')[0];}
function buildParams(){
  return{date_from:document.getElementById('dateFrom').value,date_to:document.getElementById('dateTo').value,
    easebuzz_id:document.getElementById('searchEasebuzz').value.trim(),
    txn_id:document.getElementById('searchTxn').value.trim(),
    status:document.getElementById('statusFilter').value,page:currentPage};
}
function loadData(page){
  if(page)currentPage=page;
  showLoading(true);
  fetch('api/get_transactions.php?'+new URLSearchParams(buildParams()))
    .then(r=>r.json()).then(json=>{
      showLoading(false);
      if(!json.success){showToast('Failed to fetch data','error');return;}
      currentData=json.data;
      renderTable(json.data,json.total,json.page,json.per_page);
      renderPagination(json.page,json.total_pages,json.total);
      renderStats(json.stats,json.total);
    }).catch(e=>{showLoading(false);showToast('Network error: '+e.message,'error');});
}
function doSearch(){currentPage=1;loadData();}
function resetFilters(){
  const today=new Date(),from=new Date(today);from.setDate(from.getDate()-7);
  document.getElementById('dateFrom').value=fmtDate(from);
  document.getElementById('dateTo').value=fmtDate(today);
  document.getElementById('searchEasebuzz').value='';
  document.getElementById('searchTxn').value='';
  document.getElementById('statusFilter').value='';
  currentPage=1;loadData();
}
function renderTable(rows,total,page,perPage){
  const tbody=document.getElementById('txnBody');
  document.getElementById('tableCount').textContent=total?`(${total} records)`:'';
  if(!rows||!rows.length){
    tbody.innerHTML=`<tr><td colspan="10"><div class="empty-state"><svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg><p>No transactions found.</p></div></td></tr>`;
    return;
  }
  const start=((page-1)*perPage)+1;
  tbody.innerHTML=rows.map((r,i)=>{
    const status=(r.status||'').toLowerCase(),isSucc=status==='success';
    const errTxt=isSucc?'SUCCESS':(r.error_msg||'Transaction timeout / no response');
    const rowCls=!isSucc&&i%2===0?'highlight':'';
    let badgeCls='badge-pending';
    if(status==='success')badgeCls='badge-success';
    else if(status==='failed')badgeCls='badge-failed';
    else if(status==='usercancelled')badgeCls='badge-usercancelled';
    const amount=r.amount?'₹'+parseFloat(r.amount).toLocaleString('en-IN'):'—';
    const dt=r.created_at?r.created_at.split(' ')[0]:'—';
    return`<tr class="${rowCls}" onclick="openModal(${i})" style="cursor:pointer;">
      <td style="color:var(--text-sec);font-size:11px;">${start+i}</td>
      <td><span class="td-id" title="${esc(r.easebuzz_txnid)}">${esc(r.easebuzz_txnid)||'—'}</span></td>
      <td><span class="td-txn" title="${esc(r.txnid)}">${esc(r.txnid)||'—'}</span></td>
      <td><div style="font-weight:500;font-size:12px;">${esc(r.name)||'—'}</div><div style="font-size:11px;color:var(--text-sec);">${esc(r.phone)||''}</div></td>
      <td style="font-weight:600;font-size:12px;">${amount}</td>
      <td style="font-size:11px;">${esc(r.productinfo)||'—'}</td>
      <td style="font-size:11px;">${esc(r.payment_mode)||'—'}</td>
      <td><span class="badge ${badgeCls}">${esc(status)||'unknown'}</span></td>
      <td><div class="error-cell ${isSucc?'is-success':''}" title="${esc(errTxt)}">${esc(errTxt)}</div></td>
      <td style="font-size:11px;color:var(--text-sec);white-space:nowrap;">${dt}</td>
    </tr>`;
  }).join('');
}
function renderStats(s,total){
  if(!s)return;
  document.getElementById('stat-total').textContent=Number(total||s.total_txn||0).toLocaleString();
  document.getElementById('stat-success').textContent=Number(s.success_count||0).toLocaleString();
  document.getElementById('stat-failed').textContent=Number(s.failed_count||0).toLocaleString();
  const amt=parseFloat(s.total_amount||0);
  document.getElementById('stat-amount').textContent='₹'+amt.toLocaleString('en-IN',{minimumFractionDigits:0,maximumFractionDigits:0});
}
function renderPagination(page,pages,total){
  const perPage=20,start=((page-1)*perPage)+1,end=Math.min(page*perPage,total);
  document.getElementById('paginationInfo').textContent=total?`Showing ${start}–${end} of ${total}`:'';
  const pg=document.getElementById('pagination');
  if(pages<=1){pg.innerHTML='';return;}
  let html=`<button class="page-btn" onclick="loadData(1)" ${page===1?'disabled':''}>«</button>`;
  html+=`<button class="page-btn" onclick="loadData(${page-1})" ${page===1?'disabled':''}>‹</button>`;
  pageRange(page,pages).forEach(p=>{
    if(p==='...')html+=`<span class="page-btn" style="cursor:default;border:none;">…</span>`;
    else html+=`<button class="page-btn ${p===page?'active':''}" onclick="loadData(${p})">${p}</button>`;
  });
  html+=`<button class="page-btn" onclick="loadData(${page+1})" ${page===pages?'disabled':''}>›</button>`;
  html+=`<button class="page-btn" onclick="loadData(${pages})" ${page===pages?'disabled':''}>»</button>`;
  pg.innerHTML=html;
}
function pageRange(cur,total){
  if(total<=7)return Array.from({length:total},(_,i)=>i+1);
  if(cur<=4)return[1,2,3,4,5,'...',total];
  if(cur>=total-3)return[1,'...',total-4,total-3,total-2,total-1,total];
  return[1,'...',cur-1,cur,cur+1,'...',total];
}
function exportCSV(){
  const p=buildParams();delete p.page;
  window.location.href='api/export_csv.php?'+new URLSearchParams(p);
  showToast('Downloading CSV...','success');
}
function openModal(idx){
  const r=currentData[idx];if(!r)return;
  const fields=[
    ['Easebuzz ID',r.easebuzz_txnid],['Transaction ID',r.txnid],
    ['Status',r.status],['Amount',r.amount?'₹'+parseFloat(r.amount).toLocaleString('en-IN'):'—'],
    ['Name',r.name],['Email',r.email],['Phone',r.phone],
    ['Payment Mode',r.payment_mode],['Bank Ref',r.bank_ref_num],['Date',r.created_at],
    ['Product Info',r.productinfo,true],['Error',r.error_msg,true],
  ];
  document.getElementById('detailGrid').innerHTML=fields.map(([label,val,full])=>
    `<div class="detail-item ${full?'full':''}"><label>${label}</label><p>${esc(val)||'—'}</p></div>`
  ).join('');
  document.getElementById('detailModal').classList.add('show');
}
function closeModal(){document.getElementById('detailModal').classList.remove('show');}
document.getElementById('detailModal').addEventListener('click',function(e){if(e.target===this)closeModal();});
function esc(s){if(!s)return'';return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');}
function showLoading(show){document.getElementById('loadingOverlay').classList.toggle('show',show);}
function showToast(msg,type){
  const t=document.getElementById('toast');
  t.textContent=msg;t.className='toast show '+(type||'');
  setTimeout(()=>{t.className='toast';},3000);
}
['searchEasebuzz','searchTxn'].forEach(id=>{
  document.getElementById(id).addEventListener('keydown',e=>{if(e.key==='Enter')doSearch();});
});
['dateFrom','dateTo'].forEach(id=>{
  document.getElementById(id).addEventListener('change',()=>doSearch());
});
</script>
</body>
</html>