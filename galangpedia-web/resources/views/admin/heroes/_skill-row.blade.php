@php $s = $s ?? []; @endphp
<div class="a-row-card" data-row="skill">
  <div class="a-form-grid">
    <div class="a-field c3">
      <label class="a-label">Slot</label>
      <select class="a-select" name="skills[{{ $i }}][slot]">
        @foreach ($slots as $sl)<option value="{{ $sl }}" @selected(($s['slot'] ?? '') === $sl)>{{ $sl }}</option>@endforeach
      </select>
    </div>
    <div class="a-field c5">
      <label class="a-label">Nama skill</label>
      <input class="a-input" name="skills[{{ $i }}][name]" maxlength="100" value="{{ $s['name'] ?? '' }}" required>
    </div>
    <div class="a-field c2">
      <label class="a-label">Cooldown (detik)</label>
      <input class="a-input" name="skills[{{ $i }}][cooldown]" maxlength="50" value="{{ $s['cooldown'] ?? '' }}" placeholder="7 atau 7/6/5">
    </div>
    <div class="a-field c2">
      <label class="a-label">Mana / energi</label>
      <input class="a-input" name="skills[{{ $i }}][mana_cost]" maxlength="50" value="{{ $s['mana_cost'] ?? '' }}" placeholder="45">
    </div>
    <div class="a-field c12">
      <label class="a-label">Deskripsi</label>
      <textarea class="a-input" name="skills[{{ $i }}][description]" rows="3" maxlength="4000" required>{{ $s['description'] ?? '' }}</textarea>
    </div>
    <div class="a-field c8">
      <label class="a-label">Ikon skill <span style="font-weight:600;color:var(--muted)">(PNG/JPG/WEBP, maks. 1 MB)</span></label>
      <div class="a-skill-file">
        <span class="a-prev sm"><img data-preview src="{{ ! empty($s['icon_url']) ? asset($s['icon_url']) : '' }}" alt=""
             style="{{ empty($s['icon_url']) ? 'visibility:hidden' : '' }}" onerror="this.style.visibility='hidden'"></span>
        <input type="file" class="a-file" name="skills[{{ $i }}][icon]" accept="image/png,image/jpeg,image/webp" data-file>
      </div>
      <input type="hidden" name="skills[{{ $i }}][icon_url]" value="{{ $s['icon_url'] ?? '' }}">
    </div>
    <div class="c4 a-row-tools">
      <button type="button" class="btn-n btn-sm btn-danger" data-remove>
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>Hapus skill
      </button>
    </div>
  </div>
</div>
