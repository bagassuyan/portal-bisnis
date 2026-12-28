<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreStartupRequest;
use App\Http\Requests\Admin\UpdateStartupRequest;
use App\Models\Startup;
use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class StartupController extends Controller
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
            return redirect()->route('admin.startups.index')->withErrors($validator);
        }

        $q = trim((string) ($validator->validated()['q'] ?? ''));

        $items = Startup::query()
            ->with('studyProgram')
            ->when($q !== '', fn (Builder $query) => $query->where(fn (Builder $sub) => $sub
                ->where('name', 'like', "%{$q}%")
                ->orWhere('slug', 'like', "%{$q}%")
                ->orWhere('founder_name', 'like', "%{$q}%")
                ->orWhere('stage', 'like', "%{$q}%")))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.startups.index', [
            'items' => $items,
            'q' => $q,
        ]);
    }

    public function create(): View
    {
        return view('admin.startups.create', [
            'startup' => new Startup(['is_published' => true, 'featured' => false]),
            'studyPrograms' => $this->studyPrograms(),
            'stages' => config('dummy.startup_stages', []),
        ]);
    }

    public function store(StoreStartupRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $logo = $request->file('logo');
        unset($data['logo']);

        if ($logo) {
            $data['logo'] = $logo->store('startups');
        }

        Startup::create($data);

        return redirect()->route('admin.startups.index')
            ->with('status', 'Startup berhasil ditambahkan.');
    }

    public function show(Startup $startup): View
    {
        $startup->load(['studyProgram', 'products']);

        return view('admin.startups.show', [
            'startup' => $startup,
        ]);
    }

    public function edit(Startup $startup): View
    {
        return view('admin.startups.edit', [
            'startup' => $startup,
            'studyPrograms' => $this->studyPrograms(),
            'stages' => config('dummy.startup_stages', []),
        ]);
    }

    public function update(UpdateStartupRequest $request, Startup $startup): RedirectResponse
    {
        $data = $request->validated();
        $logo = $request->file('logo');
        unset($data['logo']);

        if ($logo) {
            $data['logo'] = $logo->store('startups');
        }

        $oldLogo = $startup->logo;
        $startup->update($data);

        if (isset($data['logo']) && filled($oldLogo)) {
            Storage::disk()->delete($oldLogo);
        }

        return redirect()->route('admin.startups.index')
            ->with('status', 'Startup berhasil diperbarui.');
    }

    public function destroy(Startup $startup): RedirectResponse
    {
        $imagePaths = $startup->products()->pluck('image')->filter()->values()->all();
        if (filled($startup->logo)) {
            $imagePaths[] = $startup->logo;
        }

        $startup->delete();

        foreach ($imagePaths as $path) {
            Storage::disk()->delete($path);
        }

        return redirect()->route('admin.startups.index')
            ->with('status', 'Startup berhasil dihapus.');
    }

    private function studyPrograms(): Collection
    {
        return StudyProgram::query()->orderBy('name')->get();
    }
}
