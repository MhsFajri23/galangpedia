{{-- Bintang pecahan (mis. 4,3): $value = 0..5. Isi bintang dipotong lewat CSS variabel --v. --}}
@php
  $v = max(0, min(5, (float) $value));
  $label = rtrim(rtrim(number_format($v, 1, ',', '.'), '0'), ',');
@endphp
<span class="jk-stars" style="--v:{{ round($v / 5 * 100, 1) }}%" role="img" aria-label="{{ $label }} dari 5 bintang">★★★★★</span>
