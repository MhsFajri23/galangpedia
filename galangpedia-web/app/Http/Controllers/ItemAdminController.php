<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Services\DraftSync;
use App\Support\ImageUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Panel admin: kelola item untuk tab Build Item, build rekomendasi, dan build buatan pengguna. */
class ItemAdminController extends Controller
{
    /** Kategori yang dikenali service Python (tab Build Item). Item bisa masuk lebih dari satu: "Attack/Magic". */
    public const CATEGORIES = ['Attack', 'Magic', 'Defense', 'Movement', 'Jungling', 'Roaming'];

    private const IMG_DIR = 'img/items/uploads';

    public function __construct(private DraftSync $sync)
    {
    }

    public function index(Request $request): View
    {
        $q   = trim((string) $request->query('q', ''));
        $cat = $request->query('category');

        $items = Item::query()
            ->when($q !== '', fn ($x) => $x->where('name', 'like', '%' . addcslashes($q, '%_\\') . '%'))
            ->when(in_array($cat, self::CATEGORIES, true), fn ($x) => $x->where('category', 'like', '%' . $cat . '%'))
            ->orderBy('category')->orderBy('name')
            ->paginate(25)
            ->withQueryString();

        return view('admin.items.index', [
            'items' => $items, 'q' => $q, 'cat' => $cat, 'categories' => self::CATEGORIES, 'total' => Item::count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.items.form', ['item' => new Item(), 'categories' => self::CATEGORIES, 'selected' => [], 'usage' => null]);
    }

    public function edit(Item $item): View
    {
        $selected = array_values(array_filter(self::CATEGORIES, fn ($c) => in_array($c, array_map('trim', explode('/', (string) $item->category)), true)));

        return view('admin.items.form', [
            'item' => $item, 'categories' => self::CATEGORIES, 'selected' => $selected, 'usage' => $this->usage($item->id),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $item = new Item();
        $this->fill($item, $this->validated($request, null), $request);

        $warn = $this->sync->refresh();

        return redirect()->route('admin.items.edit', $item)
            ->with('status', 'Item "' . $item->name . '" ditambahkan.')->with('warning', $warn);
    }

    public function update(Request $request, Item $item): RedirectResponse
    {
        $this->fill($item, $this->validated($request, $item), $request);

        $warn = $this->sync->refresh();

        return redirect()->route('admin.items.edit', $item)
            ->with('status', 'Item "' . $item->name . '" diperbarui.')->with('warning', $warn);
    }

    public function destroy(Item $item): RedirectResponse
    {
        $name  = $item->name;
        $image = $item->image_url;

        DB::transaction(function () use ($item) {
            $id = (int) $item->id;

            // build rekomendasi: kosongkan slot yang memakai item ini
            for ($i = 1; $i <= 6; $i++) {
                DB::table('recommended_builds')->where("item_{$i}_id", $id)->update(["item_{$i}_id" => null]);
            }

            // build pengguna (kolom JSON berisi daftar id item): cabut id ini; build yang jadi kosong dihapus
            foreach (DB::table('user_builds')->where('items', 'like', '%' . $id . '%')->get(['id', 'items']) as $b) {
                $ids = json_decode($b->items, true);
                if (! is_array($ids) || ! in_array($id, array_map('intval', $ids), true)) {
                    continue;
                }
                $left = array_values(array_filter($ids, fn ($x) => (int) $x !== $id));
                if ($left) {
                    DB::table('user_builds')->where('id', $b->id)->update(['items' => json_encode($left)]);
                } else {
                    DB::table('build_votes')->where('build_id', $b->id)->delete();
                    DB::table('user_builds')->where('id', $b->id)->delete();
                }
            }

            $item->delete();
        });

        ImageUpload::deleteUploaded($image, self::IMG_DIR);
        $warn = $this->sync->refresh();

        return redirect()->route('admin.items.index')
            ->with('status', 'Item "' . $name . '" dihapus dan dicabut dari build yang memakainya.')->with('warning', $warn);
    }

    // ------------------------------------------------------------------

    private function usage(int $id): array
    {
        $rec = 0;
        for ($i = 1; $i <= 6; $i++) {
            $rec += DB::table('recommended_builds')->where("item_{$i}_id", $id)->count();
        }
        $user = DB::table('user_builds')->where('items', 'like', '%' . $id . '%')->get(['items'])
            ->filter(fn ($b) => in_array($id, array_map('intval', (array) json_decode($b->items, true)), true))->count();

        return ['recommended' => $rec, 'user' => $user];
    }

    private function validated(Request $request, ?Item $item): array
    {
        return $request->validate([
            'name'                => ['required', 'string', 'max:100', Rule::unique('items', 'name')->ignore($item?->id)],
            'categories'          => ['required', 'array', 'min:1'],
            'categories.*'        => [Rule::in(self::CATEGORIES)],
            'price'               => ['required', 'integer', 'between:0,99999'],
            'stats_description'   => ['required', 'string', 'max:1000'],
            'passive_name'        => ['nullable', 'string', 'max:100'],
            'passive_description' => ['nullable', 'string', 'max:2000'],
            'image'               => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp', 'max:1024'],
        ], [
            'name.required'              => 'Nama item wajib diisi.',
            'name.unique'                => 'Nama item ini sudah dipakai.',
            'categories.required'        => 'Pilih minimal satu kategori.',
            'price.required'             => 'Harga wajib diisi.',
            'stats_description.required' => 'Statistik item wajib diisi (pisahkan dengan koma).',
            'image.mimes'                => 'Gambar item harus PNG, JPG, atau WEBP.',
            'image.max'                  => 'Gambar item maksimal 1 MB.',
        ]);
    }

    private function fill(Item $item, array $d, Request $request): void
    {
        $oldImage = $item->image_url;

        $item->name              = trim($d['name']);
        $item->category          = implode('/', array_values(array_intersect(self::CATEGORIES, $d['categories'])));
        $item->price             = (int) $d['price'];
        $item->stats_description = trim($d['stats_description']);
        $item->passive_name      = $d['passive_name'] ?? null;
        $item->passive_description = $d['passive_description'] ?? null;

        if ($request->hasFile('image')) {
            $item->image_url = ImageUpload::store($request->file('image'), self::IMG_DIR, $item->name);
        }
        $item->save();

        if ($oldImage && $oldImage !== $item->image_url) {
            ImageUpload::deleteUploaded($oldImage, self::IMG_DIR);
        }
    }
}
