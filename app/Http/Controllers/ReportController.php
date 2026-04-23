<?php

namespace App\Http\Controllers;

use App\Models\EvaluationResult;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        $query = EvaluationResult::query()->with(['evaluation.student', 'evaluation.period']);

        if ($programStudi = request('program_studi')) {
            $query->whereHas('evaluation.student', fn ($builder) => $builder->where('program_studi', $programStudi));
        }

        if (auth()->user()->role === 'prodi' && auth()->user()->program_studi) {
            $query->whereHas('evaluation.student', fn ($builder) => $builder->where('program_studi', auth()->user()->program_studi));
        }

        $results = $query->latest()->paginate(12)->withQueryString();

        return view('reports.index', [
            'results' => $results,
            'programs' => $this->programs(),
        ]);
    }

    public function export(): Response
    {
        $query = EvaluationResult::query()->with(['evaluation.student', 'evaluation.period']);

        if ($programStudi = request('program_studi')) {
            $query->whereHas('evaluation.student', fn ($builder) => $builder->where('program_studi', $programStudi));
        }

        if (auth()->user()->role === 'prodi' && auth()->user()->program_studi) {
            $query->whereHas('evaluation.student', fn ($builder) => $builder->where('program_studi', auth()->user()->program_studi));
        }

        $results = $query->get();

        $lines = collect([
            ['Periode', 'NIM', 'Mahasiswa', 'Program Studi', 'Skor Akhir', 'Status Awal', 'Status Final'],
        ])->merge($results->map(fn (EvaluationResult $result) => [
            $result->evaluation->period->name,
            $result->evaluation->student->nim,
            $result->evaluation->student->name,
            $result->evaluation->student->program_studi,
            $result->final_score,
            $this->labelStatus($result->initial_status),
            $this->labelStatus($result->final_status ?? $result->initial_status),
        ]));

        $content = $lines->map(fn (array $row) => implode(',', array_map(
            fn ($value) => '"'.str_replace('"', '""', (string) $value).'"',
            $row
        )))->implode("\n");

        return response($content)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="simbest-report.csv"');
    }

    private function programs()
    {
        return \App\Models\Student::query()->select('program_studi')->distinct()->orderBy('program_studi')->pluck('program_studi');
    }

    private function labelStatus(?string $status): string
    {
        return match ($status) {
            'layak' => 'Layak',
            'layak_dengan_catatan' => 'Layak dengan Catatan',
            default => 'Tidak Layak',
        };
    }
}
