<style>
  .gpc-btn{position:fixed;right:20px;bottom:20px;z-index:9999;width:56px;height:56px;border:0;border-radius:50%;
    background:#2563eb;color:#fff;font-size:24px;cursor:pointer;box-shadow:0 4px 14px rgba(0,0,0,.3)}
  .gpc-box{position:fixed;right:20px;bottom:88px;z-index:9999;width:340px;max-width:calc(100vw - 40px);height:460px;
    max-height:calc(100vh - 110px);display:none;flex-direction:column;background:#fff;color:#111;border-radius:14px;
    box-shadow:0 8px 30px rgba(0,0,0,.3);overflow:hidden;font:14px/1.45 system-ui,sans-serif}
  .gpc-box.open{display:flex}
  .gpc-head{background:#2563eb;color:#fff;padding:12px 14px;font-weight:600}
  .gpc-log{flex:1;overflow-y:auto;padding:12px;display:flex;flex-direction:column;gap:8px;background:#f4f6fa}
  .gpc-msg{max-width:85%;padding:8px 11px;border-radius:12px;white-space:pre-wrap;word-wrap:break-word}
  .gpc-user{align-self:flex-end;background:#2563eb;color:#fff}
  .gpc-bot{align-self:flex-start;background:#fff;border:1px solid #dde2ea}
  .gpc-form{display:flex;gap:6px;padding:10px;border-top:1px solid #dde2ea;background:#fff}
  .gpc-form input{flex:1;padding:8px 10px;border:1px solid #c9d0db;border-radius:8px;font:inherit}
  .gpc-form button{padding:8px 14px;border:0;border-radius:8px;background:#2563eb;color:#fff;cursor:pointer}
  .gpc-form button:disabled{opacity:.5}
</style>

<button class="gpc-btn" id="gpcToggle" aria-label="Buka chatbot">💬</button>
<div class="gpc-box" id="gpcBox">
  <div class="gpc-head">Asisten Galangpedia</div>
  <div class="gpc-log" id="gpcLog">
    <div class="gpc-msg gpc-bot">Halo! Tanya apa saja soal hero, skill, item, atau build MLBB 👋</div>
  </div>
  <form class="gpc-form" id="gpcForm">
    <input id="gpcInput" type="text" maxlength="1000" placeholder="Ketik pertanyaan…" autocomplete="off">
    <button id="gpcSend">Kirim</button>
  </form>
</div>

<script>
(function () {
  var box = document.getElementById('gpcBox'), log = document.getElementById('gpcLog'),
      form = document.getElementById('gpcForm'), input = document.getElementById('gpcInput'),
      send = document.getElementById('gpcSend'), history = [];

  function add(role, text) {
    var d = document.createElement('div');
    d.className = 'gpc-msg gpc-' + role;
    d.textContent = text;                       // textContent = aman dari XSS
    log.appendChild(d); log.scrollTop = log.scrollHeight;
    return d;
  }
  document.getElementById('gpcToggle').onclick = function () { box.classList.toggle('open'); input.focus(); };

  form.onsubmit = async function (e) {
    e.preventDefault();
    var text = input.value.trim(); if (!text) return;
    input.value = ''; add('user', text); history.push({ role: 'user', content: text });
    var wait = add('bot', 'Mengetik…'); send.disabled = true;
    try {
      var res = await fetch('{{ route('chat.send') }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ messages: history })
      });
      var data = await res.json().catch(function () { return {}; });
      if (!res.ok) throw new Error(typeof data.detail === 'string' ? data.detail : (data.message || 'Gagal (' + res.status + ')'));
      wait.textContent = data.reply; history.push({ role: 'assistant', content: data.reply });
    } catch (err) {
      wait.textContent = 'Maaf, ' + err.message; history.pop();   // buang pesan gagal supaya riwayat tetap valid
    }
    send.disabled = false; input.focus(); log.scrollTop = log.scrollHeight;
  };
})();
</script>