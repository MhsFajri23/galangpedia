@extends('layouts.joki')
@section('title', 'Pesanan ' . $order->order_code)

@push('head')
  @if ($order->isPending() && $midtrans->isConfigured())
    <script src="{{ $midtrans->snapJsUrl() }}" data-client-key="{{ $midtrans->clientKey() }}"></script>
  @endif
@endpush

@section('content')
@php
  $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
  $last = $order->payments->first();
  $wib = fn ($d) => $d?->timezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB';
@endphp

<a href="{{ route('joki.orders') }}" class="jk-pill mb-3 d-inline-block">‹ Semua pesanan</a>

<div class="d-flex flex-wrap align-items-center gap-2 mb-3">
  <h1 class="h3 fw-bold mb-0 jk-mono">{{ $order->order_code }}</h1>
  <span class="jk-st st-{{ $order->status }}" id="statusLabel">{{ $order->statusLabel() }}</span>
</div>

<div class="row g-4">
  <div class="col-lg-7">

    {{-- PEMBAYARAN --}}
    @if ($order->isPending())
      <section class="jk-panel">
        <div class="jk-head"><div class="jk-num">$</div><div class="t">Pembayaran</div></div>
        <div class="jk-body">
          <div class="d-flex flex-wrap align-items-end gap-3 mb-3">
            <div>
              <div style="color:var(--jk-mute)">Total bayar</div>
              <div class="fw-bold" style="font-size:30px;color:var(--jk-price)">{{ $rp($order->amount) }}</div>
            </div>
            @if ($last?->expires_at)
              <div class="ms-auto text-end">
                <div style="color:var(--jk-mute)">Bayar sebelum</div>
                <div class="fw-bold">{{ $wib($last->expires_at) }}</div>
                <div class="jk-mono" id="countdown" data-until="{{ $last->expires_at->toIso8601String() }}"></div>
              </div>
            @endif
          </div>

          <div class="d-flex flex-wrap gap-2">
            <button class="jk-btn" id="payBtn">Bayar sekarang</button>
            <form method="POST" action="{{ route('joki.cancel', $order) }}" class="m-0"
                  onsubmit="return confirm('Batalkan pesanan ini?')">@csrf
              <button class="jk-btn jk-btn-danger">Batalkan</button>
            </form>
          </div>
          <div class="jk-err" id="payErr"></div>

          <div class="jk-info" style="font-style:normal">
            <strong>Mode simulasi (Midtrans Sandbox).</strong> Tidak ada uang sungguhan.<br>
            Kartu: <span class="jk-mono">4811 1111 1111 1114</span>, CVV <span class="jk-mono">123</span>, kedaluwarsa bebas (masa depan), OTP <span class="jk-mono">112</span>.<br>
            Virtual account / QRIS / e-wallet: salin kode bayar lalu selesaikan di
            <a href="https://simulator.sandbox.midtrans.com" target="_blank" rel="noopener" style="text-decoration:underline">simulator.sandbox.midtrans.com</a>,
            kemudian kembali ke halaman ini.
          </div>
        </div>
      </section>
    @elseif ($order->status === 'paid')
      <div class="jk-alert ok">Pembayaran diterima. Penjoki akan segera mulai mengerjakan pesananmu.</div>
    @endif

    {{-- PROGRES --}}
    @if ($order->isPaid())
      <section class="jk-panel">
        <div class="jk-head"><div class="jk-num">%</div><div class="t">Progres pengerjaan</div></div>
        <div class="jk-body">
          <div class="d-flex justify-content-between mb-2"><span>{{ $order->statusLabel() }}</span><strong>{{ $order->progress }}%</strong></div>
          <div class="jk-bar"><i style="width:{{ $order->progress }}%"></i></div>
          @if ($order->status === 'completed')
            <div class="jk-hint mt-2">Selesai pada {{ $wib($order->completed_at) }}. Login akun game kamu sudah dihapus dari sistem. Segera ganti password akun game.</div>
          @endif
        </div>
      </section>
    @endif

    {{-- ULASAN: hanya setelah pesanan selesai --}}
    @if ($order->status === 'completed')
      @php $rv = $order->review; $rate = (int) old('rating', $rv?->rating ?? 0); @endphp
      <section class="jk-panel" id="ulasan">
        <div class="jk-head"><div class="jk-num">★</div><div class="t">{{ $rv ? 'Ulasanmu' : 'Beri ulasan' }}</div></div>
        <div class="jk-body">
          <form method="POST" action="{{ route('joki.review', $order) }}">
            @csrf
            <fieldset class="border-0 p-0 m-0">
              <legend class="jk-l">Seberapa puas kamu dengan jokinya?</legend>
              <div class="jk-rate">
                @for ($i = 5; $i >= 1; $i--)
                  <input type="radio" id="rate{{ $i }}" name="rating" value="{{ $i }}" @checked($rate === $i) required>
                  <label for="rate{{ $i }}" title="{{ $i }} bintang"><span class="visually-hidden">{{ $i }} bintang</span>★</label>
                @endfor
              </div>
              @error('rating')<div class="jk-err">{{ $message }}</div>@enderror
            </fieldset>

            <label class="jk-l mt-3" for="comment">Komentar (opsional)</label>
            <textarea class="jk-in" id="comment" name="comment" rows="3" maxlength="500" placeholder="Ceritakan pengalamanmu: kecepatan, komunikasi, hasil rank…">{{ old('comment', $rv?->comment) }}</textarea>
            @error('comment')<div class="jk-err">{{ $message }}</div>@enderror
            <div class="jk-hint">Tampil publik di halaman Joki Rank bersama username-mu. Kamu bisa memperbaruinya kapan saja.</div>

            <button class="jk-btn mt-3">{{ $rv ? 'Perbarui ulasan' : 'Kirim ulasan' }}</button>
          </form>
        </div>
      </section>
    @endif

    {{-- TIMELINE --}}
    <section class="jk-panel">
      <div class="jk-head"><div class="jk-num">↺</div><div class="t">Riwayat status</div></div>
      <div class="jk-body">
        <ul class="jk-tl">
          @foreach ($order->logs as $log)
            <li><div>{{ $log->message }}</div><small>{{ $wib($log->created_at) }}</small></li>
          @endforeach
        </ul>
      </div>
    </section>
  </div>

  <div class="col-lg-5">
    <section class="jk-panel">
      <div class="jk-head"><div class="jk-num">i</div><div class="t">Detail pesanan</div></div>
      <div class="jk-body">
        <div class="jk-row"><span class="k">Paket</span><span class="v">{{ $order->package_name }}</span></div>
        <div class="jk-row"><span class="k">Harga</span><span class="v">{{ $rp($order->amount) }}</span></div>
        <div class="jk-row"><span class="k">Login via</span><span class="v">{{ $order->login_via }}</span></div>
        <div class="jk-row"><span class="k">ID &amp; nickname</span><span class="v">{{ $order->game_identity }}</span></div>
        <div class="jk-row"><span class="k">Hero request</span><span class="v">{{ implode(', ', $order->hero_requests) }}</span></div>
        <div class="jk-row"><span class="k">WhatsApp</span><span class="v">+{{ $order->whatsapp }}</span></div>
        @if ($order->note)<div class="jk-row"><span class="k">Catatan</span><span class="v">{{ $order->note }}</span></div>@endif
        <div class="jk-row"><span class="k">Dibuat</span><span class="v">{{ $wib($order->created_at) }}</span></div>
      </div>
    </section>

    @if ($order->payments->isNotEmpty())
      <section class="jk-panel">
        <div class="jk-head"><div class="jk-num">#</div><div class="t">Percobaan bayar</div></div>
        <div class="jk-body" style="overflow-x:auto">
          <table class="jk-table">
            <thead><tr><th>ID transaksi</th><th>Metode</th><th>Status</th></tr></thead>
            <tbody>
              @foreach ($order->payments as $p)
                <tr><td class="jk-mono">{{ $p->midtrans_order_id }}</td><td>{{ $p->payment_type ?: '–' }}</td><td>{{ $p->transaction_status }}</td></tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </section>
    @endif
  </div>
