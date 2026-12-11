@extends('layouts.admin')
@section('title', 'Kelola joki')
@section('crumb', 'Pesanan joki')

@section('content')
@php
  $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
  $active = $counts->only(['paid', 'processing'])->sum();
@endphp

<section class="a-hero">
  <div>
    <span class="badge-live"><i></i>{{ $active }} pesanan perlu dikerjakan</span>
    <h1>Kelola pesanan joki</h1>
    <p>Pantau pembayaran, perbarui progres, dan beri kabar ke pembeli dari satu tempat.</p>
  </div>
  <div class="acts">
    <a class="btn-n btn-sun" href="{{ route('admin.joki.index', ['status' => 'paid']) }}">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M13 2 3 14h9l-1 8 10-12h-9l1-8z"/></svg>Sudah dibayar
    </a>
  </div>
</section>

<nav class="a-filter" aria-label="Filter status">
  <a href="{{ route('admin.joki.index') }}" class="{{ ! $filter ? 'on' : '' }}" @if (! $filter) aria-current="page" @endif>Semua <b>{{ $counts->sum() }}</b></a>
  @foreach (\App\Models\JokiOrder::STATUS_LABELS as $k => $label)
    <a href="{{ route('admin.joki.index', ['status' => $k]) }}" class="{{ $filter === $k ? 'on' : '' }}" @if ($filter === $k) aria-current="page" @endif>{{ $label }} <b>{{ $counts[$k] ?? 0 }}</b></a>
  @endforeach
</nav>

@forelse ($orders as $o)
  @php $canWork = in_array($o->status, ['paid', 'processing'], true); @endphp
  <article class="a-order">
    <header class="a-order-h">
      <span class="a-oid" title="ID pesanan">#{{ $o->id }}</span>
      <span class="mono">{{ $o->order_code }}</span>
      <span class="a-chip st st-{{ $o->status }}">{{ $o->statusLabel() }}</span>
      <span class="a-price">{{ $rp($o->amount) }}</span>
    </header>

    <div class="a-order-b">
      <dl class="a-kv">
        <div><dt>Pembeli</dt><dd>{{ $o->user?->username }} <span style="color:var(--muted);font-weight:600">({{ $o->user?->email }})</span></dd></div>
        <div><dt>Login via</dt><dd>{{ $o->login_via }}</dd></div>
        <div><dt>Paket</dt><dd>{{ $o->package_name }}</dd></div>
        <div><dt>ID &amp; nickname</dt><dd>{{ $o->game_identity }}</dd></div>
        <div><dt>WhatsApp</dt><dd><a href="https://wa.me/{{ $o->whatsapp }}" target="_blank" rel="noopener">+{{ $o->whatsapp }}</a></dd></div>
        <div><dt>Hero</dt><dd>{{ implode(', ', $o->hero_requests) }}</dd></div>
        <div><dt>Bayar</dt><dd>{{ $o->latestPayment?->payment_type ?: '–' }} / {{ $o->latestPayment?->transaction_status ?: '–' }}</dd></div>
        @if ($o->note)<div><dt>Catatan</dt><dd>{{ $o->note }}</dd></div>@endif
      </dl>

      @if ($o->status === 'processing')
        <div style="margin-top:14px;font-weight:800;font-size:.9rem">Progres {{ $o->progress }}%</div>
        <div class="a-prog" role="progressbar" aria-valuenow="{{ $o->progress }}" aria-valuemin="0" aria-valuemax="100" aria-label="Progres pesanan"><i style="width:{{ $o->progress }}%"></i></div>
      @endif

      @if ($o->account && $canWork)
        <div class="a-cred mono">
          <span class="tag">Akun</span>
          <span>Login: {{ $o->account->account_login }}</span>
          <span>Password: {{ $o->account->account_password }}</span>
        </div>
      @endif

      @if ($canWork)
        <form method="POST" action="{{ route('admin.joki.update', $o) }}" class="a-work">
          @csrf @method('PATCH')
          <div>
            <label class="a-label" for="st-{{ $o->id }}">Status</label>
            <select class="a-select" id="st-{{ $o->id }}" name="status" style="width:100%">
              <option value="processing" @selected($o->status === 'processing')>Sedang dikerjakan</option>
              <option value="completed">Selesai</option>
              <option value="cancelled">Batalkan</option>
            </select>
          </div>
          <div>
            <label class="a-label" for="pg-{{ $o->id }}">Progres %</label>
            <input class="a-input" id="pg-{{ $o->id }}" type="number" name="progress" min="0" max="100" value="{{ $o->progress }}">
          </div>
          <div class="wide">
            <label class="a-label" for="msg-{{ $o->id }}">Pesan untuk pembeli (opsional)</label>
            <input class="a-input" id="msg-{{ $o->id }}" name="message" maxlength="200" placeholder="Mis. sudah masuk Epic III">
          </div>
          <button class="btn-n btn-grape">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>Simpan
          </button>
        </form>
      @endif

      @if ($o->review)
        <div class="a-review">
          <div class="row">
            <strong>Ulasan</strong>
            @include('joki.partials.stars', ['value' => $o->review->rating])
            <span style="font-weight:800">{{ $o->review->rating }}/5</span>
            <form method="POST" action="{{ route('admin.joki.reviews.destroy', $o->review) }}" onsubmit="return confirm('Hapus ulasan ini?')">
              @csrf @method('DELETE')
              <button class="btn-n btn-sm btn-danger">Hapus ulasan</button>
            </form>
          </div>
          @if ($o->review->comment)<p style="margin:8px 0 0">{{ $o->review->comment }}</p>@endif
        </div>
      @endif
    </div>
  </article>
@empty
  <section class="a-panel"><div class="a-empty" style="padding:56px 20px">Belum ada pesanan{{ $filter ? ' dengan status ini' : '' }}.</div></section>
@endforelse
@endsection
