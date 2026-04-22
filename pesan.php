<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cipher — Enkripsi Pesan</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&family=DM+Mono:ital,wght@0,400;0,500;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
  --ink:   #1a1208;
  --paper: #f5f0e8;
  --cream: #ede8dc;
  --rule:  #d4cfc4;
  --red:   #c0392b;
  --stamp: #7a6a52;
  --faint: #b8b0a0;
  --sans:  'DM Sans', sans-serif;
  --serif: 'Playfair Display', serif;
  --mono:  'DM Mono', monospace;
}

html { background: var(--cream); }

body {
  background: var(--paper);
  color: var(--ink);
  font-family: var(--sans);
  min-height: 100vh;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='300' height='300'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.65' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='300' height='300' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");
}

.page {
  max-width: 700px;
  margin: 0 auto;
  padding: 3.5rem 2rem 5rem;
}

/* Header strip */
.header {
  border-top: 3px solid var(--ink);
  border-bottom: 1px solid var(--ink);
  padding: 1rem 0 .85rem;
  display: flex;
  justify-content: space-between;
  align-items: baseline;
  margin-bottom: 3rem;
}
.header-title {
  font-family: var(--serif);
  font-style: italic;
  font-size: 1rem;
}
.header-num {
  font-family: var(--mono);
  font-size: .68rem;
  color: var(--faint);
  letter-spacing: .12em;
}

/* Hero */
.hero { margin-bottom: 2.8rem; }
.hero h1 {
  font-family: var(--serif);
  font-weight: 700;
  font-size: clamp(2.8rem, 8vw, 4.8rem);
  line-height: .95;
  letter-spacing: -.02em;
  margin-bottom: .6rem;
}
.hero h1 em {
  font-style: italic;
  font-weight: 400;
  color: var(--red);
}
.hero-sub {
  font-family: var(--mono);
  font-size: .7rem;
  color: var(--stamp);
  letter-spacing: .18em;
  text-transform: uppercase;
  border-left: 2px solid var(--red);
  padding-left: .7rem;
}

/* Algo tabs */
.algo-tabs {
  display: flex;
  border-bottom: 1px solid var(--rule);
  margin-bottom: 2.2rem;
}
.tab {
  font-family: var(--sans);
  font-size: .82rem;
  font-weight: 500;
  padding: .55rem 1.1rem .55rem 0;
  margin-right: 1.6rem;
  margin-bottom: -1px;
  background: none;
  border: none;
  border-bottom: 2px solid transparent;
  cursor: pointer;
  color: var(--faint);
  transition: color .15s, border-color .15s;
  letter-spacing: .02em;
}
.tab:hover { color: var(--ink); }
.tab.active { color: var(--ink); border-bottom-color: var(--red); }

/* Labels */
.lbl {
  font-family: var(--mono);
  font-size: .64rem;
  letter-spacing: .2em;
  text-transform: uppercase;
  color: var(--stamp);
  margin-bottom: .45rem;
  display: flex;
  align-items: center;
  gap: .5rem;
}
.lbl::after { content: ''; flex: 1; height: 1px; background: var(--rule); }

/* Inputs */
textarea, input[type=number], input[type=text] {
  width: 100%;
  background: transparent;
  border: none;
  border-bottom: 1.5px solid var(--rule);
  color: var(--ink);
  font-family: var(--mono);
  font-size: .9rem;
  line-height: 1.75;
  padding: .5rem 0 .4rem;
  outline: none;
  transition: border-color .2s;
  border-radius: 0;
  -webkit-appearance: none;
}
textarea { resize: none; min-height: 108px; display: block; }
textarea:focus, input:focus { border-bottom-color: var(--ink); }
textarea::placeholder, input::placeholder { color: var(--faint); font-style: italic; }

.input-block { margin-bottom: 1.8rem; }

.key-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1.5rem;
  margin-bottom: 1.8rem;
  align-items: start;
}
@media(max-width:480px){ .key-row { grid-template-columns: 1fr; } }

/* Errors */
.err {
  font-family: var(--mono);
  font-size: .64rem;
  color: var(--red);
  margin-top: .3rem;
  font-style: italic;
  display: none;
}
.err.show { display: block; }

