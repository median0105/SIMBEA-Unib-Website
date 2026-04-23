<?php

namespace Database\Seeders;

use App\Models\Approval;
use App\Models\Criterion;
use App\Models\Evaluation;
use App\Models\EvaluationPeriod;
use App\Models\EvaluationResult;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $universitas = User::query()->updateOrCreate(
            ['email' => 'admin@simbest.test'],
            [
                'name' => 'Admin Universitas',
                'role' => 'universitas',
                'program_studi' => null,
                'is_active' => true,
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
            ]
        );

        $wd3 = User::query()->updateOrCreate(
            ['email' => 'wd3@simbest.test'],
            [
                'name' => 'WD3 Akademik',
                'role' => 'wd3',
                'program_studi' => null,
                'is_active' => true,
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'ti@simbest.test'],
            [
                'name' => 'Kaprodi Informatika',
                'role' => 'prodi',
                'program_studi' => 'Informatika',
                'is_active' => true,
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
            ]
        );

        foreach ([
            ['name' => 'Indeks Prestasi Semester', 'code' => 'IP', 'weight' => 30],
            ['name' => 'IPK Dua Tahun Terakhir', 'code' => 'IPK', 'weight' => 35],
            ['name' => 'Keberlanjutan KRS', 'code' => 'KRS', 'weight' => 20],
            ['name' => 'Laporan Masyarakat', 'code' => 'LPM', 'weight' => 15],
        ] as $criterion) {
            Criterion::query()->updateOrCreate(
                ['code' => $criterion['code']],
                $criterion + ['is_active' => true]
            );
        }

        $period = EvaluationPeriod::query()->updateOrCreate(
            ['name' => 'Evaluasi Semester Genap 2026'],
            [
                'academic_year' => 2026,
                'start_date' => '2026-04-01',
                'end_date' => '2026-06-30',
                'status' => 'active',
                'description' => 'Periode evaluasi internal semester genap.',
                'created_by' => $universitas->id,
            ]
        );

        $students = collect([
            ['nim' => '2022001', 'name' => 'Alya Putri', 'program_studi' => 'Informatika', 'faculty' => 'Fakultas Teknik', 'semester' => '6', 'entry_year' => 2022, 'status' => 'aktif'],
            ['nim' => '2022002', 'name' => 'Bima Saputra', 'program_studi' => 'Sistem Informasi', 'faculty' => 'Fakultas Teknik', 'semester' => '6', 'entry_year' => 2022, 'status' => 'aktif'],
            ['nim' => '2021003', 'name' => 'Citra Lestari', 'program_studi' => 'Informatika', 'faculty' => 'Fakultas Teknik', 'semester' => '8', 'entry_year' => 2021, 'status' => 'aktif'],
        ])->map(fn (array $student) => Student::query()->updateOrCreate(['nim' => $student['nim']], $student));

        $evaluations = [
            ['student' => $students[0], 'ip1' => 3.7, 'ip2' => 3.8, 'ipk' => 3.75, 'krs' => true, 'report' => false, 'status' => 'layak'],
            ['student' => $students[1], 'ip1' => 3.2, 'ip2' => 3.1, 'ipk' => 3.18, 'krs' => true, 'report' => true, 'status' => 'layak_dengan_catatan'],
            ['student' => $students[2], 'ip1' => 2.8, 'ip2' => 2.9, 'ipk' => 2.85, 'krs' => false, 'report' => true, 'status' => 'tidak_layak'],
        ];

        foreach ($evaluations as $item) {
            $evaluation = Evaluation::query()->updateOrCreate(
                [
                    'evaluation_period_id' => $period->id,
                    'student_id' => $item['student']->id,
                ],
                [
                    'ip_semester_1' => $item['ip1'],
                    'ip_semester_2' => $item['ip2'],
                    'ipk_two_years' => $item['ipk'],
                    'krs_continuity' => $item['krs'],
                    'community_report' => $item['report'],
                    'community_report_notes' => $item['report'] ? 'Perlu verifikasi lanjutan.' : null,
                    'review_notes' => 'Hasil seed demo.',
                    'evaluated_by' => $universitas->id,
                    'evaluated_at' => now(),
                ]
            );

            $result = EvaluationResult::query()->updateOrCreate(
                ['evaluation_id' => $evaluation->id],
                [
                    'score_ip' => ($item['ip1'] + $item['ip2']) / 8 * 100,
                    'score_ipk' => $item['ipk'] / 4 * 100,
                    'score_krs' => $item['krs'] ? 100 : 40,
                    'score_community_report' => $item['report'] ? 35 : 100,
                    'final_score' => match ($item['status']) {
                        'layak' => 88,
                        'layak_dengan_catatan' => 72,
                        default => 51,
                    },
                    'initial_status' => $item['status'],
                    'final_status' => $item['status'],
                    'system_notes' => 'Data hasil perhitungan awal SIMBEST.',
                ]
            );

            Approval::query()->updateOrCreate(
                ['evaluation_result_id' => $result->id],
                [
                    'reviewed_by' => $wd3->id,
                    'decision' => match ($item['status']) {
                        'layak' => 'approved',
                        'layak_dengan_catatan' => 'revision',
                        default => 'rejected',
                    },
                    'notes' => 'Hasil review demo WD3.',
                    'reviewed_at' => now(),
                ]
            );
        }
    }
}
