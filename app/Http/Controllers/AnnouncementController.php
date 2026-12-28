<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
            return redirect()->route('pengumuman.index')
                ->withErrors($validator)
                ->withInput($request->except('page'));
        }

        $q = trim((string) ($validator->validated()['q'] ?? ''));

        $announcements = Announcement::query()
            ->published()
            ->with('author')
            ->when($q !== '', fn (Builder $query) => $query->where(fn (Builder $sub) => $sub
                ->where('title', 'like', "%{$q}%")
                ->orWhere('summary', 'like', "%{$q}%")))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        return view('pages.pengumuman.index', [
            'announcements' => $announcements,
            'totalPublished' => Announcement::query()->published()->count(),
        ]);
    }

    public function show(string $slug): View
    {
        $announcement = Announcement::query()
            ->published()
            ->with('author')
            ->where('slug', $slug)
            ->firstOrFail();

        $otherAnnouncements = Announcement::query()
            ->published()
            ->with('author')
            ->whereKeyNot($announcement->id)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(4)
            ->get();

        return view('pages.pengumuman.show', [
            'announcement' => $announcement,
            'otherAnnouncements' => $otherAnnouncements,
        ]);
    }
}
