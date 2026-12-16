<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TestimonialRequest;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index(Request $request)
    {
        $testimonials = Testimonial::query()->orderBy('urutan')->paginate(10);
        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create() { return view('admin.testimonials.create'); }

    public function store(TestimonialRequest $request)
    {
        Testimonial::create($request->validated());
        return redirect()->route('admin.testimonials.index');
    }

    public function edit(Testimonial $testimonial) { return view('admin.testimonials.edit', compact('testimonial')); }

    public function update(TestimonialRequest $request, Testimonial $testimonial)
    {
        $testimonial->update($request->validated());
        return redirect()->route('admin.testimonials.index');
    }

    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();
        return redirect()->route('admin.testimonials.index');
    }
}
