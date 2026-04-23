<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCriterionRequest;
use App\Models\Criterion;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CriterionController extends Controller
{
    public function index(): View
    {
        $criteria = Criterion::query()->orderBy('code')->get();

        return view('criteria.index', compact('criteria'));
    }

    public function store(StoreCriterionRequest $request): RedirectResponse
    {
        Criterion::create($request->validated() + [
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('status', 'Kriteria berhasil disimpan.');
    }

    public function update(StoreCriterionRequest $request, Criterion $criterion): RedirectResponse
    {
        $criterion->update($request->validated() + [
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('status', 'Kriteria berhasil diperbarui.');
    }
}
