<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>MolePedia — Kenali hero, kuasai arena</title>
<link href="https://fonts.googleapis.com/css2?family=Lexend+Mega:wght@600;800&family=Public+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/welcome.css') }}?v={{ filemtime(public_path('css/welcome.css')) }}">
<link rel="stylesheet" href="{{ asset('css/responsive.css') }}?v={{ filemtime(public_path('css/responsive.css')) }}">
</head>
<body>

<!-- ============ TOPBAR ============ -->
<header class="top">
  <button class="burger" id="burger" aria-label="Buka menu"><svg viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg></button>
  <a href="{{ route('home') }}" class="logo">Mole<span>Pedia</span></a>
  <div class="searchwrap" id="searchwrap">
    <label class="search">
      <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
      <input type="text" id="q" placeholder="Cari hero atau fitur" aria-label="Cari hero atau fitur" autocomplete="off"
             role="combobox" aria-expanded="false" aria-controls="sres" aria-autocomplete="list">
    </label>
    <div class="sres" id="sres" role="listbox" aria-label="Hasil pencarian" hidden></div>
  </div>
  @auth
    @php $nama = auth()->user()->username ?? auth()->user()->name; @endphp
    <a href="{{ route('profile.edit') }}" class="profile"><span class="avatar">{{ strtoupper(mb_substr($nama, 0, 1)) }}</span><span>{{ $nama }}</span></a>
  @else
    <div class="auth">
      <a href="{{ route('login') }}" class="btn">Masuk</a>
      <a href="{{ route('register') }}" class="btn fill">Daftar</a>
    </div>
  @endauth
</header>

<!-- ============ SIDEBAR ============ -->
<aside class="side" id="side">
  <h6>Menu utama</h6>
  <a href="{{ route('home') }}" class="active"><svg viewBox="0 0 24 24"><path d="M3 11l9-8 9 8v9a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/></svg><span>Beranda</span></a>
  <a href="{{ url('/draft') }}"><svg viewBox="0 0 24 24"><path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/></svg><span>Simulasi Draft</span></a>
  <a href="{{ route('heroes.index') }}"><svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-7 8-7s8 3 8 7"/></svg><span>Daftar Hero</span></a>
  <a href="{{ route('favorites.index') }}"><svg viewBox="0 0 24 24"><path d="M12 2l2.6 6.3L21 9l-5 4.4L17.5 20 12 16.5 6.5 20 8 13.4 3 9l6.4-.7z"/></svg><span>Hero Favorit</span></a>
  <a href="{{ route('winrate.index') }}"><svg viewBox="0 0 24 24"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 8h8M8 12h8M8 16h5"/></svg><span>Kalkulator Winrate</span></a>
  <a href="#" class="soon" aria-disabled="true" onclick="return false"><svg viewBox="0 0 24 24"><path d="M12 2l8 4v6c0 5-3.5 8.5-8 10-4.5-1.5-8-5-8-10V6z"/></svg><span>Daftar Item</span><small>Segera</small></a>

  <h6>Komunitas</h6>
  <a href="{{ route('builds.index') }}"><svg viewBox="0 0 24 24"><path d="M8 21h8M12 17v4M7 4h10v5a5 5 0 0 1-10 0zM17 5h3v2a3 3 0 0 1-3 3M7 5H4v2a3 3 0 0 0 3 3"/></svg><span>Leaderboard Build</span></a>
  <a href="{{ route('leaderboard.index') }}"><svg viewBox="0 0 24 24"><path d="M3 21h18M5 21V10l4 3 3-7 3 7 4-3v11"/></svg><span>Leaderboard Pemain</span></a>
  <a href="{{ route('joki.index') }}"><svg viewBox="0 0 24 24"><path d="M4 14v-2a8 8 0 0 1 16 0v2"/><rect x="3" y="14" width="5" height="6" rx="2"/><rect x="16" y="14" width="5" height="6" rx="2"/></svg><span>Order Joki</span></a>
  @auth
    @if (auth()->user()->isAdmin())
      <a href="{{ route('admin.dashboard') }}"><svg viewBox="0 0 24 24"><path d="M12 2l8 4v6c0 5-3.5 8.5-8 10-4.5-1.5-8-5-8-10V6z"/></svg><span>Admin</span></a>
    @endif
  @endauth
</aside>
<button class="collapse" id="collapse" aria-label="Ciutkan sidebar"><svg viewBox="0 0 24 24"><path d="m15 6-6 6 6 6"/></svg></button>
<div class="scrim" id="scrim" aria-hidden="true"></div>

