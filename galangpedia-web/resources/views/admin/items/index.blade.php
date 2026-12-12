@extends('layouts.admin')
@section('title', 'Kelola item')
@section('crumb', 'Item')

@section('content')
<section class="a-hero">
  <div>
    <span class="badge-live"><i></i>{{ number_format($total) }} item</span>
    <h1>Kelola item</h1>
    <p>Dipakai tab Build Item dan build rekomendasi hero.</p>
  </div>
  <div class="acts">
    <a class="btn-n" href="{{ route('admin.heroes.index') }}">Kelola hero</a>
    <a class="btn-n btn-grape" href="{{ route('admin.items.create') }}">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>Tambah item
    </a>
  </div>
</section>

<form method="GET" class="a-toolbar">
  <label class="a-search">
    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
    <span class="sr">Cari nama item</span>
    <input name="q" value="{{ $q }}" placeholder="Cari nama item…">
  </label>
  <select class="a-select" name="category" aria-label="Filter kategori" onchange="this.form.submit()">
    <option value="">Semua kategori</option>
    @foreach ($categories as $c)<option value="{{ $c }}" @selected($cat === $c)>{{ $c }}</option>@endforeach
  </select>
  <button class="btn-n btn-sun">Cari</button>
  @if ($q !== '' || $cat)<a class="btn-n" href="{{ route('admin.items.index') }}">Reset</a>@endif
</form>

<section class="a-panel">
  <div class="a-table-wrap">
    <table class="a-table stack" style="min-width:760px">
      <thead><tr><th style="width:72px"><span class="sr">Gambar</span></th><th>Item</th><th>Kategori</th><th class="end">Harga</th><th>Statistik</th><th class="end"><span class="sr">Aksi</span></th></tr></thead>
      <tbody>
        @forelse ($items as $it)
          <tr>
            <td class="lead" data-label=""><span class="a-thumb lg sq"><img src="{{ asset($it->image_url ?: 'img/items/' . \Illuminate\Support\Str::slug($it->name) . '.png') }}" alt="" loading="lazy" onerror="this.style.visibility='hidden'"></span>
              <span style="margin-left:14px;text-align:left"><span class="a-cell-title" style="display:block">{{ $it->name }}</span>
              @if ($it->passive_name && $it->passive_name !== '-')<span class="a-cell-sub" style="display:block">Pasif: {{ $it->passive_name }}</span>@endif</span></td>
            <td data-label="Kategori"><span class="a-chip" style="--c:var(--sky)">{{ $it->category }}</span></td>
            <td class="end" data-label="Harga"><span class="a-chip" style="--c:var(--sun)">{{ number_format($it->price) }}</span></td>
            <td class="muted" data-label="Statistik">{{ \Illuminate\Support\Str::limit($it->stats_description, 60) }}</td>
            <td class="end nowrap act">
              <a class="btn-n btn-sm" href="{{ route('admin.items.edit', $it) }}" aria-label="Edit {{ $it->name }}">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>Edit
              </a>
            </td>
          </tr>
        @empty
          <tr><td colspan="6" class="a-empty">Tidak ada item yang cocok.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @include('admin.partials.pager', ['p' => $items])
</section>
@endsection
