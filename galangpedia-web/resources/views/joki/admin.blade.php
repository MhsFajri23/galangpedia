@extends('layouts.joki')
@section('title', 'Kelola joki')

@section('content')
@php $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.'); @endphp

<h1 class="h3 fw-bold mb-3">Kelola pesanan joki</h1>

<div class="jk-filter">
  <button type="button" class="{{ ! $filter ? 'on' : '' }}" onclick="location='{{ route('admin.joki.index') }}'">Semua ({{ $counts->sum() }})</button>
  @foreach (\App\Models\JokiOrder::STATUS_LABELS as $k => $label)
    <button type="button" class="{{ $filter === $k ? 'on' : '' }}" onclick="location='{{ route('admin.joki.index', ['status' => $k]) }}'">{{ $label }} ({{ $counts[$k] ?? 0 }})</button>
  @endforeach
</div>

@forelse ($orders as $o)
  @php $canWork = in_array($o->status, ['paid', 'processing'], true); @endphp
  <section class="jk-panel">
    <div class="jk-head">
      <div class="jk-num jk-mono" style="font-size:13px;padding:0 10px">{{ $o->id }}</div>
      <div class="t d-flex flex-wrap align-items-center gap-2 w-100">
        <span class="jk-mono">{{ $o->order_code }}</span>
        <span class="jk-st st-{{ $o->status }}">{{ $o->statusLabel() }}</span>
        <span class="ms-auto" style="color:var(--jk-price)">{{ $rp($o->amount) }}</span>
      </div>
    </div>
    <div class="jk-body">
      <div class="row g-3">
        <div class="col-md-6">
          <div class="jk-row"><span class="k">Pembeli</span><span class="v">{{ $o->user?->username }} ({{ $o->user?->email }})</span></div>
          <div class="jk-row"><span class="k">Paket</span><span class="v">{{ $o->package_name }}</span></div>
          <div class="jk-row"><span class="k">WhatsApp</span><span class="v"><a href="https://wa.me/{{ $o->whatsapp }}" target="_blank" rel="noopener">+{{ $o->whatsapp }}</a></span></div>
          <div class="jk-row"><span class="k">Bayar</span><span class="v">{{ $o->latestPayment?->payment_type ?: '–' }} / {{ $o->latestPayment?->transaction_status ?: '–' }}</span></div>
        </div>
        <div class="col-md-6">
          <div class="jk-row"><span class="k">Login via</span><span class="v">{{ $o->login_via }}</span></div>
          <div class="jk-row"><span class="k">ID &amp; nickname</span><span class="v">{{ $o->game_identity }}</span></div>
          <div class="jk-row"><span class="k">Hero</span><span class="v">{{ implode(', ', $o->hero_requests) }}</span></div>
          @if ($o->note)<div class="jk-row"><span class="k">Catatan</span><span class="v">{{ $o->note }}</span></div>@endif
        </div>
      </div>

      @if ($o->account && $canWork)
        <div class="jk-cred jk-mono">Login: {{ $o->account->account_login }} &nbsp;|&nbsp; Password: {{ $o->account->account_password }}</div>
      @endif

      @if ($canWork)
        <form method="POST" action="{{ route('admin.joki.update', $o) }}" class="d-flex flex-wrap align-items-end gap-2 mt-3">
          @csrf @method('PATCH')
          <div>
            <label class="jk-l" style="font-size:13px">Status</label>
            <select class="jk-sel" name="status">
              <option value="processing" @selected($o->status === 'processing')>Sedang dikerjakan</option>
              <option value="completed">Selesai</option>
              <option value="cancelled">Batalkan</option>
            </select>
          </div>
          <div style="width:110px">
            <label class="jk-l" style="font-size:13px">Progres %</label>
            <input class="jk-in" type="number" name="progress" min="0" max="100" value="{{ $o->progress }}">
          </div>
          <div class="flex-grow-1" style="min-width:180px">
            <label class="jk-l" style="font-size:13px">Pesan untuk pembeli (opsional)</label>
            <input class="jk-in" name="message" maxlength="200" placeholder="Mis. sudah masuk Epic III">
          </div>
          <button class="jk-btn" style="padding:10px 20px;font-size:15px">Simpan</button>
        </form>
      @endif
      @if ($o->review)
        <div class="jk-cred">
          <div class="d-flex flex-wrap align-items-center gap-2">
            <strong>Ulasan:</strong> @include('joki.partials.stars', ['value' => $o->review->rating]) <span>{{ $o->review->rating }}/5</span>
            <form method="POST" action="{{ route('admin.joki.reviews.destroy', $o->review) }}" class="ms-auto m-0"
                  onsubmit="return confirm('Hapus ulasan ini?')">@csrf @method('DELETE')
              <button class="jk-btn jk-btn-danger" style="padding:3px 12px;font-size:14px">Hapus</button>
            </form>
          </div>
          @if ($o->review->comment)<div class="mt-1">{{ $o->review->comment }}</div>@endif
        </div>
      @endif
    </div>
  </section>
@empty
  <div class="jk-panel"><div class="jk-body text-center py-5">Belum ada pesanan.</div></div>
@endforelse
@endsection
