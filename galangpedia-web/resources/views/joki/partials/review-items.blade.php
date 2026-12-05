@foreach ($reviews as $r)
  <article class="jk-rc" data-id="{{ $r->id }}">
    <div class="jk-rc-head">
      <div class="jk-av" aria-hidden="true">{{ mb_strtoupper(mb_substr($r->user?->username ?? '?', 0, 1)) }}</div>
      <div style="min-width:0">
        <strong class="d-block text-truncate">{{ $r->user?->username ?? 'Pengguna' }}</strong>
        <small style="color:var(--jk-mute)">{{ $r->created_at?->timezone('Asia/Jakarta')->locale('id')->diffForHumans() }}</small>
      </div>
    </div>
    @include('joki.partials.stars', ['value' => $r->rating])
    @if ($r->order?->package_name)<div class="jk-rev-pkg">{{ $r->order->package_name }}</div>@endif
    @if ($r->comment)<p class="jk-rc-text">{{ $r->comment }}</p>@endif
  </article>
@endforeach
