@extends('layouts.admin')
@php $isEdit = $hero->exists; @endphp
@section('title', ($isEdit ? 'Edit ' . $hero->name : 'Tambah hero') . ' — Admin')
@section('crumb', $isEdit ? 'Edit hero' : 'Tambah hero')

@section('content')
@php
  $val   = fn ($k, $d = null) => old($k, $d);
  $trait = fn ($k) => old($k, $traits[$k] ?? 0);
  $laneSel   = old('lanes', $lanes);
  $skillRows = old('skills', $skills);
  $buildRows = old('builds', $builds);
  $imgSrc = $isEdit && $hero->image_url ? asset($hero->image_url) : '';

  $traitInfo = [
    'anti_tank' => ['Anti-tank', 'Damage yang efektif menembus hero tebal (true damage, % HP, atau damage berkelanjutan).'],
    'cc'        => ['Crowd control', 'Stun, slow, knock-up, silence, dan sejenisnya.'],
    'burst'     => ['Burst', 'Damage besar dalam waktu singkat.'],
    'sustain'   => ['Sustain', 'Heal, lifesteal, atau shield.'],
    'mobility'  => ['Mobilitas', 'Dash, blink, dan kecepatan bergerak.'],
  ];
  $plus = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>';
@endphp

<section class="a-hero">
  <div>
    <span class="badge-live"><i></i>{{ $isEdit ? 'Mode edit' : 'Hero baru' }}</span>
    <h1>{{ $isEdit ? 'Edit hero: ' . $hero->name : 'Tambah hero baru' }}</h1>
    <p>Setelah disimpan, data langsung dipakai simulasi draft, daftar hero, dan ensiklopedia.</p>
  </div>
  <div class="acts">
    <a class="btn-n" href="{{ route('admin.heroes.index') }}">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>Daftar hero
    </a>
  </div>
</section>