<!-- ============ KONTEN ============ -->
<main class="main">
  <div class="wrap">

    <section class="hero">
      <div class="txt">
        <h1>Kenali hero, kuasai arena</h1>
        <p>Jelajahi hero, racik build item, dan susun komposisi tim terbaikmu dalam satu tempat.</p>
      </div>
      <div class="art" role="img" aria-label="Ilustrasi hero Aamon"></div>
    </section>

    <div class="ticker"><div class="track">
      <div class="grp"><span>Selamat datang di MolePedia</span><i></i><span>Kenali hero, kuasai arena</span><i></i><span>Racik build terbaikmu</span><i></i><span>Susun komposisi tim</span><i></i></div>
      <div class="grp" aria-hidden="true"><span>Selamat datang di MolePedia</span><i></i><span>Kenali hero, kuasai arena</span><i></i><span>Racik build terbaikmu</span><i></i><span>Susun komposisi tim</span><i></i></div>
    </div></div>

    <div class="sec">
      <div class="ico"><svg viewBox="0 0 24 24"><path d="M12 2l2.6 6.3L21 9l-5 4.4L17.5 20 12 16.5 6.5 20 8 13.4 3 9l6.4-.7z"/></svg></div>
      <div><h2>Fitur unggulan</h2><p>Tiga fitur yang paling sering dipakai untuk menyusun strategi.</p></div>
    </div>
    <section class="feats">
      <a href="{{ url('/draft') }}" class="feat" style="--img:url('{{ asset('img/heroes/brodyneo.jpg') }}')">
        <div class="thumb"><div class="tile"><svg viewBox="0 0 24 24"><path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/></svg></div></div>
        <h3>Simulasi Draft</h3>
        <p>Latih pick sebelum masuk ranked, lalu lihat saran hero yang cocok untuk timmu.</p>
        <span class="go">Mulai simulasi</span>
      </a>
      <a href="{{ route('joki.index') }}" class="feat" style="--img:url('{{ asset('img/heroes/immo.jpg') }}')">
        <div class="thumb"><div class="tile"><svg viewBox="0 0 24 24"><path d="M4 14v-2a8 8 0 0 1 16 0v2"/><rect x="3" y="14" width="5" height="6" rx="2"/><rect x="16" y="14" width="5" height="6" rx="2"/></svg></div></div>
        <h3>Order Joki</h3>
        <p>Pesan jasa naik rank dan pantau pesananmu langsung dari akun yang sama.</p>
        <span class="go">Pesan joki</span>
      </a>
      <a href="{{ route('winrate.index') }}" class="feat" style="--img:url('{{ asset('img/heroes/lylianeo.jpg') }}')">
        <div class="thumb"><div class="tile"><svg viewBox="0 0 24 24"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 8h8M8 12h8M8 16h5"/></svg></div></div>
        <h3>Kalkulator Winrate</h3>
        <p>Catat hasil pertandingan per hero dan lihat perkembangan win rate-mu dari waktu ke waktu.</p>
        <span class="go">Catat win rate</span>
      </a>
    </section>

    <section class="carousel" id="carousel">
      {{-- Taruh banner di public/img/banner/banner-1.png, banner-2.png, banner-3.png (tampil di sisi kanan slide) --}}
      <a href="{{ url('/draft') }}" class="slide on" style="--img:url('{{ asset('img/banner/banner-1.png') }}')"><small>Simulasi Draft</small><h3>Latih draft sebelum ranked</h3><p>Coba pick, lalu lihat saran hero yang cocok untuk timmu.</p></a>
      <a href="{{ route('builds.index') }}" class="slide" style="--img:url('{{ asset('img/banner/banner-2.png') }}')"><small>Leaderboard Build</small><h3>Build terbaik dari pemain lain</h3><p>Lihat build yang paling banyak dipilih dan beri suara pada yang menurutmu terbaik.</p></a>
      <a href="{{ route('joki.index') }}" class="slide" style="--img:url('{{ asset('img/banner/banner-3.png') }}')"><small>Order Joki</small><h3>Naik rank lebih cepat</h3><p>Pesan jasa joki dan pantau pesananmu langsung dari akun.</p></a>
      <button class="arrow prev" aria-label="Slide sebelumnya"><svg viewBox="0 0 24 24"><path d="m15 6-6 6 6 6"/></svg></button>
      <button class="arrow next" aria-label="Slide berikutnya"><svg viewBox="0 0 24 24"><path d="m9 6 6 6-6 6"/></svg></button>
      <div class="dots"></div>
    </section>

  </div>
