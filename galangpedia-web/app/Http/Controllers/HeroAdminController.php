<?php

namespace App\Http\Controllers;

use App\Models\Hero;
use App\Models\HeroTrait;
use App\Models\Item;
use App\Services\DraftSync;
use App\Support\ImageUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Panel admin: tambah / ubah / hapus hero beserta atribut draft, skill, dan build rekomendasi. */
class HeroAdminController extends Controller
{
    /** Nilai role harus salah satu ini: mesin draft (Python) mengenalinya lewat ROLE_DUR. */
    public const ROLES = ['Tank', 'Fighter', 'Assassin', 'Mage', 'Marksman', 'Support'];

    /** Teks lane mengandung kata kunci yang dibaca mesin draft: gold, exp, mid, jung, roam. */
    public const LANES = ['Gold Lane', 'EXP Lane', 'Mid Lane', 'Jungler', 'Roam'];

    public const SLOTS = ['Passive', 'Skill 1', 'Skill 2', 'Skill 3', 'Ultimate'];

    private const IMG_HERO  = 'img/heroes/uploads';
    private const IMG_SKILL = 'img/skills/uploads';
    private const MAX_SKILLS = 12;
    private const MAX_BUILDS = 5;

    public function __construct(private DraftSync $sync)
    {
    }

