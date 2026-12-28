<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreSiteSettingRequest;
use App\Http\Requests\Admin\UpdateSiteSettingRequest;
use App\Models\SiteSetting;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class SiteSettingController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $validator = Validator::make($request->query(), [
            'q' => ['nullable', 'string', 'max:100'],
            'page' => ['nullable', 'integer', 'min:1'],
        ], [
            'q.max' => 'Kata kunci pencarian maksimal 100 karakter.',
            'page.min' => 'Nomor halaman minimal 1.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('admin.settings.index')->withErrors($validator);
        }

        $q = trim((string) ($validator->validated()['q'] ?? ''));

        $items = SiteSetting::query()
            ->when($q !== '', fn (Builder $query) => $query->where(fn (Builder $sub) => $sub
                ->where('key', 'like', "%{$q}%")
                ->orWhere('group', 'like', "%{$q}%")
                ->orWhere('value', 'like', "%{$q}%")))
            ->orderBy('group')
            ->orderBy('key')
            ->paginate(10)
            ->withQueryString();

        return view('admin.settings.index', [
            'items' => $items,
            'q' => $q,
            'groups' => SiteSetting::query()->distinct()->orderBy('group')->pluck('group'),
        ]);
    }

    public function create(): View
    {
        return view('admin.settings.create', [
            'setting' => new SiteSetting(['group' => 'site']),
            'groups' => SiteSetting::query()->distinct()->orderBy('group')->pluck('group'),
        ]);
    }

    public function store(StoreSiteSettingRequest $request): RedirectResponse
    {
        SiteSetting::create($request->validated());

        return redirect()->route('admin.settings.index')
            ->with('status', 'Pengaturan situs berhasil ditambahkan.');
    }

    public function show(SiteSetting $siteSetting): View
    {
        return view('admin.settings.show', [
            'setting' => $siteSetting,
        ]);
    }

    public function edit(SiteSetting $siteSetting): View
    {
        return view('admin.settings.edit', [
            'setting' => $siteSetting,
            'groups' => SiteSetting::query()->distinct()->orderBy('group')->pluck('group'),
        ]);
    }

    public function update(UpdateSiteSettingRequest $request, SiteSetting $siteSetting): RedirectResponse
    {
        $siteSetting->update($request->validated());

        return redirect()->route('admin.settings.index')
            ->with('status', 'Pengaturan situs berhasil diperbarui.');
    }

    public function destroy(SiteSetting $siteSetting): RedirectResponse
    {
        $siteSetting->delete();

        return redirect()->route('admin.settings.index')
            ->with('status', 'Pengaturan situs berhasil dihapus.');
    }
}
