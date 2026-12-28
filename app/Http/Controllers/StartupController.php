<?php

namespace App\Http\Controllers;

use App\Models\Startup;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StartupController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $stages = array_values(array_unique(array_merge(
            config('dummy.startup_stages', []),
            Startup::query()->published()->distinct()->pluck('stage')->all(),
        )));

        $validator = Validator::make($request->query(), [
            'q' => ['nullable', 'string', 'max:100'],
            'tahap' => ['nullable', 'string', Rule::in($stages)],
            'page' => ['nullable', 'integer', 'min:1'],
        ], [
            'q.max' => 'Kata kunci pencarian maksimal 100 karakter.',
            'tahap.in' => 'Tahap inkubasi yang dipilih tidak valid.',
            'page.min' => 'Nomor halaman minimal 1.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('startup.index')
                ->withErrors($validator)
                ->withInput($request->except('page'));
        }

        $validated = $validator->validated();
        $q = trim((string) ($validated['q'] ?? ''));
        $tahap = $validated['tahap'] ?? null;

        $startups = Startup::query()
            ->published()
            ->with('studyProgram')
            ->when($tahap, fn (Builder $query, string $tahap) => $query->where('stage', $tahap))
            ->when($q !== '', function (Builder $query) use ($q) {
                $query->where(function (Builder $sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('description', 'like', "%{$q}%")
                        ->orWhere('founder_name', 'like', "%{$q}%")
                        ->orWhere('sector', 'like', "%{$q}%")
                        ->orWhereHas('products', fn (Builder $productQuery) => $productQuery
                            ->where('is_published', true)
                            ->where('name', 'like', "%{$q}%"));
                });
            })
            ->orderBy('id')
            ->paginate(6)
            ->withQueryString();

        return view('pages.startup.index', [
            'startups' => $startups,
            'stages' => $stages,
            'totalPublished' => Startup::query()->published()->count(),
        ]);
    }

    public function show(string $slug): View
    {
        $startup = Startup::query()
            ->published()
            ->with([
                'studyProgram',
                'products' => fn ($query) => $query->published()->orderBy('id'),
            ])
            ->where('slug', $slug)
            ->firstOrFail();

        $otherStartups = Startup::query()
            ->published()
            ->where('id', '!=', $startup->id)
            ->orderBy('id')
            ->take(4)
            ->get();

        return view('pages.startup.show', [
            'startup' => $startup,
            'products' => $startup->products,
            'otherStartups' => $otherStartups,
        ]);
    }
}
