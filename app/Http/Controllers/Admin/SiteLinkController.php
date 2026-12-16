<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SiteLinkRequest;
use App\Models\SiteLink;
use Illuminate\Http\Request;

class SiteLinkController extends Controller
{
    public function index(Request $request)
    {
        $links = SiteLink::query()->orderBy('urutan')->paginate(10);
        return view('admin.site-links.index', compact('links'));
    }

    public function create() { return view('admin.site-links.create'); }

    public function store(SiteLinkRequest $request)
    {
        SiteLink::create($request->validated());
        return redirect()->route('admin.site-links.index');
    }

    public function edit(SiteLink $siteLink) { return view('admin.site-links.edit', compact('siteLink')); }

    public function update(SiteLinkRequest $request, SiteLink $siteLink)
    {
        $siteLink->update($request->validated());
        return redirect()->route('admin.site-links.index');
    }

    public function destroy(SiteLink $siteLink)
    {
        $siteLink->delete();
        return redirect()->route('admin.site-links.index');
    }
}