</div>
@endsection

@push('scripts')
@if ($order->isPending())
<script>
(() => {
  const csrf = document.querySelector('meta[name=csrf-token]').content;
  const btn = document.getElementById('payBtn'), err = document.getElementById('payErr');
  const post = url => fetch(url, {method: 'POST', headers: {'X-CSRF-TOKEN': csrf, 'Accept': 'application/json'}});

  async function sync() {
    try { await post(@json(route('joki.sync', $order))); } catch (e) {}
    location.reload();
  }

  async function pay() {
    err.textContent = '';
    if (typeof snap === 'undefined') { err.textContent = 'Midtrans belum termuat. Periksa koneksi internet & MIDTRANS_CLIENT_KEY.'; return; }
    btn.disabled = true; btn.textContent = 'Membuka pembayaran…';
    try {
      const res = await post(@json(route('joki.pay', $order)));
      const data = await res.json();
      if (!res.ok) throw new Error(data.message || 'Gagal membuka pembayaran.');
      snap.pay(data.token, {
        onSuccess: sync, onPending: sync, onError: sync, onClose: sync
      });
    } catch (e) {
      err.textContent = e.message;
    }
    btn.disabled = false; btn.textContent = 'Bayar sekarang';
  }
  btn.addEventListener('click', pay);

  // hitung mundur
  const cd = document.getElementById('countdown');
  if (cd) {
    const until = new Date(cd.dataset.until).getTime();
    const tick = () => {
      const s = Math.max(0, Math.floor((until - Date.now()) / 1000));
      cd.textContent = String(Math.floor(s / 60)).padStart(2, '0') + ':' + String(s % 60).padStart(2, '0');
      if (s === 0) location.reload();
    };
    tick(); setInterval(tick, 1000);
  }

  @if (session('autopay'))
    setTimeout(pay, 400);
  @endif
})();
</script>
@endif
@endpush
