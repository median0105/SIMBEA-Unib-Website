<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreApprovalRequest;
use App\Models\Approval;
use App\Models\EvaluationResult;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ApprovalController extends Controller
{
    public function index(): View
    {
        $results = EvaluationResult::query()
            ->with(['evaluation.student', 'evaluation.period', 'approvals.reviewer'])
            ->latest()
            ->paginate(10);

        return view('approvals.index', compact('results'));
    }

    public function store(StoreApprovalRequest $request, EvaluationResult $result): RedirectResponse
    {
        $approval = Approval::create($request->validated() + [
            'evaluation_result_id' => $result->id,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        $finalStatus = match ($approval->decision) {
            'approved' => $result->initial_status,
            'revision' => 'layak_dengan_catatan',
            'rejected' => 'tidak_layak',
        };

        $result->update([
            'final_status' => $finalStatus,
        ]);

        return back()->with('status', 'Approval WD3 berhasil disimpan.');
    }
}
