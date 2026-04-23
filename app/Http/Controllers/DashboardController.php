<?php

namespace App\Http\Controllers;

use App\Models\Approval;
use App\Models\Evaluation;
use App\Models\EvaluationPeriod;
use App\Models\EvaluationResult;
use App\Models\Student;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $user = auth()->user();

        $studentQuery = Student::query();
        $resultQuery = EvaluationResult::query()->with('evaluation.student');

        if ($user->role === 'prodi' && $user->program_studi) {
            $studentQuery->where('program_studi', $user->program_studi);
            $resultQuery->whereHas('evaluation.student', fn ($query) => $query->where('program_studi', $user->program_studi));
        }

        $stats = [
            'periods' => EvaluationPeriod::count(),
            'students' => $studentQuery->count(),
            'evaluations' => Evaluation::count(),
            'approvals' => Approval::count(),
        ];

        $statusStats = (clone $resultQuery)
            ->select('final_status', DB::raw('COUNT(*) as total'))
            ->groupBy('final_status')
            ->pluck('total', 'final_status');

        $programStats = Student::query()
            ->select('program_studi', DB::raw('COUNT(*) as total'))
            ->groupBy('program_studi')
            ->orderByDesc('total')
            ->limit(6)
            ->get();

        $latestResults = $resultQuery
            ->latest()
            ->limit(8)
            ->get();

        return view('dashboard.index', compact('stats', 'statusStats', 'programStats', 'latestResults', 'user'));
    }
}
