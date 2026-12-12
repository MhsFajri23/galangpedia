<style>
.gpc-btn,.gpc-box{--cream:#FFF6E5;--ink:#1A1530;--grape:#7C4DFF;--sun:#FFD84A;--bubble:#FF9FCB;--display:'Lexend Mega','Trebuchet MS',sans-serif}
.gpc-btn svg,.gpc-box svg{fill:none;stroke:currentColor;stroke-width:2.2;stroke-linecap:round;stroke-linejoin:round}

.gpc-btn{position:fixed;right:max(24px,env(safe-area-inset-right));bottom:max(24px,env(safe-area-inset-bottom));z-index:9999;width:62px;height:62px;display:grid;place-items:center;padding:0;
  background:var(--grape);color:#fff;border:3px solid var(--ink);border-radius:18px;box-shadow:5px 5px 0 var(--ink);cursor:pointer;transition:transform .12s,box-shadow .12s}
.gpc-btn svg{width:28px;height:28px}
.gpc-btn .x{display:none}
.gpc-btn[aria-expanded=true] .c{display:none}
.gpc-btn[aria-expanded=true] .x{display:block}
.gpc-btn:hover{transform:translate(-2px,-2px);box-shadow:7px 7px 0 var(--ink)}
.gpc-btn:active{transform:translate(3px,3px);box-shadow:2px 2px 0 var(--ink)}

.gpc-box{position:fixed;right:max(24px,env(safe-area-inset-right));bottom:calc(max(24px,env(safe-area-inset-bottom)) + 78px);z-index:9999;width:380px;max-width:calc(100vw - 32px);height:540px;max-height:calc(100dvh - 124px);
  display:none;flex-direction:column;overflow:hidden;background:#fff;color:var(--ink);border:3px solid var(--ink);border-radius:22px;box-shadow:7px 7px 0 var(--ink);
  font:15px/1.5 'Public Sans',system-ui,sans-serif}
.gpc-box.open{display:flex;animation:gpcpop .18s ease-out}
@keyframes gpcpop{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:none}}

.gpc-head{display:flex;align-items:center;gap:12px;padding:14px 16px;background:var(--sun);border-bottom:3px solid var(--ink)}
.gpc-ava{width:42px;height:42px;flex:none;display:grid;place-items:center;background:var(--grape);color:#fff;border:3px solid var(--ink);border-radius:12px}
.gpc-ava svg{width:22px;height:22px}
.gpc-head b{display:block;font-family:var(--display);font-weight:800;font-size:.95rem;line-height:1.2;letter-spacing:-.02em}
.gpc-head small{font-size:.82rem}
.gpc-close{margin-left:auto;width:36px;height:36px;flex:none;display:grid;place-items:center;padding:0;background:#fff;color:var(--ink);border:3px solid var(--ink);border-radius:10px;box-shadow:2px 2px 0 var(--ink);cursor:pointer}
.gpc-close svg{width:18px;height:18px}
.gpc-close:active{transform:translate(2px,2px);box-shadow:none}

.gpc-log{flex:1;overflow-y:auto;padding:16px;display:flex;flex-direction:column;gap:14px;
  background-color:var(--cream);background-image:radial-gradient(rgba(26,21,48,.13) 1.2px,transparent 1.4px);background-size:22px 22px}
.gpc-msg{max-width:84%;padding:10px 14px;border:3px solid var(--ink);border-radius:16px;box-shadow:3px 3px 0 var(--ink);white-space:pre-wrap;word-wrap:break-word}
.gpc-bot{align-self:flex-start;background:#fff;border-bottom-left-radius:4px}
.gpc-user{align-self:flex-end;background:var(--grape);color:#fff;border-bottom-right-radius:4px}
.gpc-err{background:var(--bubble)}
.gpc-typing{display:inline-flex;gap:5px;padding:15px 16px}
.gpc-typing i{width:8px;height:8px;border-radius:50%;background:var(--ink);animation:gpcdot 1s infinite}
.gpc-typing i:nth-child(2){animation-delay:.15s}
.gpc-typing i:nth-child(3){animation-delay:.3s}
@keyframes gpcdot{0%,60%,100%{transform:translateY(0)}30%{transform:translateY(-5px)}}

.gpc-form{display:flex;gap:10px;padding:12px;background:#fff;border-top:3px solid var(--ink)}
.gpc-form input{flex:1;min-width:0;height:46px;padding:0 14px;font:500 15px 'Public Sans',sans-serif;color:var(--ink);background:#fff;border:3px solid var(--ink);border-radius:12px}
.gpc-form input::placeholder{color:#8a85a3;font-weight:400}
.gpc-form input:focus{outline:none;background:#FFF6D6;box-shadow:4px 4px 0 var(--ink)}
.gpc-form button{display:flex;align-items:center;gap:6px;height:46px;padding:0 16px;font:700 15px 'Public Sans',sans-serif;color:#fff;background:var(--grape);
  border:3px solid var(--ink);border-radius:12px;box-shadow:3px 3px 0 var(--ink);cursor:pointer;transition:transform .12s,box-shadow .12s}
.gpc-form button svg{width:18px;height:18px}
.gpc-form button:hover:not(:disabled){transform:translate(-2px,-2px);box-shadow:5px 5px 0 var(--ink)}
.gpc-form button:active:not(:disabled){transform:translate(2px,2px);box-shadow:1px 1px 0 var(--ink)}
.gpc-form button:disabled{opacity:.55;cursor:not-allowed;box-shadow:none}
.gpc-btn:focus-visible,.gpc-close:focus-visible,.gpc-form button:focus-visible{outline:3px solid var(--ink);outline-offset:3px}

@media(max-width:520px){
  .gpc-btn{right:max(14px,env(safe-area-inset-right));bottom:max(14px,env(safe-area-inset-bottom));width:56px;height:56px}
  /* HP: kotak obrolan hampir selebar layar, tinggi mengikuti layar (ikut menyusut saat keyboard muncul) */
  .gpc-box{left:max(10px,env(safe-area-inset-left));right:max(10px,env(safe-area-inset-right));width:auto;max-width:none;
    bottom:calc(max(14px,env(safe-area-inset-bottom)) + 66px);height:calc(100dvh - 100px - env(safe-area-inset-top) - env(safe-area-inset-bottom));max-height:none;border-radius:18px}
}
@media(max-height:480px) and (orientation:landscape){
  .gpc-box{height:calc(100dvh - 90px);max-height:none}
}
@media(prefers-reduced-motion:reduce){ .gpc-box.open,.gpc-typing i{animation:none} .gpc-btn,.gpc-form button{transition:none} }
</style>

<button class="gpc-btn" id="gpcToggle" aria-label="Buka chatbot" aria-expanded="false">
  <svg class="c" viewBox="0 0 24 24"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/></svg>
  <svg class="x" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6 6 18"/></svg>
</button>

<div class="gpc-box" id="gpcBox" role="dialog" aria-label="Asisten MLBBpedia">
  <div class="gpc-head">
    <div class="gpc-ava"><svg viewBox="0 0 24 24"><rect x="4" y="8" width="16" height="12" rx="3"/><path d="M12 8V4M9 13v1M15 13v1"/><circle cx="12" cy="3.5" r="1"/></svg></div>
    <div><b>Asisten MLBBpedia</b><small>Tanya hero, skill, item, atau build</small></div>
    <button class="gpc-close" id="gpcClose" type="button" aria-label="Tutup chatbot"><svg viewBox="0 0 24 24"><path d="M6 6l12 12M18 6 6 18"/></svg></button>
  </div>

  <div class="gpc-log" id="gpcLog" aria-live="polite">
    <div class="gpc-msg gpc-bot">Halo! Tanya apa saja soal hero, skill, item, atau build MLBB.</div>
  </div>

  <form class="gpc-form" id="gpcForm">
    <input id="gpcInput" type="text" maxlength="1000" placeholder="Ketik pertanyaan…" autocomplete="off" aria-label="Pertanyaan">
    <button id="gpcSend" type="submit"><svg viewBox="0 0 24 24"><path d="M22 2 11 13M22 2l-7 20-4-9-9-4z"/></svg>Kirim</button>
  </form>
</div>

<script>
(function () {
  var toggle = document.getElementById('gpcToggle'), box = document.getElementById('gpcBox'), log = document.getElementById('gpcLog'),
      form = document.getElementById('gpcForm'), input = document.getElementById('gpcInput'),
      send = document.getElementById('gpcSend'), history = [];

  function add(role, text) {
    var d = document.createElement('div');
    d.className = 'gpc-msg gpc-' + role;
    d.textContent = text;                       // textContent = aman dari XSS
    log.appendChild(d); log.scrollTop = log.scrollHeight;
    return d;
  }
  function typing() {
    var d = document.createElement('div');
    d.className = 'gpc-msg gpc-bot gpc-typing'; d.setAttribute('aria-label', 'Sedang mengetik');
    d.innerHTML = '<i></i><i></i><i></i>';
    log.appendChild(d); log.scrollTop = log.scrollHeight;
    return d;
  }
  function setOpen(o) {
    box.classList.toggle('open', o); toggle.setAttribute('aria-expanded', o);
    toggle.setAttribute('aria-label', o ? 'Tutup chatbot' : 'Buka chatbot');
    if (o) input.focus();
  }
  toggle.onclick = function () { setOpen(!box.classList.contains('open')); };
  document.getElementById('gpcClose').onclick = function () { setOpen(false); toggle.focus(); };
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && box.classList.contains('open')) setOpen(false); });

  form.onsubmit = async function (e) {
    e.preventDefault();
    var text = input.value.trim(); if (!text) return;
    input.value = ''; add('user', text); history.push({ role: 'user', content: text });
    var wait = typing(); send.disabled = true;
    try {
      var res = await fetch('{{ route('chat.send') }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ messages: history })
      });
      var data = await res.json().catch(function () { return {}; });
      if (!res.ok) throw new Error(typeof data.detail === 'string' ? data.detail : (data.message || 'Gagal (' + res.status + ')'));
      wait.className = 'gpc-msg gpc-bot'; wait.textContent = data.reply; history.push({ role: 'assistant', content: data.reply });
    } catch (err) {
      wait.className = 'gpc-msg gpc-bot gpc-err'; wait.textContent = 'Maaf, ' + err.message; history.pop();   // buang pesan gagal supaya riwayat tetap valid
    }
    send.disabled = false; input.focus(); log.scrollTop = log.scrollHeight;
  };
})();
</script>