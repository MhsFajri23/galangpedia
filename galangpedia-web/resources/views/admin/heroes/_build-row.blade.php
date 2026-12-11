@php $b = $b ?? []; $bi = $b['items'] ?? []; @endphp
<div class="a-row-card" data-row="build">
  <div class="a-form-grid">
    <div class="a-field c9">
      <label class="a-label">Nama build</label>
      <input class="a-input" name="builds[{{ $i }}][name]" maxlength="100" value="{{ $b['name'] ?? '' }}" placeholder="Mis. Build Tank Fisik" required>
    </div>
    <div class="c3 a-row-tools">
      <button type="button" class="btn-n btn-sm btn-danger" data-remove>
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>Hapus build
      </button>
    </div>
    @for ($n = 0; $n < 6; $n++)
      <div class="a-field c4">
        <select class="a-select" name="builds[{{ $i }}][items][]" aria-label="Item {{ $n + 1 }}">
          <option value="">— Item {{ $n + 1 }} —</option>
          @foreach ($items as $it)<option value="{{ $it->id }}" @selected(($bi[$n] ?? null) == $it->id)>{{ $it->name }} ({{ $it->category }})</option>@endforeach
        </select>
      </div>
    @endfor
  </div>
</div>
