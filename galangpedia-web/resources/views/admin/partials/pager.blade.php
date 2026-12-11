{{-- Navigasi halaman sederhana untuk paginator. Pakai: @include('admin.partials.pager', ['p' => $users, 'frag' => 'pengguna']) --}}
@if ($p->hasPages())
  <nav class="a-pager" aria-label="Navigasi halaman">
    <span class="info">Hal. {{ $p->currentPage() }} dari {{ $p->lastPage() }} · {{ $p->firstItem() }}–{{ $p->lastItem() }} dari {{ $p->total() }}</span>
    <a class="btn-n btn-sm" href="{{ $p->previousPageUrl() ? $p->previousPageUrl().(isset($frag) ? '#'.$frag : '') : '#' }}" @if ($p->onFirstPage()) aria-disabled="true" tabindex="-1" @endif>
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>Sebelumnya
    </a>
    <a class="btn-n btn-sm btn-sun" href="{{ $p->nextPageUrl() ? $p->nextPageUrl().(isset($frag) ? '#'.$frag : '') : '#' }}" @unless ($p->hasMorePages()) aria-disabled="true" tabindex="-1" @endunless>
      Berikutnya<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
    </a>
  </nav>
@endif
