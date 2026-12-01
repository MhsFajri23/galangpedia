@extends('layouts.joki')
@section('title', 'Pesanan saya')

@section('content')
<div class="d-flex align-items-center mb-3">
  <h1 class="h3 fw-bold mb-0 me-auto">Pesanan saya</h1>
  <a class="jk-btn" style="padding:8px 18px;font-size:15px" href="{{ route('joki.index') }}">Pesan joki baru</a>
</div>

@forelse ($orders as $o)
  <a class="jk-order" href="{{ route('joki.show', $o) }}">
    <div class="d-flex flex-wrap align-items-center gap-2">
      <span class="jk-mono">{{ $o->order_code }}</span>
      <span class="jk-st st-{{ $o->status }}">{{ $o->statusLabel() }}</span>
      <span class="ms-auto fw-bold" style="color:var(--jk-price)">Rp {{ number_format($o->amount, 0, ',', '.') }}</span>
    </div>
    <div class="fw-bold mt-1">{{ $o->package_name }}</div>
    @if (in_array($o->status, ['paid', 'processing', 'completed']))
      <div class="jk-bar mt-2"><i style="width:{{ $o->progress }}%"></i></div>
    @endif
    <small style="color:var(--jk-mute)">{{ $o->created_at?->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</small>
  </a>
@empty
  <div class="jk-panel"><div class="jk-body text-center py-5">
    <p class="mb-3">Kamu belum punya pesanan joki.</p>
    <a class="jk-btn" href="{{ route('joki.index') }}">Pilih paket joki</a>
  </div></div>
@endforelse
@endsection
