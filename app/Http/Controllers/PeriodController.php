<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePeriodRequest;
use App\Models\EvaluationPeriod;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PeriodController extends Controller
{
    public function index(): View
    {
        $periods = EvaluationPeriod::query()->latest()->paginate(10);

        return view('periods.index', compact('periods'));
    }

    public function store(StorePeriodRequest $request): RedirectResponse
    {
        EvaluationPeriod::create($request->validated() + [
            'created_by' => $request->user()->id,
        ]);

        return back()->with('status', 'Periode evaluasi berhasil disimpan.');
    }
}
