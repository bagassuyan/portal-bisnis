<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class ProductController extends Controller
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
            return redirect()->route('produk.index')
                ->withErrors($validator)
                ->withInput($request->except('page'));
        }

        $q = trim((string) ($validator->validated()['q'] ?? ''));

        $products = Product::query()
            ->published()
            ->whereHas('startup', fn (Builder $query) => $query->published())
            ->with('startup')
            ->when($q !== '', function (Builder $query) use ($q) {
                $query->where(function (Builder $sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('description', 'like', "%{$q}%")
                        ->orWhereHas('startup', fn (Builder $startupQuery) => $startupQuery->where('name', 'like', "%{$q}%"));
                });
            })
            ->orderBy('id')
            ->paginate(12)
            ->withQueryString();

        return view('pages.produk.index', [
            'products' => $products,
            'totalPublished' => Product::query()
                ->published()
                ->whereHas('startup', fn (Builder $query) => $query->published())
                ->count(),
        ]);
    }

    public function show(string $slug): View
    {
        $product = Product::query()
            ->published()
            ->whereHas('startup', fn (Builder $query) => $query->published())
            ->with('startup')
            ->where('slug', $slug)
            ->firstOrFail();

        $otherProducts = Product::query()
            ->published()
            ->where('startup_id', $product->startup_id)
            ->where('id', '!=', $product->id)
            ->orderBy('id')
            ->take(4)
            ->get();

        return view('pages.produk.show', [
            'product' => $product,
            'otherProducts' => $otherProducts,
        ]);
    }
}
