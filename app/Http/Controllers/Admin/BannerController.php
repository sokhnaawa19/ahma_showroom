<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/**
 * Affiches et images du site (photo d'accueil, promotions, fêtes…).
 */
class BannerController extends Controller
{
    public function index()
    {
        return view('admin.banners', [
            'banners' => Banner::orderBy('placement')->orderBy('position')->orderByDesc('id')->paginate(25),
            'placements' => config('ahma.emplacements'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'placement' => ['required', Rule::in(array_keys(config('ahma.emplacements')))],
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1536'],
            'link' => ['nullable', 'string', 'max:500', 'regex:/^(https?:\/\/|\/)/'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'position' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        $data['image'] = $request->file('photo')->store('affiches', 'uploads');
        $data['position'] = (int) ($data['position'] ?? 0);
        $data['active'] = true;
        unset($data['photo']);

        Banner::create($data);

        return back()->with('succes', 'Affiche ajoutée.');
    }

    public function toggle(Banner $banner)
    {
        $banner->update(['active' => ! $banner->active]);

        return back();
    }

    public function destroy(Banner $banner)
    {
        Storage::disk('uploads')->delete($banner->image);
        $banner->delete();

        return back()->with('succes', 'Affiche supprimée.');
    }
}