</main>

<!-- ============ FOOTER ============ -->
<footer class="foot">
  <div class="in">
    <div>
      <div class="brand">Mole<span>Pedia</span></div>
      <p>Ensiklopedia hero, saran draft, dan alat bantu strategi untuk pemain Mobile Legends.</p>
    </div>
    <div><h4>Fitur</h4><ul>
      <li><a href="{{ url('/draft') }}">Simulasi Draft</a></li><li><a href="{{ route('heroes.index') }}">Daftar Hero</a></li><li><a href="{{ route('favorites.index') }}">Hero Favorit</a></li><li><a href="{{ route('winrate.index') }}">Kalkulator Winrate</a></li>
    </ul></div>
    <div><h4>Komunitas</h4><ul>
      <li><a href="{{ route('builds.index') }}">Leaderboard Build</a></li><li><a href="{{ route('leaderboard.index') }}">Leaderboard Pemain</a></li><li><a href="{{ route('joki.index') }}">Order Joki</a></li>
    </ul></div>
    <div><h4>Akun</h4><ul>
      @auth
        <li><a href="{{ route('profile.edit') }}">Profil</a></li>
        <li><form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="linkbtn">Keluar</button></form></li>
      @else
        <li><a href="{{ route('login') }}">Masuk</a></li><li><a href="{{ route('register') }}">Daftar</a></li>
      @endauth
    </ul></div>
    <div class="copy">&copy; {{ date('Y') }} MolePedia. Mobile Legends: Bang Bang dan seluruh aset game adalah milik Moonton.</div>
  </div>
</footer>

<script>
  var body = document.body;
  var burger = document.getElementById('burger');
  var scrim = document.getElementById('scrim');
  function setMenu(open) {
    body.classList.toggle('open', open);
    burger.setAttribute('aria-expanded', open ? 'true' : 'false');
  }
  document.getElementById('collapse').addEventListener('click', function(){ body.classList.toggle('mini'); });
  burger.addEventListener('click', function(){ setMenu(!body.classList.contains('open')); });
  scrim.addEventListener('click', function(){ setMenu(false); });
  document.addEventListener('keydown', function(e){ if (e.key === 'Escape' && body.classList.contains('open')) setMenu(false); });
  (function(){
    var root=document.getElementById('carousel'), slides=root.querySelectorAll('.slide'), box=root.querySelector('.dots'), i=0, t;
    slides.forEach(function(_,n){ var d=document.createElement('button'); d.setAttribute('aria-label','Slide '+(n+1)); d.onclick=function(){go(n);restart();}; box.appendChild(d); });
    var dots=box.querySelectorAll('button');
    function go(n){ slides[i].classList.remove('on'); dots[i].classList.remove('on'); i=(n+slides.length)%slides.length; slides[i].classList.add('on'); dots[i].classList.add('on'); }
    function restart(){ clearInterval(t); if(!matchMedia('(prefers-reduced-motion:reduce)').matches) t=setInterval(function(){go(i+1);},5500); }
    root.querySelector('.prev').onclick=function(){go(i-1);restart();};
    root.querySelector('.next').onclick=function(){go(i+1);restart();};
    dots[0].classList.add('on'); restart();
  })();
  