<form method="POST" enctype="multipart/form-data" id="heroForm"
      action="{{ $isEdit ? route('admin.heroes.update', $hero) : route('admin.heroes.store') }}">
  @csrf
  @if ($isEdit) @method('PUT') @endif

  {{-- 1. INFO DASAR --}}
  <section class="a-panel">
    <div class="a-ph" style="--c:var(--sun)"><span class="a-sec-n">1</span><h2>Info dasar</h2></div>
    <div class="a-pb">
      <div class="a-form-grid">
        <div class="a-field c5">
          <label class="a-label" for="name">Nama hero</label>
          <input class="a-input" id="name" name="name" maxlength="50" value="{{ $val('name', $hero->name) }}" required>
          <p class="a-help">Harus unik. Nama ini juga dipakai sebagai kunci di simulasi draft.</p>
        </div>
        <div class="a-field c3">
          <label class="a-label" for="role">Role</label>
          <select class="a-select" id="role" name="role" required>
            @foreach ($roles as $r)<option value="{{ $r }}" @selected($val('role', $hero->role) === $r)>{{ $r }}</option>@endforeach
          </select>
        </div>
        <div class="a-field c4">
          <label class="a-label" for="specialty">Spesialisasi</label>
          <input class="a-input" id="specialty" name="specialty" maxlength="50" list="specList" value="{{ $val('specialty', $hero->specialty) }}" placeholder="Burst/Charge">
          <datalist id="specList">@foreach ($specialties as $sp)<option value="{{ $sp }}">@endforeach</datalist>
          <p class="a-help">Pisahkan dengan "/".</p>
        </div>

        <div class="c12">
          <div class="a-label">Lane</div>
          <div class="a-checks">
            @foreach ($laneOptions as $ln)
              <label class="a-check" for="lane{{ $loop->index }}">
                <input class="sr" type="checkbox" name="lanes[]" id="lane{{ $loop->index }}" value="{{ $ln }}" @checked(in_array($ln, (array) $laneSel, true))>
                <span>{{ $ln }}</span>
              </label>
            @endforeach
          </div>
        </div>

        <div class="a-field c3">
          <label class="a-label" for="hp_base">HP dasar</label>
          <input class="a-input" type="number" id="hp_base" name="hp_base" min="500" max="10000" value="{{ $val('hp_base', $hero->hp_base) }}" required>
        </div>
        <div class="a-field c3">
          <label class="a-label" for="mana_base">Mana dasar</label>
          <input class="a-input" type="number" id="mana_base" name="mana_base" min="0" max="5000" value="{{ $val('mana_base', $hero->mana_base) }}">
          <p class="a-help">Kosong / 0 bila pakai energi.</p>
        </div>
        <div class="a-field c3">
          <label class="a-label" for="movement_speed">Kecepatan gerak</label>
          <input class="a-input" type="number" id="movement_speed" name="movement_speed" min="150" max="500" value="{{ $val('movement_speed', $hero->movement_speed) }}">
        </div>
      </div>
    </div>
  </section>

  {{-- 2. GAMBAR --}}
  <section class="a-panel">
    <div class="a-ph" style="--c:var(--sky)"><span class="a-sec-n">2</span><h2>Gambar hero</h2></div>
    <div class="a-pb">
      <div class="a-upload">
        <span class="a-prev portrait"><img id="heroPreview" src="{{ $imgSrc }}" alt="" style="{{ $imgSrc ? '' : 'visibility:hidden' }}" onerror="this.style.visibility='hidden'"></span>
        <div style="flex:1;min-width:240px">
          <input class="a-file" type="file" name="image" id="image" accept="image/png,image/jpeg,image/webp" aria-label="Gambar hero" @if (! $isEdit) required @endif>
          <p class="a-help">PNG / JPG / WEBP, maksimal 2 MB. Disarankan gambar potret (rasio sekitar 3 : 4, mis. 160×260 px) dengan wajah hero di bagian atas, sama seperti gambar hero di situs.
            @if ($isEdit) Kosongkan bila tidak ingin mengganti gambar. @endif</p>
        </div>
      </div>
    </div>
  </section>

  {{-- 3. ATRIBUT DRAFT --}}
  <section class="a-panel">
    <div class="a-ph" style="--c:var(--mint)"><span class="a-sec-n">3</span><h2>Atribut untuk simulasi draft</h2></div>
    <div class="a-pb">
      <p class="a-help" style="margin:0 0 16px">Skala 0–3: 0 tidak ada · 1 rendah · 2 sedang · 3 sangat kuat. Mesin draft memakai nilai ini untuk menilai counter dan komposisi tim.</p>
      <div style="margin-bottom:18px">
        <div class="a-label">Tipe damage utama</div>
        <div class="a-checks">
          @foreach (['P' => 'Physical', 'M' => 'Magic'] as $code => $label)
            <label class="a-check" for="dmg{{ $code }}">
              <input class="sr" type="radio" name="damage_type" id="dmg{{ $code }}" value="{{ $code }}" @checked($trait('damage_type') === $code)>
              <span>{{ $label }}</span>
            </label>
          @endforeach
        </div>
      </div>
      <div class="a-form-grid">
        @foreach ($traitInfo as $key => [$label, $hint])
          <div class="c6">
            <div class="a-range-box">
              <label for="t_{{ $key }}">{{ $label }} <output>{{ $trait($key) }}</output></label>
              <input type="range" class="a-range" min="0" max="3" step="1" id="t_{{ $key }}" name="{{ $key }}" value="{{ $trait($key) }}"
                     oninput="this.previousElementSibling.querySelector('output').textContent = this.value">
              <p class="a-help" style="margin-top:2px">{{ $hint }}</p>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- 4. SKILL --}}
  <section class="a-panel">
    <div class="a-ph" style="--c:var(--bubble)">
      <span class="a-sec-n">4</span><h2>Skill (ensiklopedia)</h2>
      <button type="button" class="btn-n btn-sm btn-sun" id="addSkill">{!! $plus !!}Tambah skill</button>
    </div>
    <div class="a-pb">
      <p class="a-help" style="margin:0 0 14px">Untuk hero yang bisa berubah bentuk, pilih slot dengan akhiran "(Bentuk 2)".</p>
      <div id="skillList">
        @foreach ($skillRows as $i => $s)@include('admin.heroes._skill-row', ['i' => $i, 's' => $s])@endforeach
      </div>
      @error('skills')<div class="a-err" style="font-weight:800;color:var(--bad)">{{ $message }}</div>@enderror
    </div>
  </section>

  {{-- 5. BUILD REKOMENDASI --}}
  <section class="a-panel">
    <div class="a-ph" style="--c:var(--sun)">
      <span class="a-sec-n">5</span><h2>Build rekomendasi (tab Build Item)</h2>
      <button type="button" class="btn-n btn-sm btn-grape" id="addBuild">{!! $plus !!}Tambah build</button>
    </div>
    <div class="a-pb">
      <div id="buildList">
        @foreach ($buildRows as $i => $b)@include('admin.heroes._build-row', ['i' => $i, 'b' => $b])@endforeach
      </div>
      <div class="a-help" id="buildEmpty" @if (count($buildRows)) hidden @endif>Belum ada build rekomendasi. Item dikelola di menu Kelola item.</div>
    </div>
  </section>

  <div class="a-savebar">
    <span class="note">{{ $isEdit ? 'Simpan setelah selesai mengedit.' : 'Lengkapi info dasar dan gambar sebelum menyimpan.' }}</span>
    <a class="btn-n" href="{{ route('admin.heroes.index') }}">Batal</a>
    <button class="btn-n btn-grape">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>{{ $isEdit ? 'Simpan perubahan' : 'Tambah hero' }}
    </button>
  </div>
