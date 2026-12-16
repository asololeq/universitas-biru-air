<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FacilityRequest;
use App\Models\Facility;
use Illuminate\Http\Request;

class FacilityController extends Controller
{
    public function index(Request $request)
    {
        $facilities = Facility::query()
            ->when($request->search, fn($q, $s) => $q->whereLike('nama', "%{$s}%"))
            ->orderBy('urutan')
            ->paginate(10);
        return view('admin.facilities.index', compact('facilities'));
    }

    public function create() { return view('admin.facilities.create'); }

    public function store(FacilityRequest $request)
    {
        Facility::create($request->validated());
        return redirect()->route('admin.facilities.index');
    }

    public function edit(Facility $facility) { return view('admin.facilities.edit', compact('facility')); }

    public function update(FacilityRequest $request, Facility $facility)
    {
        $facility->update($request->validated());
        return redirect()->route('admin.facilities.index');
    }

    public function destroy(Facility $facility)
    {
        $facility->delete();
        return redirect()->route('admin.facilities.index');
    }
}
