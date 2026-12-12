@extends('layouts.admin')
@section('title', 'Kelola hero')
@section('crumb', 'Hero')

@section('content')
<section class="a-hero">
  <div>
    <span class="badge-live"><i></i>{{ number_format($total) }} hero</span>
    <h1>Kelola hero</h1>
    <p>Datanya dipakai simulasi draft, daftar hero, hero favorit, dan ensiklopedia.</p>
  </div>
  <div class="acts">
    <form method="POST" action="{{ route('admin.draft.sync') }}" style="margin:0">@csrf
      <button class="btn-n" title="Bersihkan cache dan muat ulang data di service draft">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21 12a9 9 0 0 1-15.5 6.2L3 16M3 12a9 9 0 0 1 15.5-6.2L21 8M21 3v5h-5M3 21v-5h5"/></svg>Segarkan data draft
      </button>
    </form>
    <a class="btn-n" href="{{ route('admin.items.index') }}">Kelola item</a>
    <a class="btn-n btn-grape" href="{{ route('admin.heroes.create') }}">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>Tambah hero
    </a>
  </div>
</section>

<form method="GET" class="a-toolbar">
  <label class="a-search">
    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
    <span class="sr">Cari nama hero</span>
    <input name="q" value="{{ $q }}" placeholder="Cari nama hero…">
  </label>
  <select class="a-select" name="role" aria-label="Filter role" onchange="this.form.submit()">
    <option value="">Semua role</option>
    @foreach ($roles as $r)<option value="{{ $r }}" @selected($role === $r)>{{ $r }}</option>@endforeach
  </select>
  <button class="btn-n btn-sun">Cari</button>
  @if ($q !== '' || $role)<a class="btn-n" href="{{ route('admin.heroes.index') }}">Reset</a>@endif
</form>

<section class="a-panel">
  <div class="a-table-wrap">
    <table class="a-table stack" style="min-width:820px">
      <thead><tr><th style="width:104px"><span class="sr">Gambar</span></th><th>Hero</th><th>Role</th><th>Lane</th><th class="end">HP</th><th>Draft</th><th class="end">Skill</th><th class="end"><span class="sr">Aksi</span></th></tr></thead>
      <tbody>
        @forelse ($heroes as $h)
          <tr>
            <td class="lead" data-label=""><span class="a-portrait" data-i="{{ mb_strtoupper(mb_substr($h->name, 0, 1)) }}"><img src="{{ asset($h->image_url ?: 'img/heroes/' . \Illuminate\Support\Str::slug($h->name) . '.png') }}" alt="{{ $h->name }}" loading="lazy" onerror="this.style.visibility='hidden'"></span>
              <span style="margin-left:14px;text-align:left"><span class="a-cell-title" style="display:block">{{ $h->name }}</span><span class="a-cell-sub" style="display:block">{{ $h->specialty }}</span></span></td>
            <td data-label="Role"><span class="a-chip" style="--c:var(--bubble)">{{ $h->role }}</span></td>
            <td class="muted" data-label="Lane">{{ $h->lane }}</td>
            <td class="end" data-label="HP" style="font-weight:800">{{ number_format($h->hp_base) }}</td>
            <td data-label="Draft">
              @if ($h->traits)
                <span class="a-chip dmg-{{ $h->traits->damage_type === 'M' ? 'M' : 'P' }}">{{ $h->traits->damage_type === 'M' ? 'Magic' : 'Physical' }}</span>
                <div class="a-trait"><i>AT{{ $h->traits->anti_tank }}</i><i>CC{{ $h->traits->cc }}</i><i>B{{ $h->traits->burst }}</i><i>S{{ $h->traits->sustain }}</i><i>M{{ $h->traits->mobility }}</i></div>
              @else
                <span class="a-chip dmg-none">atribut belum diisi</span>
              @endif
            </td>
            <td class="end" data-label="Skill" style="font-weight:800">{{ $h->skills_count }}</td>
            <td class="end nowrap act">
              <a class="btn-n btn-sm" href="{{ route('admin.heroes.edit', $h) }}" aria-label="Edit {{ $h->name }}">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>Edit
              </a>
            </td>
          </tr>
        @empty
          <tr><td colspan="8" class="a-empty">Tidak ada hero yang cocok.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @include('admin.partials.pager', ['p' => $heroes])
</section>
@endsection