</form>

@if ($isEdit)
  <section class="a-danger">
    <div class="a-ph"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0zM12 9v4M12 17h.01"/></svg><h2>Zona berbahaya</h2></div>
    <div class="a-pb">
      <p style="margin:0 0 10px;font-weight:700">Menghapus hero juga menghapus semua data yang terkait dengannya:</p>
      <ul>
        <li>skill, atribut draft, dan build rekomendasi hero ini</li>
        <li>{{ number_format($impact['favorites']) }} penanda favorit, {{ number_format($impact['winrates']) }} catatan win rate, {{ number_format($impact['comments']) }} komentar</li>
        <li>{{ number_format($impact['builds']) }} build buatan pengguna (beserta vote-nya)</li>
      </ul>
      <form method="POST" action="{{ route('admin.heroes.destroy', $hero) }}"
            onsubmit="return confirm('Hapus hero {{ addslashes($hero->name) }} beserta semua data terkaitnya? Tindakan ini tidak bisa dibatalkan.')">
        @csrf @method('DELETE')
        <button class="btn-n btn-danger-solid">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>Hapus hero ini
        </button>
      </form>
    </div>
  </section>
@endif

<template id="tplSkill">@include('admin.heroes._skill-row', ['i' => '__i__', 's' => []])</template>
<template id="tplBuild">@include('admin.heroes._build-row', ['i' => '__i__', 'b' => []])</template>
@endsection

@push('scripts')
<script>
(() => {
  const MAX_SKILLS = 12, MAX_BUILDS = 5;
  const skillList = document.getElementById('skillList'), buildList = document.getElementById('buildList');
  const addSkill = document.getElementById('addSkill'), addBuild = document.getElementById('addBuild');
  const buildEmpty = document.getElementById('buildEmpty');
  let skillN = {{ (int) (collect(array_keys((array) $skillRows))->filter(fn ($k) => is_int($k))->max() ?? -1) + 1 }};
  let buildN = {{ (int) (collect(array_keys((array) $buildRows))->filter(fn ($k) => is_int($k))->max() ?? -1) + 1 }};

  function add(list, tplId, n) {
    const html = document.getElementById(tplId).innerHTML.replaceAll('__i__', n);
    list.insertAdjacentHTML('beforeend', html);
  }
  function refresh() {
    addSkill.disabled = skillList.children.length >= MAX_SKILLS;
    addBuild.disabled = buildList.children.length >= MAX_BUILDS;
    buildEmpty.hidden = buildList.children.length > 0;
  }

  addSkill.addEventListener('click', () => { add(skillList, 'tplSkill', skillN++); refresh(); });
  addBuild.addEventListener('click', () => { add(buildList, 'tplBuild', buildN++); refresh(); });

  // hapus baris + pratinjau ikon skill (delegasi event, berlaku juga untuk baris baru)
  document.getElementById('heroForm').addEventListener('click', e => {
    const btn = e.target.closest('[data-remove]');
    if (!btn) return;
    btn.closest('[data-row]').remove(); refresh();
  });
  document.getElementById('heroForm').addEventListener('change', e => {
    if (!e.target.matches('[data-file]') || !e.target.files[0]) return;
    const img = e.target.closest('[data-row]').querySelector('[data-preview]');
    img.src = URL.createObjectURL(e.target.files[0]); img.style.visibility = 'visible';
  });

  // pratinjau gambar hero
  document.getElementById('image').addEventListener('change', e => {
    const f = e.target.files[0]; if (!f) return;
    const img = document.getElementById('heroPreview');
    img.src = URL.createObjectURL(f); img.style.visibility = 'visible';
  });

  refresh();
})();
</script>
@endpush
