<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PageRequest;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PageController extends Controller
{
    public function index(Request $request)
    {
        $pages = Page::query()
            ->when($request->search, fn($q, $s) => $q->whereLike('judul', "%{$s}%"))
            ->paginate(10);
        return view('admin.pages.index', compact('pages'));
    }

    public function create() { return view('admin.pages.create'); }

    public function store(PageRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($data['judul']);
        Page::create($data);
        return redirect()->route('admin.pages.index');
    }

    public function edit(Page $page) { return view('admin.pages.edit', compact('page')); }

    public function update(PageRequest $request, Page $page)
    {
        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($data['judul'], $page->id);
        $page->update($data);
        return redirect()->route('admin.pages.index');
    }

    public function destroy(Page $page)
    {
        $page->delete();
        return redirect()->route('admin.pages.index');
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $suffix = 2;
        while (Page::where('slug', $slug)->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $suffix++;
        }
        return $slug;
    }
}