    public function index(Request $request): View
    {
        $q    = trim((string) $request->query('q', ''));
        $role = $request->query('role');

        $heroes = Hero::query()
            ->withCount('skills')
            ->with('traits')
            ->when($q !== '', fn ($x) => $x->where('name', 'like', '%' . addcslashes($q, '%_\\') . '%'))
            ->when(in_array($role, self::ROLES, true), fn ($x) => $x->where('role', $role))
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.heroes.index', [
            'heroes' => $heroes,
            'q'      => $q,
            'role'   => $role,
            'roles'  => self::ROLES,
            'total'  => Hero::count(),
        ]);
    }

    public function create(): View
    {
        $hero = new Hero();

        return $this->form($hero, [
            'traits' => ['damage_type' => 'P', 'anti_tank' => 0, 'cc' => 0, 'burst' => 0, 'sustain' => 0, 'mobility' => 1],
            'skills' => [
                ['slot' => 'Passive'], ['slot' => 'Skill 1'], ['slot' => 'Skill 2'], ['slot' => 'Ultimate'],
            ],
            'builds' => [],
            'lanes'  => [],
        ]);
    }

    public function edit(Hero $hero): View
    {
        $t = $hero->traits;

        $skills = DB::table('skills')->where('hero_id', $hero->id)->orderBy('id')->get()->map(fn ($s) => [
            'slot' => $s->skill_slot, 'name' => $s->name, 'cooldown' => $s->cooldown, 'mana_cost' => $s->mana_cost,
            'description' => $s->description, 'icon_url' => $s->icon_url,
        ])->all();

        $builds = DB::table('recommended_builds')->where('hero_id', $hero->id)->orderBy('id')->get()->map(fn ($b) => [
            'name'  => $b->build_name,
            'items' => [$b->item_1_id, $b->item_2_id, $b->item_3_id, $b->item_4_id, $b->item_5_id, $b->item_6_id],
        ])->all();

        $lanes = array_values(array_filter(self::LANES, fn ($l) => str_contains(
            mb_strtolower((string) $hero->lane), mb_strtolower($l)
        )));

        return $this->form($hero, [
            'traits' => [
                'damage_type' => $t->damage_type ?? 'P', 'anti_tank' => $t->anti_tank ?? 0, 'cc' => $t->cc ?? 0,
                'burst' => $t->burst ?? 0, 'sustain' => $t->sustain ?? 0, 'mobility' => $t->mobility ?? 1,
            ],
            'skills' => $skills,
            'builds' => $builds,
            'lanes'  => $lanes,
            'impact' => [
                'favorites' => DB::table('favorite_heroes')->where('hero_id', $hero->id)->count(),
                'builds'    => DB::table('user_builds')->where('hero_id', $hero->id)->count(),
                'winrates'  => DB::table('winrate_logs')->where('hero_id', $hero->id)->count(),
                'comments'  => DB::table('hero_comments')->where('hero_id', $hero->id)->count(),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, null);
        $hero = new Hero();

        DB::transaction(fn () => $this->persist($hero, $data, $request));

        $warn = $this->sync->refresh();

        return redirect()->route('admin.heroes.edit', $hero)
            ->with('status', 'Hero "' . $hero->name . '" ditambahkan.')
            ->with('warning', $warn);
    }

    public function update(Request $request, Hero $hero): RedirectResponse
    {
        $data = $this->validated($request, $hero);

        DB::transaction(fn () => $this->persist($hero, $data, $request));

        $warn = $this->sync->refresh();

        return redirect()->route('admin.heroes.edit', $hero)
            ->with('status', 'Hero "' . $hero->name . '" diperbarui.')
            ->with('warning', $warn);
    }

    public function destroy(Hero $hero): RedirectResponse
    {
        $name  = $hero->name;
        $image = $hero->image_url;
        $icons = DB::table('skills')->where('hero_id', $hero->id)->pluck('icon_url')->filter()->all();

        DB::transaction(function () use ($hero) {
            $id = $hero->id;

            // build milik pengguna untuk hero ini (beserta vote-nya)
            $buildIds = DB::table('user_builds')->where('hero_id', $id)->pluck('id');
            if ($buildIds->isNotEmpty()) {
                DB::table('build_votes')->whereIn('build_id', $buildIds)->delete();
            }
            DB::table('user_builds')->where('hero_id', $id)->delete();

            foreach (['skills', 'recommended_builds', 'hero_comments', 'hero_patch_history', 'favorite_heroes', 'winrate_logs', 'hero_traits'] as $table) {
                if (Schema::hasTable($table)) {
                    DB::table($table)->where('hero_id', $id)->delete();
                }
            }

            if (Schema::hasTable('user_profiles')) {
                DB::table('user_profiles')->where('featured_hero_id', $id)->update(['featured_hero_id' => null]);
            }

            $hero->delete();
        });

        ImageUpload::deleteUploaded($image, self::IMG_HERO);
        foreach ($icons as $icon) {
            ImageUpload::deleteUploaded($icon, self::IMG_SKILL);
        }

        $warn = $this->sync->refresh();

        return redirect()->route('admin.heroes.index')
            ->with('status', 'Hero "' . $name . '" dihapus beserta data terkaitnya.')
            ->with('warning', $warn);
    }

    /** Tombol manual "Segarkan data draft". */
    public function sync(): RedirectResponse
    {
        $warn = $this->sync->refresh();

        return back()->with('status', $warn ? 'Cache Laravel dibersihkan.' : 'Data draft berhasil disegarkan.')->with('warning', $warn);
    }

    // ------------------------------------------------------------------

    private function form(Hero $hero, array $extra): View
    {
        return view('admin.heroes.form', $extra + [
            'hero'        => $hero,
            'roles'       => self::ROLES,
            'laneOptions' => self::LANES,
            'slots'       => $this->slots(),
            'items'       => Item::orderBy('category')->orderBy('name')->get(['id', 'name', 'category']),
            'specialties' => $this->specialtySuggestions(),
            'impact'      => $extra['impact'] ?? null,
        ]);
    }

    /** Passive, Skill 1.. Ultimate beserta varian "(Bentuk 2)" untuk hero yang bisa berubah bentuk. */
    private function slots(): array
    {
        return collect(self::SLOTS)->flatMap(fn ($s) => [$s, $s . ' (Bentuk 2)'])->all();
    }

    private function specialtySuggestions(): array
    {
        return Hero::query()->whereNotNull('specialty')->pluck('specialty')
            ->flatMap(fn ($s) => array_map('trim', explode('/', $s)))
            ->filter()->unique()->sort()->values()->all();
    }

    private function validated(Request $request, ?Hero $hero): array
    {
        $img = ['nullable', 'file', 'mimes:png,jpg,jpeg,webp'];

        $v = Validator::make($request->all(), [
            'name'           => ['required', 'string', 'max:50', "regex:/^[\\p{L}\\p{N} .'\\-]+$/u", Rule::unique('heroes', 'name')->ignore($hero?->id)],
            'role'           => ['required', Rule::in(self::ROLES)],
            'specialty'      => ['nullable', 'string', 'max:50'],
            'lanes'          => ['required', 'array', 'min:1'],
            'lanes.*'        => [Rule::in(self::LANES)],
            'hp_base'        => ['required', 'integer', 'between:500,10000'],
            'mana_base'      => ['nullable', 'integer', 'between:0,5000'],
            'movement_speed' => ['nullable', 'integer', 'between:150,500'],
            'image'          => [$hero ? 'nullable' : 'required', 'file', 'mimes:png,jpg,jpeg,webp', 'max:2048'],

            'damage_type'    => ['required', Rule::in(['P', 'M'])],
            'anti_tank'      => ['required', 'integer', 'between:0,3'],
            'cc'             => ['required', 'integer', 'between:0,3'],
            'burst'          => ['required', 'integer', 'between:0,3'],
            'sustain'        => ['required', 'integer', 'between:0,3'],
            'mobility'       => ['required', 'integer', 'between:0,3'],

            'skills'               => ['nullable', 'array', 'max:' . self::MAX_SKILLS],
            'skills.*.slot'        => ['required', Rule::in($this->slots())],
            'skills.*.name'        => ['required', 'string', 'max:100'],
            'skills.*.cooldown'    => ['nullable', 'string', 'max:50'],
            'skills.*.mana_cost'   => ['nullable', 'string', 'max:50'],
            'skills.*.description' => ['required', 'string', 'max:4000'],
            'skills.*.icon'        => [...$img, 'max:1024'],
            'skills.*.icon_url'    => ['nullable', 'string', 'max:255', 'regex:#^img/skills/[A-Za-z0-9_\\-./ ]+$#'],

            'builds'           => ['nullable', 'array', 'max:' . self::MAX_BUILDS],
            'builds.*.name'    => ['required', 'string', 'max:100'],
            'builds.*.items'   => ['required', 'array', 'max:6'],
            'builds.*.items.*' => ['nullable', 'integer', 'exists:items,id'],
        ], [
            'name.required'       => 'Nama hero wajib diisi.',
            'name.unique'         => 'Nama hero ini sudah dipakai.',
            'name.regex'          => 'Nama hero hanya boleh huruf, angka, spasi, titik, apostrof, dan strip.',
            'lanes.required'      => 'Pilih minimal satu lane.',
            'hp_base.required'    => 'HP dasar wajib diisi.',
            'hp_base.between'     => 'HP dasar harus antara 500 dan 10.000.',
            'image.required'      => 'Gambar hero wajib diunggah untuk hero baru.',
            'image.mimes'         => 'Gambar hero harus PNG, JPG, atau WEBP.',
            'image.max'           => 'Gambar hero maksimal 2 MB.',
            'skills.*.icon.mimes' => 'Ikon skill harus PNG, JPG, atau WEBP.',
            'skills.*.icon.max'   => 'Ikon skill maksimal 1 MB.',
            'skills.*.name.required'        => 'Nama skill #:position wajib diisi.',
            'skills.*.description.required' => 'Deskripsi skill #:position wajib diisi.',
            'skills.*.icon_url.regex'       => 'Alamat ikon skill tidak valid.',
            'builds.*.name.required'        => 'Nama build #:position wajib diisi.',
        ]);

        $v->after(function ($v) use ($request) {
            foreach ((array) $request->input('builds', []) as $i => $b) {
                if (! array_filter((array) ($b['items'] ?? []))) {
                    $v->errors()->add("builds.$i.items", 'Build "' . ($b['name'] ?? '#' . ($i + 1)) . '" harus punya minimal 1 item.');
                }
            }
        });

        return $v->validate();
    }

    private function persist(Hero $hero, array $d, Request $request): void
    {
        $oldImage = $hero->image_url;

        $hero->name           = trim($d['name']);
        $hero->role           = $d['role'];
        $hero->specialty      = $this->cleanSpecialty($d['specialty'] ?? null);
        $hero->lane           = implode('/', array_values(array_intersect(self::LANES, $d['lanes'])));
        $hero->hp_base        = (int) $d['hp_base'];
        $hero->mana_base      = isset($d['mana_base']) ? (int) $d['mana_base'] : null;
        $hero->movement_speed = isset($d['movement_speed']) ? (int) $d['movement_speed'] : null;

        if ($request->hasFile('image')) {
            $hero->image_url = ImageUpload::store($request->file('image'), self::IMG_HERO, $hero->name);
        }
        $hero->save();

        HeroTrait::updateOrCreate(['hero_id' => $hero->id], [
            'damage_type' => $d['damage_type'],
            'anti_tank'   => (int) $d['anti_tank'],
            'cc'          => (int) $d['cc'],
            'burst'       => (int) $d['burst'],
            'sustain'     => (int) $d['sustain'],
            'mobility'    => (int) $d['mobility'],
        ]);

        $this->syncSkills($hero, $d['skills'] ?? [], $request);
        $this->syncBuilds($hero, $d['builds'] ?? []);

        if ($oldImage && $oldImage !== $hero->image_url) {
            ImageUpload::deleteUploaded($oldImage, self::IMG_HERO);
        }
    }

    private function syncSkills(Hero $hero, array $skills, Request $request): void
    {
        $old  = DB::table('skills')->where('hero_id', $hero->id)->pluck('icon_url')->filter()->all();
        $kept = [];

        DB::table('skills')->where('hero_id', $hero->id)->delete();

        // $key = indeks asli dari form (bisa loncat setelah ada baris yang dihapus), dipakai untuk mencari file ikonnya
        foreach ($skills as $key => $s) {
            $icon = $s['icon_url'] ?? null;
            if ($icon && str_contains($icon, '..')) {
                $icon = null;
            }
            if ($request->hasFile("skills.$key.icon")) {
                $icon = ImageUpload::store($request->file("skills.$key.icon"), self::IMG_SKILL, $hero->name . '-' . $s['slot']);
            }
            if ($icon) {
                $kept[] = $icon;
            }

            DB::table('skills')->insert([
                'hero_id'     => $hero->id,
                'skill_slot'  => $s['slot'],
                'name'        => trim($s['name']),
                'cooldown'    => $s['cooldown'] ?? null,
                'mana_cost'   => $s['mana_cost'] ?? null,
                'description' => trim($s['description']),
                'icon_url'    => $icon,
            ]);
        }

        foreach (array_diff($old, $kept) as $path) {
            ImageUpload::deleteUploaded($path, self::IMG_SKILL);
        }
    }

    private function syncBuilds(Hero $hero, array $builds): void
    {
        DB::table('recommended_builds')->where('hero_id', $hero->id)->delete();

        foreach ($builds as $b) {
            $ids = array_slice(array_values(array_map('intval', array_filter((array) $b['items']))), 0, 6);
            $row = ['hero_id' => $hero->id, 'build_name' => trim($b['name'])];
            for ($i = 0; $i < 6; $i++) {
                $row['item_' . ($i + 1) . '_id'] = $ids[$i] ?? null;
            }
            DB::table('recommended_builds')->insert($row);
        }
    }

    /** "burst / charge" => "Burst/Charge" */
    private function cleanSpecialty(?string $text): ?string
    {
        $parts = array_filter(array_map('trim', explode('/', (string) $text)));

        return $parts ? implode('/', $parts) : null;
    }
}
