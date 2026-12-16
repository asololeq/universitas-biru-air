<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\HeroSlideRequest;
use App\Models\HeroSlide;
use Illuminate\Http\Request;

class HeroSlideController extends Controller
{
    public function index(Request $request)
    {
        $slides = HeroSlide::query()->orderBy('urutan')->paginate(10);
        return view('admin.hero-slides.index', compact('slides'));
    }

    public function create() { return view('admin.hero-slides.create'); }

    public function store(HeroSlideRequest $request)
    {
        HeroSlide::create($request->validated());
        return redirect()->route('admin.hero-slides.index');
    }

    public function edit(HeroSlide $heroSlide) { return view('admin.hero-slides.edit', compact('heroSlide')); }

    public function update(HeroSlideRequest $request, HeroSlide $heroSlide)
    {
        $heroSlide->update($request->validated());
        return redirect()->route('admin.hero-slides.index');
    }

    public function destroy(HeroSlide $heroSlide)
    {
        $heroSlide->delete();
        return redirect()->route('admin.hero-slides.index');
    }
}
