@extends('layouts.admin')
@php $isEdit = $item->exists; @endphp
@section('title', ($isEdit ? 'Edit ' . $item->name : 'Tambah item') . ' — Admin')
@section('crumb', $isEdit ? 'Edit item' : 'Tambah item')

@section('content')
@php
  $sel    = old('categories', $selected);
  $imgSrc = $isEdit && $item->image_url ? asset($item->image_url) : '';
  $clean  = fn ($v) => ($v === '-' ? '' : $v);
@endphp

<section class="a-hero">
  <div>
    <span class="badge-live"><i></i>{{ $isEdit ? 'Mode edit' : 'Item baru' }}</span>
    <h1>{{ $isEdit ? 'Edit item: ' . $item->name : 'Tambah item baru' }}</h1>
    <p>Perubahan langsung dipakai tab Build Item.</p>
  </div>
  <div class="acts">
    <a class="btn-n" href="{{ route('admin.items.index') }}">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>Daftar item
    </a>
  </div>
</section>

<form method="POST" enctype="multipart/form-data"
      action="{{ $isEdit ? route('admin.items.update', $item) : route('admin.items.store') }}">
  @csrf
  @if ($isEdit) @method('PUT') @endif

  <section class="a-panel">
    <div class="a-ph" style="--c:var(--sun)"><span class="a-sec-n">1</span><h2>Info item</h2></div>
    <div class="a-pb">
      <div class="a-form-grid">
        <div class="a-field c7">
          <label class="a-label" for="name">Nama item</label>
          <input class="a-input" id="name" name="name" maxlength="100" value="{{ old('name', $item->name) }}" required>
        </div>
        <div class="a-field c5">
          <label class="a-label" for="price">Harga (gold)</label>
          <input class="a-input" type="number" id="price" name="price" min="0" max="99999" value="{{ old('price', $item->price) }}" required>
        </div>

        <div class="c12">
          <div class="a-label">Kategori</div>
          <div class="a-checks">
            @foreach ($categories as $c)
              <label class="a-check" for="cat{{ $loop->index }}">
                <input class="sr" type="checkbox" name="categories[]" id="cat{{ $loop->index }}" value="{{ $c }}" @checked(in_array($c, (array) $sel, true))>
                <span>{{ $c }}</span>
              </label>
            @endforeach
          </div>
          <p class="a-help">Boleh lebih dari satu (mis. Attack + Magic). Kategori menentukan tab tempat item muncul di Build Item.</p>
        </div>

        <div class="a-field c12">
          <label class="a-label" for="stats_description">Statistik</label>
          <textarea class="a-input" id="stats_description" name="stats_description" rows="2" maxlength="1000" required>{{ old('stats_description', $item->stats_description) }}</textarea>
          <p class="a-help">Pisahkan dengan koma, mis. <span class="a-code">+8 Physical Attack, +8% Lifesteal</span>.</p>
        </div>

        <div class="a-field c5">
          <label class="a-label" for="passive_name">Nama pasif (opsional)</label>
          <input class="a-input" id="passive_name" name="passive_name" maxlength="100" value="{{ old('passive_name', $clean($item->passive_name)) }}">
        </div>
        <div class="a-field c7">
          <label class="a-label" for="passive_description">Deskripsi pasif (opsional)</label>
          <textarea class="a-input" id="passive_description" name="passive_description" rows="2" maxlength="2000">{{ old('passive_description', $clean($item->passive_description)) }}</textarea>
        </div>
      </div>
    </div>
  </section>

  <section class="a-panel">
    <div class="a-ph" style="--c:var(--sky)"><span class="a-sec-n">2</span><h2>Gambar item</h2></div>
    <div class="a-pb">
      <div class="a-upload">
        <span class="a-prev"><img id="itemPreview" src="{{ $imgSrc }}" alt="" style="{{ $imgSrc ? '' : 'visibility:hidden' }}" onerror="this.style.visibility='hidden'"></span>
        <div style="flex:1;min-width:240px">
          <label class="a-label" for="image">Pilih gambar</label>
          <input class="a-file" type="file" id="image" name="image" accept="image/png,image/jpeg,image/webp">
          <p class="a-help">PNG / JPG / WEBP, maksimal 1 MB.@if ($isEdit) Kosongkan bila tidak ingin mengganti.@endif</p>
        </div>
      </div>
    </div>
  </section>

  <div class="a-savebar">
    <span class="note">{{ $isEdit ? 'Simpan setelah selesai mengedit.' : 'Pastikan nama, harga, dan kategori sudah terisi.' }}</span>
    <a class="btn-n" href="{{ route('admin.items.index') }}">Batal</a>
    <button class="btn-n btn-grape">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>{{ $isEdit ? 'Simpan perubahan' : 'Tambah item' }}
    </button>
  </div>
</form>

@if ($isEdit)
  <section class="a-danger">
    <div class="a-ph"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0zM12 9v4M12 17h.01"/></svg><h2>Zona berbahaya</h2></div>
    <div class="a-pb">
      <p style="margin:0 0 14px;font-weight:600">Item ini dipakai di {{ $usage['recommended'] }} slot build rekomendasi dan {{ $usage['user'] }} build pengguna.
        Saat dihapus, item dicabut dari build tersebut (build pengguna yang jadi kosong ikut terhapus).</p>
      <form method="POST" action="{{ route('admin.items.destroy', $item) }}"
            onsubmit="return confirm('Hapus item {{ addslashes($item->name) }}? Tindakan ini tidak bisa dibatalkan.')">
        @csrf @method('DELETE')
        <button class="btn-n btn-danger-solid">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>Hapus item ini
        </button>
      </form>
    </div>
  </section>
@endif
@endsection

@push('scripts')
<script>
  document.getElementById('image').addEventListener('change', e => {
    const f = e.target.files[0]; if (!f) return;
    const img = document.getElementById('itemPreview');
    img.src = URL.createObjectURL(f); img.style.visibility = 'visible';
  });
</script>
@endpush
