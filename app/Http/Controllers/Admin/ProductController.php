<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use App\Models\Product;
use App\Models\Startup;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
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
            return redirect()->route('admin.products.index')->withErrors($validator);
        }

        $q = trim((string) ($validator->validated()['q'] ?? ''));

        $items = Product::query()
            ->with('startup')
            ->when($q !== '', fn (Builder $query) => $query->where(fn (Builder $sub) => $sub
                ->where('name', 'like', "%{$q}%")
                ->orWhere('slug', 'like', "%{$q}%")
                ->orWhereHas('startup', fn (Builder $startupQuery) => $startupQuery->where('name', 'like', "%{$q}%"))))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.products.index', [
            'items' => $items,
            'q' => $q,
        ]);
    }

    public function create(): View
    {
        return view('admin.products.create', [
            'product' => new Product(['is_published' => true, 'price' => 0]),
            'startups' => $this->startups(),
        ]);
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $image = $request->file('image');
        unset($data['image']);

        if ($image) {
            $data['image'] = $image->store('products');
        }

        Product::create($data);

        return redirect()->route('admin.products.index')
            ->with('status', 'Produk berhasil ditambahkan.');
    }

    public function show(Product $product): View
    {
        $product->load('startup');

        return view('admin.products.show', [
            'product' => $product,
        ]);
    }

    public function edit(Product $product): View
    {
        return view('admin.products.edit', [
            'product' => $product,
            'startups' => $this->startups(),
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $data = $request->validated();
        $image = $request->file('image');
        unset($data['image']);

        if ($image) {
            $data['image'] = $image->store('products');
        }

        $oldImage = $product->image;
        $product->update($data);

        if (isset($data['image']) && filled($oldImage)) {
            Storage::disk()->delete($oldImage);
        }

        return redirect()->route('admin.products.index')
            ->with('status', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $image = $product->image;
        $product->delete();

        if (filled($image)) {
            Storage::disk()->delete($image);
        }

        return redirect()->route('admin.products.index')
            ->with('status', 'Produk berhasil dihapus.');
    }

    private function startups(): Collection
    {
        return Startup::query()->orderBy('name')->get();
    }
}
