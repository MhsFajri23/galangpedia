{{-- Navigasi halaman neobrutalism. Pakai: @include('partials.pager', ['p' => $paginator]) --}}
@if ($p->hasPages())
  <nav class="pl-pager" aria-label="Navigasi halaman">
    <span class="info">Hal. {{ $p->currentPage() }} dari {{ $p->lastPage() }}</span>
    <a class="btn-n btn-sm" href="{{ $p->previousPageUrl() ?? '#' }}" @if ($p->onFirstPage()) aria-disabled="true" tabindex="-1" @endif>
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>Sebelumnya
    </a>
    <a class="btn-n btn-sm btn-sun" href="{{ $p->nextPageUrl() ?? '#' }}" @unless ($p->hasMorePages()) aria-disabled="true" tabindex="-1" @endunless>
      Berikutnya<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
    </a>
  </nav>
@endif
