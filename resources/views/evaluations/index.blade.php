@extends('layouts.app', ['title' => 'Form Evaluasi'])

@section('content')
    <div class="grid gap-5 xl:grid-cols-[330px_1fr]">
        @if(auth()->user()->role === 'universitas')
            <section class="sim-section">
                <div class="sim-section-title">Evaluasi</div>
                <form method="POST" action="{{ route('evaluations.store') }}" class="grid gap-3 p-4">
                    @csrf
                    <select class="field" name="evaluation_period_id">
                        <option value="">Pilih periode</option>
                        @foreach ($periods as $period)
                            <option value="{{ $period->id }}">{{ $period->name }}</option>
                        @endforeach
                    </select>
                    <select class="field" name="student_id">
                        <option value="">Pilih mahasiswa</option>
                        @foreach ($students as $student)
                            <option value="{{ $student->id }}">{{ $student->nim }} - {{ $student->name }}</option>
                        @endforeach
                    </select>
                    <input class="field" name="ip_semester_1" placeholder="IP semester 1">
                    <input class="field" name="ip_semester_2" placeholder="IP semester 2">
                    <input class="field" name="ipk_two_years" placeholder="IPK dua tahun terakhir">
                    <label class="flex items-center gap-3 text-xs text-[#333]">
                        <input type="checkbox" name="krs_continuity" value="1" checked>
                        KRS berkelanjutan
                    </label>
                    <label class="flex items-center gap-3 text-xs text-[#333]">
                        <input type="checkbox" name="community_report" value="1">
                        Ada laporan masyarakat
                    </label>
                    <textarea class="field" name="community_report_notes" placeholder="Catatan laporan masyarakat"></textarea>
                    <textarea class="field" name="review_notes" placeholder="Catatan evaluator"></textarea>
                    <button class="btn-primary w-fit">Simpan</button>
                </form>
            </section>
        @endif

        <section class="sim-section">
            <div class="sim-section-title">Evaluasi Semester</div>
            <div class="p-4">
                <form method="GET" class="mb-4 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                    <select class="field mt-0 w-[240px]" name="evaluation_period_id" onchange="this.form.submit()">
                        <option value="">Semua periode</option>
                        @foreach ($periods as $period)
                            <option value="{{ $period->id }}" @selected((string) request('evaluation_period_id') === (string) $period->id)>{{ $period->name }}</option>
                        @endforeach
                    </select>
                    <a href="{{ route('reports.export') }}" class="btn-secondary">Download</a>
                </form>

                <div class="overflow-x-auto">
                    <table class="sim-table">
                        <thead>
                            <tr>
                                <th>Mahasiswa</th>
                                <th>Periode</th>
                                <th>IP/IPK</th>
                                <th>Status</th>
                                <th>Pelaporan</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($evaluations as $evaluation)
                                @php
                                    $status = $evaluation->result?->final_status ?? $evaluation->result?->initial_status;
                                @endphp
                                <tr>
                                    <td>{{ $evaluation->student->name }}</td>
                                    <td>{{ $evaluation->period->name }}</td>
                                    <td>{{ $evaluation->ip_semester_1 }}/{{ $evaluation->ip_semester_2 }}/{{ $evaluation->ipk_two_years }}</td>
                                    <td>
                                        <span class="badge {{ $status === 'layak' ? 'status-layak' : ($status === 'layak_dengan_catatan' ? 'status-catatan' : 'status-tidak') }}">
                                            {{ str($status)->replace('_', ' ')->title() }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="inline-block h-4 w-10 {{ $evaluation->community_report ? 'bg-[#ff2f2f]' : 'bg-[#28ff28]' }}"></span>
                                    </td>
                                    <td>{{ $evaluation->result?->system_notes ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="6">Belum ada data evaluasi.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">{{ $evaluations->links() }}</div>
            </div>
        </section>
    </div>
@endsection
