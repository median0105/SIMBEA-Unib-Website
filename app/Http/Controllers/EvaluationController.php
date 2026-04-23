<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEvaluationRequest;
use App\Models\Evaluation;
use App\Models\EvaluationPeriod;
use App\Models\Student;
use App\Services\EvaluationScoringService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EvaluationController extends Controller
{
    public function __construct(private readonly EvaluationScoringService $scoringService)
    {
    }

    public function index(): View
    {
        $query = Evaluation::query()->with(['period', 'student', 'result']);

        if ($periodId = request('evaluation_period_id')) {
            $query->where('evaluation_period_id', $periodId);
        }

        if (auth()->user()->role === 'prodi' && auth()->user()->program_studi) {
            $query->whereHas('student', fn ($builder) => $builder->where('program_studi', auth()->user()->program_studi));
        }

        $evaluations = $query->latest()->paginate(10)->withQueryString();
        $periods = EvaluationPeriod::query()->orderByDesc('academic_year')->get();
        $students = Student::query()->orderBy('name')->get();

        return view('evaluations.index', compact('evaluations', 'periods', 'students'));
    }

    public function store(StoreEvaluationRequest $request): RedirectResponse
    {
        $payload = $request->validated() + [
            'krs_continuity' => $request->boolean('krs_continuity'),
            'community_report' => $request->boolean('community_report'),
            'evaluated_by' => $request->user()->id,
            'evaluated_at' => now(),
        ];

        $evaluation = Evaluation::updateOrCreate(
            [
                'evaluation_period_id' => $payload['evaluation_period_id'],
                'student_id' => $payload['student_id'],
            ],
            $payload
        );

        $result = $this->scoringService->calculate($payload);
        $evaluation->result()->updateOrCreate([], $result);

        return back()->with('status', 'Evaluasi berhasil dihitung dan disimpan.');
    }
}
