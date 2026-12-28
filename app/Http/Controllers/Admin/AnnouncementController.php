<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAnnouncementRequest;
use App\Http\Requests\Admin\UpdateAnnouncementRequest;
use App\Models\Announcement;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class AnnouncementController extends Controller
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
            return redirect()->route('admin.announcements.index')->withErrors($validator);
        }

        $q = trim((string) ($validator->validated()['q'] ?? ''));

        $items = Announcement::query()
            ->with('author')
            ->when($q !== '', fn (Builder $query) => $query->where(fn (Builder $sub) => $sub
                ->where('title', 'like', "%{$q}%")
                ->orWhere('slug', 'like', "%{$q}%")
                ->orWhere('summary', 'like', "%{$q}%")
                ->orWhere('category', 'like', "%{$q}%")))
            ->latest('published_at')
            ->latest('id')
            ->paginate(8)
            ->withQueryString();

        return view('admin.announcements.index', [
            'items' => $items,
            'q' => $q,
        ]);
    }

    public function create(): View
    {
        return view('admin.announcements.create', [
            'announcement' => new Announcement(['is_published' => true]),
            'categories' => $this->categories(),
        ]);
    }

    public function store(StoreAnnouncementRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $image = $request->file('image');
        unset($data['image']);

        if ($image) {
            $data['image'] = $image->store('announcements');
        }

        $data['user_id'] = $request->user()->id;
        $data['is_published'] = $request->has('is_published')
            ? $request->boolean('is_published')
            : ($data['is_published'] ?? true);

        if ($data['is_published'] && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        Announcement::create($data);

        return redirect()->route('admin.announcements.index')
            ->with('status', 'Pengumuman berhasil ditambahkan.');
    }

    public function show(Announcement $announcement): View
    {
        $announcement->load('author');

        return view('admin.announcements.show', [
            'announcement' => $announcement,
        ]);
    }

    public function edit(Announcement $announcement): View
    {
        return view('admin.announcements.edit', [
            'announcement' => $announcement,
            'categories' => $this->categories(),
        ]);
    }

    public function update(UpdateAnnouncementRequest $request, Announcement $announcement): RedirectResponse
    {
        $data = $request->validated();
        $image = $request->file('image');
        unset($data['image']);

        if ($image) {
            $data['image'] = $image->store('announcements');
        }

        if (array_key_exists('is_published', $data)) {
            $data['is_published'] = $request->boolean('is_published');
        }

        $isPublished = $data['is_published'] ?? $announcement->is_published;
        $publishedAt = array_key_exists('published_at', $data) ? $data['published_at'] : $announcement->published_at;
        if ($isPublished && empty($publishedAt)) {
            $data['published_at'] = now();
        }

        $oldImage = $announcement->image;
        $announcement->update($data);

        if (isset($data['image']) && filled($oldImage) && ! str_starts_with($oldImage, 'images/')) {
            Storage::disk()->delete($oldImage);
        }

        return redirect()->route('admin.announcements.index')
            ->with('status', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $image = $announcement->image;
        $announcement->delete();

        if (filled($image) && ! str_starts_with($image, 'images/')) {
            Storage::disk()->delete($image);
        }

        return redirect()->route('admin.announcements.index')
            ->with('status', 'Pengumuman berhasil dihapus.');
    }

    private function categories(): array
    {
        return array_values(array_unique(array_merge(
            ['Inkubator', 'Beasiswa', 'Akademik', 'Pendampingan'],
            Announcement::query()->distinct()->pluck('category')->all(),
        )));
    }
}