</script>
<script>
  /* Pencarian di topbar: mencari fitur (dari menu samping) dan hero (dari GET /draft/encyclopedia, endpoint yang sama dengan Daftar Hero). */
  (function(){
    var wrap=document.getElementById('searchwrap'), q=document.getElementById('q'), box=document.getElementById('sres');
    var HERO_URL=@json(url('/draft/encyclopedia')), BASE=@json(url('/') . '/'), HEROES_PAGE=@json(route('heroes.index'));
    var ROLE_C={Tank:'#8EEBC4',Fighter:'#FF8A5B',Assassin:'#B79CFF',Mage:'#FF9FCB',Marksman:'#FFD84A',Support:'#7FD4FF'};
    var KW=[['draft','simulasi draft pick analisis saran'],['heroes','daftar hero ensiklopedia'],['favorites','hero favorit bintang'],['winrate','kalkulator winrate win rate'],
            ['builds','leaderboard build item vote'],['leaderboard','leaderboard pemain peringkat'],['joki','order joki rank jasa'],['admin','admin kelola']];
    var heroes=null, state='idle', shown=[], active=-1;

    function esc(s){ return String(s==null?'':s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }
    function norm(s){ return String(s||'').toLowerCase(); }

    // fitur = tautan aktif di menu samping (yang bertanda "Segera" dilewati)
    var features=[].slice.call(document.querySelectorAll('#side a')).filter(function(a){
      return !a.classList.contains('soon') && a.getAttribute('href') && a.getAttribute('href') !== '#';
    }).map(function(a){
      var label=a.querySelector('span').textContent.trim(), href=a.getAttribute('href'), kw='';
      KW.forEach(function(k){ if (href.indexOf('/'+k[0])>-1) kw+=' '+k[1]; });
      return { label:label, href:href, icon:a.querySelector('svg').outerHTML, hay:norm(label+' '+kw) };
    });

    function loadHeroes(){
      if (state!=='idle') return;
      state='loading';
      fetch(HERO_URL,{headers:{Accept:'application/json'}})
        .then(function(r){ if(!r.ok) throw 0; return r.json(); })
        .then(function(d){ heroes=d.map(function(h){ return { id:h.id, name:h.name, role:h.role, img:h.img, n:norm(h.name) }; }); state='ready'; render(); })
        .catch(function(){ state='failed'; render(); });
    }

    function open(){ box.hidden=false; q.setAttribute('aria-expanded','true'); }
    function close(){ box.hidden=true; q.setAttribute('aria-expanded','false'); active=-1; }

    function render(){
      var term=norm(q.value).trim();
      if (!term){ close(); return; }
      var f=features.filter(function(x){ return x.hay.indexOf(term)>-1; }).slice(0,4);
      var h=[];
      if (heroes) h=heroes.filter(function(x){ return x.n.indexOf(term)>-1; })
                          .sort(function(a,b){ return (b.n.indexOf(term)===0)-(a.n.indexOf(term)===0) || a.name.localeCompare(b.name); }).slice(0,6);
      shown=[]; var html='';
      if (f.length){
        html+='<div class="sgrp">Fitur</div>';
        f.forEach(function(x){ shown.push(x.href);
          html+='<a class="sit" role="option" id="so'+(shown.length-1)+'" href="'+esc(x.href)+'"><span class="sic">'+x.icon+'</span><span class="stx">'+esc(x.label)+'</span></a>'; });
      }
      if (h.length){
        html+='<div class="sgrp">Hero</div>';
        h.forEach(function(x){ var href=HEROES_PAGE+'#hero-'+x.id; shown.push(href);
          html+='<a class="sit" role="option" id="so'+(shown.length-1)+'" href="'+esc(href)+'"><img src="'+esc(BASE+x.img)+'" alt="" onerror="this.style.visibility=\'hidden\'">'
              +'<span class="stx">'+esc(x.name)+'</span><span class="srole" style="background:'+(ROLE_C[x.role]||'#B79CFF')+'">'+esc(x.role)+'</span></a>'; });
      }
      if (state==='loading') html+='<div class="snone">Memuat daftar hero…</div>';
      else if (state==='failed' && !f.length) html+='<div class="snone">Daftar hero tidak bisa dimuat. Coba lagi nanti.</div>';
      else if (!f.length && !h.length) html+='<div class="snone">Tidak ada hasil untuk “'+esc(q.value.trim())+'”.</div>';
      box.innerHTML=html; active=-1; open();
    }

    function mark(i){
      var els=box.querySelectorAll('.sit');
      els.forEach(function(e){ e.classList.remove('on'); });
      active=(i+els.length)%els.length;
      if (els[active]){ els[active].classList.add('on'); q.setAttribute('aria-activedescendant',els[active].id); els[active].scrollIntoView({block:'nearest'}); }
    }

    q.addEventListener('focus', function(){ loadHeroes(); render(); });
    q.addEventListener('input', function(){ loadHeroes(); render(); });
    q.addEventListener('keydown', function(e){
      if (e.key==='ArrowDown'){ e.preventDefault(); if (!box.hidden && shown.length) mark(active+1); }
      else if (e.key==='ArrowUp'){ e.preventDefault(); if (!box.hidden && shown.length) mark(active<0?-1:active-1); }
      else if (e.key==='Enter'){ if (shown.length){ e.preventDefault(); location.href=shown[active>=0?active:0]; } }
      else if (e.key==='Escape'){ close(); q.blur(); }
    });
    document.addEventListener('click', function(e){ if (!wrap.contains(e.target)) close(); });
  })();
</script>
@include('partials.chatbot')
</body>
</html>