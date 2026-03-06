<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Tuition Dashboard</title>
  <style>
    :root{
      --bg:#0f172a;           /* slate-900 */
      --bg-soft:#111827;      /* gray-900 */
      --panel:#0b1220;        /* deep panel */
      --card:#0b1324;         /* deep card */
      --card-2:#0e1a31;       /* card alt */
      --border:#1f2a44;       /* slate-700 */
      --ink:#e5e7eb;          /* gray-200 */
      --muted:#9ca3af;        /* gray-400 */
      --brand:#3b82f6;        /* blue-500 */
      --brand-2:#60a5fa;      /* blue-400 */
      --ok:#22c55e;           /* green-500 */
      --warn:#f59e0b;         /* amber-500 */
      --danger:#ef4444;       /* red-500 */
      --overlay: rgba(0,0,0,0.6);
      --radius:12px;
      --shadow: 0 10px 30px rgba(0,0,0,.35);
    }
    *{ box-sizing: border-box }
    html, body{ margin:0; height:100%; }
    body{
      font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, 'Helvetica Neue', Arial;
      color: var(--ink);
      background: linear-gradient(120deg, var(--bg), var(--bg-soft));
    }
    a{ color:inherit; text-decoration:none }

    /* Top App Bar */
    .appbar{
      position: sticky; top:0; z-index: 20; backdrop-filter: blur(8px);
      background: rgba(12, 18, 34, .7); border-bottom:1px solid var(--border);
    }
    .appbar-inner{ max-width:1200px; margin:0 auto; padding:14px 18px; display:flex; gap:16px; align-items:center; justify-content:space-between }
    .brand{ display:flex; align-items:center; gap:10px }
    .logo{ width:34px; height:34px; border-radius:10px; background: radial-gradient(100% 100% at 70% 10%, var(--brand), var(--brand-2)); box-shadow: inset 0 0 18px rgba(255,255,255,.12) }
    .title{ font-weight:700; letter-spacing:.2px }
    .subtitle{ color:var(--muted); font-size:12px }

    .toolbar{ display:flex; gap:10px; align-items:center; flex-wrap:wrap }
    .field{ position:relative }
    .input{
      height:38px; background: var(--panel); color: var(--ink);
      border:1px solid var(--border); border-radius: 9px; padding:8px 12px;
      outline:none; transition: border .15s ease, box-shadow .15s ease; min-width: 260px;
    }
    .input:focus{ border-color: var(--brand); box-shadow: 0 0 0 3px rgba(59,130,246,.2) }

    .btn{ height:38px; display:inline-flex; align-items:center; gap:8px; padding:0 14px; border:1px solid var(--border); border-radius:9px; background: var(--panel); color: var(--ink); cursor:pointer; transition: transform .05s ease, border .15s ease, background .15s ease }
    .btn:hover{ border-color: var(--brand-2) }
    .btn:active{ transform: translateY(1px) }
    .btn.primary{ background: linear-gradient(180deg, var(--brand-2), var(--brand)); border-color: transparent; color:#0b1220; font-weight:700 }
    .btn.ghost{ background: transparent }

    /* Page */
    .page{ max-width:1200px; margin: 22px auto; padding: 0 18px }

    /* Cards */
    .cards{ display:grid; grid-template-columns: repeat(3, 1fr); gap:14px; margin-bottom:14px }
    .card{ background: linear-gradient(180deg, var(--card), var(--card-2)); border:1px solid var(--border); border-radius: var(--radius); box-shadow: var(--shadow) }
    .card-inner{ padding:14px }
    .kpi{ display:flex; align-items:center; justify-content:space-between }
    .kpi .label{ color: var(--muted); font-size:12px }
    .kpi .value{ font-size:20px; font-weight:800 }

    /* Table */
    .table-wrap{ background: linear-gradient(180deg, var(--card), var(--card-2)); border:1px solid var(--border); border-radius: var(--radius); box-shadow: var(--shadow); overflow:hidden }
    table{ width:100%; border-collapse:collapse; }
    thead th{ background: rgba(255,255,255,.03); color: var(--muted); font-weight:600; font-size:12px; text-transform:uppercase; letter-spacing:.6px }
    th, td{ padding:12px 14px; border-bottom:1px solid var(--border); text-align:left; font-size:14px }
    tbody tr:hover{ background: rgba(255,255,255,.03) }
    .period{ white-space:nowrap; font-variant-numeric: tabular-nums }
    .badge{ display:inline-block; padding:2px 8px; border-radius:999px; font-size:12px; border:1px solid var(--border) }
    .bal-ok{ color: var(--ok) }
    .bal-bad{ color: var(--danger) }
    .row-actions{ display:flex; gap:8px }

    /* Modals */
    .modal{ position:fixed; inset:0; display:none; align-items:center; justify-content:center; background: var(--overlay); padding:22px; z-index:60 }
    .modal.open{ display:flex }
    .modal-card{ width:100%; max-width:780px; background: linear-gradient(180deg, var(--card), var(--card-2)); border:1px solid var(--border); border-radius: 14px; box-shadow: var(--shadow); overflow:hidden }
    .modal-head{ display:flex; align-items:center; justify-content:space-between; padding:14px 16px; border-bottom:1px solid var(--border) }
    .modal-title{ font-weight:800 }
    .modal-body{ padding:16px }
    .modal-foot{ padding:14px 16px; border-top:1px solid var(--border); display:flex; justify-content:flex-end; gap:10px }
    .grid{ display:grid; gap:12px; grid-template-columns: repeat(2, minmax(0,1fr)) }
    .grid-1{ display:grid; gap:12px; grid-template-columns: minmax(0,1fr) }
    label{ font-size:12px; color: var(--muted) }
    select, input, textarea{ background: var(--panel); color: var(--ink); border:1px solid var(--border); border-radius:10px; padding:10px 12px; outline:none; transition: border .15s ease, box-shadow .15s ease }
    select:focus, input:focus, textarea:focus{ border-color: var(--brand); box-shadow: 0 0 0 3px rgba(59,130,246,.18) }
    textarea{ min-height:110px; resize:vertical }

    .tabs{ display:flex; gap:8px; margin-bottom:10px }
    .tab{ padding:6px 12px; border:1px solid var(--border); border-radius:999px; background: transparent; color: var(--ink); cursor:pointer }
    .tab.active{ background: linear-gradient(180deg, var(--brand-2), var(--brand)); color:#0b1220; border-color: transparent; font-weight:700 }

    /* Utilities */
    .muted{ color: var(--muted) }
    .spacer{ flex:1 }
  </style>
</head>
<body>
  <header class="appbar">
    <div class="appbar-inner">
      <div class="brand">
        <div class="logo" aria-hidden="true"></div>
        <div>
          <div class="title">ACLC drip</div>
          <div class="subtitle">2nd Sem AY 2025-2026</div>
        </div>
      </div>
      <div class="toolbar">
        <div class="field"><input id="search" class="input" type="text" placeholder="Search by SID or Name" /></div>
        <button id="searchBtn" class="btn">Search</button>
        <span class="muted" id="count"></span>
        <div class="spacer"></div>
        <button id="btnAdd" class="btn primary">Add Student</button>
        <button id="btnUpload" class="btn">Upload</button>
      </div>
    </div>
  </header>

  <main class="page">
    <!-- KPIs (optional placeholders for future totals) -->
    <div class="cards">
      <div class="card"><div class="card-inner kpi"><div class="label">Total Students</div><div id="kpiStudents" class="value">0</div></div></div>
      <div class="card"><div class="card-inner kpi"><div class="label">Outstanding Balance</div><div id="kpiBalance" class="value">—</div></div></div>
      <div class="card"><div class="card-inner kpi"><div class="label">Recent Payments</div><div id="kpiPayments" class="value">—</div></div></div>
    </div>

    <div class="table-wrap">
      <table id="grid">
        <thead>
          <tr>
            <th style="width:40px"></th>
            <th>SID</th>
            <th>Name</th>
            <th class="period">Prelim</th>
            <th class="period">Midterm</th>
            <th class="period">PF</th>
            <th class="period">Finals</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>
  </main>

  <!-- Add Student Modal -->
  <div id="modalAdd" class="modal" role="dialog" aria-modal="true" aria-labelledby="modalAddTitle">
    <div class="modal-card">
      <div class="modal-head">
        <div id="modalAddTitle" class="modal-title">Add Student</div>
        <button class="btn ghost" data-close="modalAdd">✕</button>
      </div>
      <div class="modal-body">
        <div class="grid">
          <div>
            <label>SID</label>
            <input id="as_sid" type="text" placeholder="e.g., s101" />
          </div>
          <div>
            <label>Name</label>
            <input id="as_name" type="text" placeholder="Student Name" />
          </div>
          <div class="grid-1">
            <div>
              <label>Email (optional)</label>
              <input id="as_email" type="email" placeholder="name@example.com" />
            </div>
          </div>
        </div>
      </div>
      <div class="modal-foot">
        <button class="btn" data-close="modalAdd">Cancel</button>
        <button id="as_save" class="btn primary">Add Student</button>
      </div>
    </div>
  </div>

  <!-- Upload Modal -->
  <div id="modalUpload" class="modal" role="dialog" aria-modal="true" aria-labelledby="modalUploadTitle">
    <div class="modal-card">
      <div class="modal-head">
        <div id="modalUploadTitle" class="modal-title">Upload Students</div>
        <button class="btn ghost" data-close="modalUpload">✕</button>
      </div>
      <div class="modal-body">
        <div class="grid-1">
          <div>
            <label>Excel or CSV</label>
            <input type="file" id="csv" name="file" accept=".xlsx,.xls,.csv,text/csv" />
          </div>
          <div class="muted">Template headers: sid, name, email (email optional)</div>
        </div>
      </div>
      <div class="modal-foot">
        <button class="btn" data-close="modalUpload">Cancel</button>
        <button id="uploadBtn" class="btn primary" type="button">Upload</button>
      </div>
    </div>
  </div>

  <!-- Actions / Edit Modal -->
  <div id="modalAct" class="modal" role="dialog" aria-modal="true" aria-labelledby="modalActTitle">
    <div class="modal-card">
      <div class="modal-head">
        <div id="modalActTitle" class="modal-title">Actions</div>
        <button class="btn ghost" data-close="modalAct">✕</button>
      </div>
      <div class="modal-body">
        <div class="grid">
          <div>
            <label>SID</label>
            <input id="f_sid" type="text" readonly />
          </div>
          <div>
            <label>Name</label>
            <input id="f_name" type="text" readonly />
          </div>
        </div>
        <div class="tabs" style="margin-top:12px">
          <button id="tabPay" class="tab active" type="button">Pay</button>
          <button id="tabRem" class="tab" type="button">Remind</button>
        </div>
        <div id="panelPay">
          <div class="grid">
            <div>
              <label>Period</label>
              <select id="f_period"></select>
            </div>
            <div>
              <label>Amount</label>
              <input id="f_amount" type="number" />
            </div>
            <div>
              <label>Custom Amount</label>
              <input id="f_custom" type="number" />
            </div>
            <div>
              <label>OR #</label>
              <input id="f_or" type="text" />
            </div>
          </div>
          <div class="muted" style="margin-top:8px">On Save, an email can be sent to the student (placeholder).</div>
        </div>
        <div id="panelRem" style="display:none">
          <div class="grid">
            <div>
              <label>Period</label>
              <select id="r_period"></select>
            </div>
          </div>
          <div style="margin-top:8px">
            <label>Message</label>
            <textarea id="r_message">Please settle your payment at the earliest convenience.</textarea>
          </div>
        </div>
      </div>
      <div class="modal-foot">
        <button class="btn" data-close="modalAct">Close</button>
        <button id="saveBtn" class="btn primary">Save</button>
      </div>
    </div>
  </div>

  <script>
    const SEMESTER = @json($semester);
    let PERIODS = [];
    let ROWS = [];
    let selected = null; // { id, sid, name }
    let mode = 'pay';

    // Helpers
    const qs = (s)=> document.querySelector(s);
    const qsa = (s)=> Array.from(document.querySelectorAll(s));
    const el = (t,a={},...k)=>{ const n=document.createElement(t); Object.entries(a).forEach(([k1,v])=>{ if(k1==='class') n.className=v; else if(k1==='html') n.innerHTML=v; else n.setAttribute(k1,v) }); k.forEach(c=>{ if(c==null) return; if(typeof c==='string') n.appendChild(document.createTextNode(c)); else n.appendChild(c) }); return n };
    const openModal = (id)=>{ const m=qs('#'+id); if(m){ m.classList.add('open'); setTimeout(()=>{ const f=m.querySelector('input,select,textarea,button'); f&&f.focus(); }, 10) } };
    const closeModal = (id)=>{ const m=qs('#'+id); if(m) m.classList.remove('open'); };
    qsa('[data-close]').forEach(b=> b.addEventListener('click', ()=> closeModal(b.getAttribute('data-close'))));

    // Data fetching
    async function fetchMasterlist(search=''){
      const url = new URL(location.origin + '/api/v1/masterlist');
      url.searchParams.set('semester', SEMESTER);
      if(search) url.searchParams.set('search', search);
      const res = await fetch(url);
      if(!res.ok){ console.error('load failed', await res.text()); return; }
      const data = await res.json();
      PERIODS = data.periods || [];
      ROWS = (data.rows || []).map(r=> ({ id: r.id ?? Number(String(r.sid||'').replace(/\D/g,'')), ...r }));
      renderTable();
      fillPeriodSelects();
      qs('#count').textContent = `${ROWS.length} students`;
      qs('#kpiStudents').textContent = ROWS.length;
    }

    const periodAmount = (name)=> (PERIODS.find(p=>p.name===name)||{}).amount || 0;

    function renderTable(){
      const tb = qs('#grid tbody');
      tb.innerHTML = '';
      ROWS.forEach(row => {
        const tr = el('tr');
        tr.addEventListener('click', (e)=>{ if(e.target.closest('button')) return; selectRow(row); openActions(); });
        tr.appendChild(el('td',{}, el('input',{type:'checkbox'})));
        tr.appendChild(el('td',{}, row.sid));
        tr.appendChild(el('td',{}, row.name));
        ['Prelim','Midterm','PF','Finals'].forEach(p => {
          const info = (row.periods||[]).find(x=>x.period===p) || { billed: periodAmount(p), paid:0, balance: periodAmount(p) };
          const cell = el('td',{class:'period'});
          const line = el('div',{}, `₱${info.paid||0} / ₱${info.billed||0}`);
          const bal = el('div',{class: (info.balance||0)>0?'bal-bad':'bal-ok'}, `Bal: ₱${info.balance||0}`);
          cell.appendChild(line); cell.appendChild(bal); tr.appendChild(cell);
        });
        const actions = el('td',{},
          el('div',{class:'row-actions'},
            (()=>{ const b=el('button',{class:'btn'},'Edit'); b.addEventListener('click',(e)=>{ e.stopPropagation(); selectRow(row); openActions(); }); return b;})(),
            (()=>{ const b=el('button',{class:'btn'},'Pay'); b.addEventListener('click',(e)=>{ e.stopPropagation(); selectRow(row); setMode('pay'); openActions(); }); return b;})(),
            (()=>{ const b=el('button',{class:'btn'},'Remind'); b.addEventListener('click',(e)=>{ e.stopPropagation(); selectRow(row); setMode('rem'); openActions(); }); return b;})(),
          )
        );
        tr.appendChild(actions);
        tb.appendChild(tr);
      });
    }

    function fillPeriodSelects(){
      const opts = ['Prelim','Midterm','PF','Finals'];
      const mount = (sel)=>{ sel.innerHTML=''; opts.forEach(n=> sel.appendChild(el('option',{value:n},n))); };
      mount(qs('#f_period')); mount(qs('#r_period'));
    }

    function selectRow(row){
      selected = row;
      qs('#f_sid').value = row.sid; qs('#f_name').value = row.name;
      const prelim = (row.periods||[]).find(x=>x.period==='Prelim');
      const next = prelim && prelim.balance>0 ? 'Prelim' : 'Midterm';
      qs('#f_period').value = next; qs('#f_amount').value = periodAmount(next) || '';
      qs('#r_period').value = next;
    }

    function setMode(m){
      mode = m;
      qs('#tabPay').classList.toggle('active', m==='pay');
      qs('#tabRem').classList.toggle('active', m==='rem');
      qs('#panelPay').style.display = (m==='pay')?'':'none';
      qs('#panelRem').style.display = (m==='rem')?'':'none';
    }

    function openActions(){ setMode('pay'); openModal('modalAct'); }

    // Actions
    async function save(){
      if(!selected){ alert('Select a student first'); return }
      const id = selected.id ?? Number(String(selected.sid||'').replace(/\D/g,''));
      if(mode==='pay'){
        const pName = qs('#f_period').value; const period = PERIODS.find(x=>x.name===pName);
        if(!period){ alert('Invalid period'); return }
        const payload = { billing_period_id: period.id, amount: Number(qs('#f_amount').value||0), custom_amount: Number(qs('#f_custom').value||0)||null, or_number: qs('#f_or').value||null };
        const res = await fetch(`/api/v1/students/${id}/payments`, { method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify(payload) });
        if(!res.ok){ alert('Payment failed: '+await res.text()); return }
      } else {
        const pName = qs('#r_period').value; const period = PERIODS.find(x=>x.name===pName);
        if(!period){ alert('Invalid period'); return }
        const payload = { billing_period_id: period.id, message: qs('#r_message').value || `Reminder for ${period.name} payment` };
        const res = await fetch(`/api/v1/students/${id}/reminders`, { method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify(payload) });
        if(!res.ok){ alert('Reminder failed: '+await res.text()); return }
      }
      closeModal('modalAct'); await fetchMasterlist(qs('#search').value.trim());
    }

    // Add student
    async function addStudent(){
      const sid = qs('#as_sid').value.trim(); const name = qs('#as_name').value.trim(); const email = qs('#as_email').value.trim();
      if(!sid || !name){ alert('SID and Name are required'); return }
      const res = await fetch('/api/v1/students', { method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify({ sid, name, email: email||null }) });
      if(!res.ok){ alert('Add failed: '+await res.text()); return }
      qs('#as_sid').value=''; qs('#as_name').value=''; qs('#as_email').value='';
      closeModal('modalAdd'); await fetchMasterlist(qs('#search').value.trim());
    }

    // Upload students
    async function uploadStudents(){
      const f = qs('#csv').files[0]; if(!f){ alert('Select a file'); return }
      const fd = new FormData(); fd.append('file', f);
      const res = await fetch('/api/v1/upload/students', { method:'POST', body: fd });
      if(!res.ok){ alert('Upload failed: '+await res.text()); return }
      closeModal('modalUpload'); await fetchMasterlist(qs('#search').value.trim());
    }

    // Bindings
    qs('#btnAdd').addEventListener('click', ()=> openModal('modalAdd'));
    qs('#btnUpload').addEventListener('click', ()=> openModal('modalUpload'));
    qs('#as_save').addEventListener('click', addStudent);
    qs('#uploadBtn').addEventListener('click', uploadStudents);
    qs('#saveBtn').addEventListener('click', save);
    qs('#tabPay').addEventListener('click', ()=> setMode('pay'));
    qs('#tabRem').addEventListener('click', ()=> setMode('rem'));
    qs('#searchBtn').addEventListener('click', ()=> fetchMasterlist(qs('#search').value.trim()));
    qs('#search').addEventListener('keydown', (e)=>{ if(e.key==='Enter'){ e.preventDefault(); fetchMasterlist(qs('#search').value.trim()) } });

    // Initial
    fetchMasterlist();
  </script>
</body>
</html>
