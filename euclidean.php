<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FPB Calculator — Premium</title>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: #f0efea;
      padding: 2rem 1rem;
    }

    .shell {
      background: #e8e7e2;
      border-radius: 24px;
      padding: 2.5rem 2rem;
      width: 100%;
      max-width: 460px;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 2rem;
    }
    .brand-icon {
      width: 32px;
      height: 32px;
      border-radius: 8px;
      background: #111;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }
    .brand-icon svg {
      width: 16px;
      height: 16px;
      fill: #fff;
    }
    .brand-name {
      font-size: 13px;
      font-weight: 500;
      color: #111;
      letter-spacing: 0.04em;
    }
    .brand-ver {
      font-size: 11px;
      color: #999;
      margin-top: 1px;
    }

    .eyebrow {
      font-size: 11px;
      font-weight: 500;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: #999;
      margin-bottom: 6px;
    }
    .heading {
      font-size: 28px;
      font-weight: 500;
      color: #111;
      line-height: 1.25;
      margin-bottom: 2rem;
    }

    .inputs {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px;
      margin-bottom: 12px;
    }
    .ifield {
      background: #fff;
      border: 0.5px solid #ddd;
      border-radius: 12px;
      padding: 14px 16px;
      transition: border-color 0.15s;
    }
    .ifield:focus-within { border-color: #999; }
    .ifield span {
      display: block;
      font-size: 11px;
      font-weight: 500;
      letter-spacing: 0.06em;
      text-transform: uppercase;
      color: #aaa;
      margin-bottom: 6px;
    }
    .ifield input {
      width: 100%;
      border: none;
      outline: none;
      background: transparent;
      font-size: 28px;
      font-weight: 500;
      color: #111;
      font-family: inherit;
      -moz-appearance: textfield;
    }
    .ifield input::-webkit-outer-spin-button,
    .ifield input::-webkit-inner-spin-button { -webkit-appearance: none; }

    .sep {
      display: flex;
      align-items: center;
      margin: 4px 0 12px;
    }
    .sep-line { height: 0.5px; background: #ddd; flex: 1; }
    .sep-icon {
      width: 24px;
      height: 24px;
      border-radius: 50%;
      background: #fff;
      border: 0.5px solid #ddd;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 8px;
      font-size: 11px;
      color: #aaa;
      font-weight: 500;
    }

    .btn {
      width: 100%;
      padding: 15px;
      background: #111;
      color: #fff;
      border: none;
      border-radius: 12px;
      font-size: 14px;
      font-weight: 500;
      letter-spacing: 0.04em;
      cursor: pointer;
      transition: opacity 0.15s, transform 0.1s;
      margin-bottom: 1.5rem;
      font-family: inherit;
    }
    .btn:hover { opacity: 0.82; }
    .btn:active { transform: scale(0.99); }

    .result-area { display: none; }
    .result-area.on { display: block; }

    .divider {
      height: 0.5px;
      background: #ddd;
      margin: 0 0 1.25rem;
    }

    .metrics {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px;
      margin-bottom: 1rem;
    }
    .metric {
      background: #fff;
      border: 0.5px solid #ddd;
      border-radius: 12px;
      padding: 14px 16px;
    }
    .metric-label {
      font-size: 11px;
      font-weight: 500;
      letter-spacing: 0.06em;
      text-transform: uppercase;
      color: #aaa;
      margin-bottom: 6px;
    }
    .metric-val {
      font-size: 28px;
      font-weight: 500;
      color: #111;
      line-height: 1;
    }
    .metric-sub {
      font-size: 12px;
      color: #aaa;
      margin-top: 4px;
    }

    .status-card {
      background: #fff;
      border: 0.5px solid #ddd;
      border-radius: 12px;
      padding: 14px 16px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 1rem;
    }
    .status-left { display: flex; align-items: center; gap: 10px; }
    .status-pip { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
    .status-pip.ok { background: #1D9E75; }
    .status-pip.no { background: #E24B4A; }
    .status-title { font-size: 14px; font-weight: 500; color: #111; }
    .status-desc { font-size: 12px; color: #888; margin-top: 2px; }
    .status-tag {
      font-size: 11px;
      font-weight: 500;
      padding: 4px 10px;
      border-radius: 100px;
    }
    .status-tag.ok { background: #E1F5EE; color: #085041; }
    .status-tag.no { background: #FCEBEB; color: #791F1F; }

    .steps-head {
      font-size: 11px;
      font-weight: 500;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: #aaa;
      margin-bottom: 10px;
    }
    .steps-list { display: flex; flex-direction: column; gap: 6px; }
    .step {
      display: flex;
      align-items: center;
      gap: 10px;
      background: #fff;
      border: 0.5px solid #ddd;
      border-radius: 8px;
      padding: 10px 14px;
    }
    .step-n {
      width: 20px;
      height: 20px;
      border-radius: 50%;
      background: #f5f4f0;
      border: 0.5px solid #ddd;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 10px;
      font-weight: 500;
      color: #aaa;
      flex-shrink: 0;
    }
    .step-eq {
      font-size: 13px;
      color: #888;
      font-family: 'Courier New', monospace;
    }
    .step-eq b { color: #111; font-weight: 500; }
  </style>
</head>
<body>

<div class="shell">
  <div class="brand">
    <div class="brand-icon">
      <svg viewBox="0 0 16 16"><path d="M8 1L2 4v4c0 3.3 2.5 6.4 6 7 3.5-.6 6-3.7 6-7V4L8 1zm0 2.2l4 2V8c0 2.4-1.7 4.6-4 5.3C5.7 12.6 4 10.4 4 8V5.2l4-2z"/></svg>
    </div>
    <div>
      <div class="brand-name">FPB Calculator</div>
      <div class="brand-ver">Euclidean Algorithm v2</div>
    </div>
  </div>

  <div class="eyebrow">Faktor Persekutuan Terbesar</div>
  <div class="heading">Masukkan dua<br>bilangan bulat</div>

  <div class="inputs">
    <div class="ifield">
      <span>Nilai A</span>
      <input type="number" id="na">
    </div>
    <div class="ifield">
      <span>Nilai B</span>
      <input type="number" id="nb">
    </div>
  </div>

  <div class="sep">
    <div class="sep-line"></div>
    <div class="sep-icon">÷</div>
    <div class="sep-line"></div>
  </div>

  <button class="btn" onclick="calc()">Hitung sekarang</button>

  <div class="result-area" id="res">
    <div class="divider"></div>
    <div class="metrics">
      <div class="metric">
        <div class="metric-label">FPB</div>
        <div class="metric-val" id="rGcd">—</div>
        <div class="metric-sub">Hasil akhir</div>
      </div>
      <div class="metric">
        <div class="metric-label">Iterasi</div>
        <div class="metric-val" id="rIter">—</div>
        <div class="metric-sub">Langkah Euclidean</div>
      </div>
    </div>

    <div class="status-card">
      <div class="status-left">
        <div class="status-pip" id="sPip"></div>
        <div>
          <div class="status-title" id="sTitle"></div>
          <div class="status-desc" id="sDesc"></div>
        </div>
      </div>
      <div class="status-tag" id="sTag"></div>
    </div>

    <div class="steps-head">Trace algoritma</div>
    <div class="steps-list" id="sList"></div>
  </div>
</div>

<script>
  function calc() {
    var a = parseInt(document.getElementById('na').value);
    var b = parseInt(document.getElementById('nb').value);
    if (isNaN(a) || isNaN(b)) return;

    var oa = a, ob = b;
    var steps = [];
    var aa = Math.abs(a), bb = Math.abs(b);

    while (bb !== 0) {
      var r = aa % bb;
      steps.push([aa, bb, Math.floor(aa / bb), r]);
      aa = bb;
      bb = r;
    }

    var g = aa;

    document.getElementById('rGcd').textContent = g;
    document.getElementById('rIter').textContent = steps.length;

    var pip  = document.getElementById('sPip');
    var tit  = document.getElementById('sTitle');
    var desc = document.getElementById('sDesc');
    var tag  = document.getElementById('sTag');

    if (g === 1) {
      pip.className  = 'status-pip ok';
      tit.textContent  = 'Relatif prima';
      desc.textContent = oa + ' dan ' + ob + ' tidak memiliki faktor bersama';
      tag.className  = 'status-tag ok';
      tag.textContent  = 'Prima';
    } else {
      pip.className  = 'status-pip no';
      tit.textContent  = 'Tidak relatif prima';
      desc.textContent = 'Memiliki faktor bersama: ' + g;
      tag.className  = 'status-tag no';
      tag.textContent  = 'Bukan prima';
    }

    var sl = document.getElementById('sList');
    sl.innerHTML = '';
    steps.forEach(function(s, i) {
      var d = document.createElement('div');
      d.className = 'step';
      d.innerHTML =
        '<div class="step-n">' + (i + 1) + '</div>' +
        '<div class="step-eq">' + s[0] + ' = ' + s[1] + ' × <b>' + s[2] + '</b> + <b>' + s[3] + '</b></div>';
      sl.appendChild(d);
    });

    document.getElementById('res').className = 'result-area on';
  }

  document.addEventListener('keydown', function(e) {
    if (e.key === 'Enter') calc();
  });
</script>

</body>
</html>