/* Buttons */
.btn-row { display: flex; gap: .8rem; flex-wrap: wrap; }
.btn {
  font-family: var(--sans);
  font-size: .8rem;
  font-weight: 500;
  letter-spacing: .06em;
  padding: .65rem 1.8rem;
  border-radius: 2px;
  cursor: pointer;
  transition: all .15s;
  border: 1.5px solid;
}
.btn-primary { background: var(--ink); color: var(--paper); border-color: var(--ink); }
.btn-primary:hover { background: #2d2010; }
.btn-ghost { background: transparent; color: var(--ink); border-color: var(--rule); }
.btn-ghost:hover { border-color: var(--ink); }
.btn:active { transform: translateY(1px); }

/* Rule */
hr.rule { border: none; border-top: 1px solid var(--rule); margin: 2.4rem 0; }

/* Result */
.result-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: .5rem;
}
.result-badge {
  font-family: var(--mono);
  font-size: .6rem;
  letter-spacing: .16em;
  text-transform: uppercase;
  padding: .18rem .6rem;
  border-radius: 2px;
  display: none;
}
.result-badge.enc { background: var(--ink); color: var(--paper); display: inline-block; }
.result-badge.dec { background: var(--red); color: #fff; display: inline-block; }

.copy-link {
  background: none; border: none;
  font-family: var(--mono); font-size: .64rem;
  letter-spacing: .1em;
  color: var(--faint);
  cursor: pointer;
  text-decoration: underline;
  text-underline-offset: 3px;
  padding: 0;
  transition: color .15s;
}
.copy-link:hover { color: var(--ink); }

.result-text {
  font-family: var(--mono);
  font-size: .92rem;
  line-height: 1.8;
  min-height: 56px;
  word-break: break-all;
  white-space: pre-wrap;
  padding: .6rem 0;
  border-bottom: 1.5px solid var(--rule);
}
.result-empty { font-style: italic; color: var(--faint); font-size: .82rem; }

/* Explainer */
.explainer {
  margin-top: 2.8rem;
  padding: 1.3rem 1.4rem;
  border: 1px solid var(--rule);
  border-left: 3px solid var(--ink);
  background: var(--cream);
}
.explainer h3 {
  font-family: var(--serif);
  font-size: .98rem;
  font-weight: 700;
  margin-bottom: .45rem;
}
.explainer p {
  font-size: .8rem;
  color: var(--stamp);
  line-height: 1.7;
  font-weight: 300;
}
.explainer code {
  font-family: var(--mono);
  font-size: .76rem;
  color: var(--ink);
  background: var(--paper);
  padding: .1rem .32rem;
  border-radius: 2px;
}

/* Footer */
.footer {
  margin-top: 4rem;
  padding-top: 1rem;
  border-top: 1px solid var(--rule);
  font-family: var(--mono);
  font-size: .62rem;
  color: var(--faint);
  letter-spacing: .1em;
  display: flex;
  justify-content: space-between;
}
</style>
</head>
<body>
<div class="page">

  <div class="header">
    <span class="header-title">Cipher — Enkripsi Pesan</span>
    <span class="header-num">v 1.0</span>
  </div>

  <div class="hero">
    <h1>Enkripsi<br><em>&amp; Dekripsi</em></h1>
    <p class="hero-sub">Caesar Cipher · Vigenère Cipher</p>
  </div>

  <div class="algo-tabs">
    <button class="tab active" data-algo="caesar" onclick="selectAlgo('caesar')">Caesar Cipher</button>
    <button class="tab" data-algo="vigenere" onclick="selectAlgo('vigenere')">Vigenère Cipher</button>
  </div>

  <div class="input-block">
    <div class="lbl">Pesan</div>
    <textarea id="message" rows="5" placeholder="Ketik pesan di sini..."></textarea>
    <div class="err" id="msg-err">Pesan tidak boleh kosong.</div>
  </div>

  <div class="key-row">
    <div id="caesar-group" class="input-block" style="margin-bottom:0">
      <div class="lbl">Kunci (1 – 25)</div>
      <input type="number" id="caesar-key" value="3" min="1" max="25">
      <div class="err" id="key-err">Masukkan angka 1 sampai 25.</div>
    </div>

    <div id="vigenere-group" class="input-block" style="margin-bottom:0;display:none">
      <div class="lbl">Kunci (huruf A–Z)</div>
      <input type="text" id="vigenere-key" value="KEY" maxlength="50" placeholder="misal: SECRET">
      <div class="err" id="vkey-err">Kunci hanya boleh huruf A–Z.</div>
    </div>

    <div id="spacer"></div>
  </div>

  <div class="btn-row">
    <button class="btn btn-primary" onclick="process('encrypt')">Enkripsi →</button>
    <button class="btn btn-ghost" onclick="process('decrypt')">← Dekripsi</button>
  </div>

  <hr class="rule">

  <div>
    <div class="result-header">
      <div class="lbl" style="margin:0;flex:1">Hasil</div>
      <span class="result-badge" id="result-badge"></span>
      <button class="copy-link" id="copy-btn" onclick="copyResult()" style="display:none;margin-left:1rem">salin</button>
    </div>
    <div class="result-text" id="output-text">
      <span class="result-empty">Hasil akan muncul di sini.</span>
    </div>
  </div>

  <div class="explainer" id="explainer">
    <h3>Caesar Cipher</h3>
    <p>
      Setiap huruf digeser <code>K</code> posisi dalam alfabet.
      Enkripsi: <code>E(x) = (x + K) mod 26</code>.
      Dekripsi: <code>D(x) = (x − K + 26) mod 26</code>.
      Spasi dan angka tidak diubah.
    </p>
  </div>

  <div class="footer">
    <span>cipher.app</span>
    <span>Caesar &amp; Vigenère</span>
  </div>

</div>

<script>
let algo = 'caesar';

function selectAlgo(a) {
  algo = a;
  document.querySelectorAll('.tab').forEach(t => t.classList.toggle('active', t.dataset.algo === a));
  document.getElementById('caesar-group').style.display  = a === 'caesar'   ? '' : 'none';
  document.getElementById('vigenere-group').style.display = a === 'vigenere' ? '' : 'none';
  document.getElementById('spacer').style.display        = a === 'caesar'   ? '' : 'none';

  document.getElementById('explainer').innerHTML = a === 'caesar'
    ? `<h3>Caesar Cipher</h3><p>Setiap huruf digeser <code>K</code> posisi dalam alfabet.
        Enkripsi: <code>E(x) = (x + K) mod 26</code>.
        Dekripsi: <code>D(x) = (x − K + 26) mod 26</code>.
        Spasi dan angka tidak diubah.</p>`
    : `<h3>Vigenère Cipher</h3><p>Setiap huruf digeser menggunakan kunci berulang (kata).
        Enkripsi: <code>E(x,k) = (x + k) mod 26</code>.
        Dekripsi: <code>D(x,k) = (x − k + 26) mod 26</code>.
        Kunci harus berupa huruf A–Z saja.</p>`;
  clearOutput();
}

function caesarCipher(text, key, enc) {
  const s = enc ? key : 26 - key;
  return [...text].map(c => {
    if (!/[A-Za-z]/.test(c)) return c;
    const b = c <= 'Z' ? 65 : 97;
    return String.fromCharCode((c.charCodeAt(0) - b + s) % 26 + b);
  }).join('');
}

function vigenereCipher(text, key, enc) {
  key = key.toUpperCase().replace(/[^A-Z]/g, '');
  if (!key) return null;
  let ki = 0;
  return [...text].map(c => {
    if (!/[A-Za-z]/.test(c)) return c;
    const b = c <= 'Z' ? 65 : 97;
    const k = key.charCodeAt(ki++ % key.length) - 65;
    const s = enc ? k : 26 - k;
    return String.fromCharCode((c.charCodeAt(0) - b + s) % 26 + b);
  }).join('');
}

function validate() {
  let ok = true;
  const msg = document.getElementById('message').value.trim();
  show('msg-err', !msg); if (!msg) ok = false;

  if (algo === 'caesar') {
    const k = parseInt(document.getElementById('caesar-key').value);
    const bad = isNaN(k) || k < 1 || k > 25;
    show('key-err', bad); if (bad) ok = false;
  } else {
    const vk = document.getElementById('vigenere-key').value.trim();
    const bad = !vk || !/^[A-Za-z]+$/.test(vk);
    show('vkey-err', bad); if (bad) ok = false;
  }
  return ok;
}
function show(id, v) { document.getElementById(id).classList.toggle('show', v); }

function process(mode) {
  if (!validate()) return;
  const text = document.getElementById('message').value;
  let result;

  if (algo === 'caesar') {
    result = caesarCipher(text, parseInt(document.getElementById('caesar-key').value), mode === 'encrypt');
  } else {
    result = vigenereCipher(text, document.getElementById('vigenere-key').value, mode === 'encrypt');
    if (!result) return;
  }

  const out   = document.getElementById('output-text');
  const badge = document.getElementById('result-badge');
  const btn   = document.getElementById('copy-btn');

  out.textContent = result;
  badge.className = 'result-badge ' + (mode === 'encrypt' ? 'enc' : 'dec');
  badge.textContent = mode === 'encrypt' ? 'ENCRYPTED' : 'DECRYPTED';
  btn.style.display = 'inline';
  btn.textContent = 'salin';
  btn._v = result;
}

function clearOutput() {
  document.getElementById('output-text').innerHTML = '<span class="result-empty">Hasil akan muncul di sini.</span>';
  document.getElementById('result-badge').className = 'result-badge';
  document.getElementById('copy-btn').style.display = 'none';
}

function copyResult() {
  const btn = document.getElementById('copy-btn');
  navigator.clipboard.writeText(btn._v || '').then(() => {
    btn.textContent = 'disalin ✓';
    setTimeout(() => { btn.textContent = 'salin'; }, 2000);
  });
}

document.addEventListener('DOMContentLoaded', () => {
  document.getElementById('vigenere-key').addEventListener('input', function() {
    const p = this.selectionStart;
    this.value = this.value.toUpperCase().replace(/[^A-Z]/g, '');
    this.setSelectionRange(p, p);
  });
});
</script>
</body>
</html>