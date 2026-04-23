<?php

namespace App\Services;

use App\Models\Criterion;

class EvaluationScoringService
{
    public function calculate(array $data): array
    {
        $weights = Criterion::query()
            ->where('is_active', true)
            ->pluck('weight', 'code');

        $scoreIp = $this->normalizeAcademicScore(((float) $data['ip_semester_1'] + (float) $data['ip_semester_2']) / 2);
        $scoreIpk = $this->normalizeAcademicScore((float) $data['ipk_two_years']);
        $scoreKrs = ! empty($data['krs_continuity']) ? 100 : 40;
        $scoreCommunity = ! empty($data['community_report']) ? 35 : 100;

        $finalScore = (
            $scoreIp * ($weights['IP'] ?? 30) +
            $scoreIpk * ($weights['IPK'] ?? 35) +
            $scoreKrs * ($weights['KRS'] ?? 20) +
            $scoreCommunity * ($weights['LPM'] ?? 15)
        ) / 100;

        $status = $this->resolveStatus($finalScore, ! empty($data['community_report']), ! empty($data['krs_continuity']));

        return [
            'score_ip' => round($scoreIp, 2),
            'score_ipk' => round($scoreIpk, 2),
            'score_krs' => round($scoreKrs, 2),
            'score_community_report' => round($scoreCommunity, 2),
            'final_score' => round($finalScore, 2),
            'initial_status' => $status,
            'final_status' => $status,
            'system_notes' => $this->buildNotes($finalScore, ! empty($data['community_report']), ! empty($data['krs_continuity'])),
        ];
    }

    private function normalizeAcademicScore(float $value): float
    {
        return max(0, min(100, ($value / 4) * 100));
    }

    private function resolveStatus(float $finalScore, bool $hasReport, bool $krsContinuity): string
    {
        if (! $krsContinuity || $finalScore < 60) {
            return 'tidak_layak';
        }

        if ($hasReport || $finalScore < 75) {
            return 'layak_dengan_catatan';
        }

        return 'layak';
    }

    private function buildNotes(float $finalScore, bool $hasReport, bool $krsContinuity): string
    {
        $notes = [];

        $notes[] = 'Skor akhir sistem: '.round($finalScore, 2);
        $notes[] = $krsContinuity ? 'KRS berkelanjutan.' : 'KRS tidak berkelanjutan.';

        if ($hasReport) {
            $notes[] = 'Terdapat laporan masyarakat yang perlu perhatian.';
        }

        return implode(' ', $notes);
    }
}
