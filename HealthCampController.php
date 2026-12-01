<?php

namespace App\Http\Controllers;

use App\Http\Requests\HealthCampRequest;
use App\Models\CampCategory;
use App\Models\HealthCamp;
use Illuminate\Http\Request;

class HealthCampController extends Controller
{
    // READ: list all camps with search, filter and pagination
    public function index(Request $request)
    {
        $camps = HealthCamp::with('category')
            ->search($request->input('q'))
            ->when($request->filled('status'),
                fn ($q) => $q->where('status', $request->status))
            ->orderBy('camp_date', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('health_camps.index', compact('camps'));
    }

    // CREATE: show empty form
    public function create()
    {
        $categories = CampCategory::orderBy('name')->get();

        return view('health_camps.create', compact('categories'));
    }

    // CREATE: validate and store new record
    public function store(HealthCampRequest $request)
    {
        HealthCamp::create($request->validated());

        return redirect()->route('health-camps.index')
            ->with('success', 'Health camp created successfully.');
    }

    // READ: show single record in detail
    public function show(HealthCamp $healthCamp)
    {
        $healthCamp->load('category');

        return view('health_camps.show', ['camp' => $healthCamp]);
    }

    // UPDATE: show form filled with existing data
    public function edit(HealthCamp $healthCamp)
    {
        $categories = CampCategory::orderBy('name')->get();

        return view('health_camps.edit', ['camp' => $healthCamp, 'categories' => $categories]);
    }

    // UPDATE: validate and save changes
    public function update(HealthCampRequest $request, HealthCamp $healthCamp)
    {
        $healthCamp->update($request->validated());

        return redirect()->route('health-camps.show', $healthCamp)
            ->with('success', 'Health camp updated successfully.');
    }

    // DELETE: remove record
    public function destroy(HealthCamp $healthCamp)
    {
        $healthCamp->delete();

        return redirect()->route('health-camps.index')
            ->with('success', 'Health camp deleted successfully.');
    }
}
