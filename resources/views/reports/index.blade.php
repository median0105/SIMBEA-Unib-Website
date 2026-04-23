@extends('layouts.app', ['title' => 'Laporan SIMBEST'])

@section('content')
    <section class="sim-section w-full">
        <div class="sim-section-title">Pelaporan Kelayakan</div>
        <div class="w-full p-4">
            <div class="mb-4 flex w-full flex-col gap-3 md:flex-row md:items-center md:justify-between">
                <form method="GET" class="w-full md:w-auto">
                    <select class="field mt-0 w-[240px]" name="program_studi" onchange="this.form.submit()">
                        <option value="">Semua program studi</option>
                        @foreach ($programs as $program)
                            <option value="{{ $program }}" @selected(request('program_studi') === $program)>{{ $program }}</option>
                        @endforeach
                    </select>
                </form>
                <a href="{{ route('reports.export') }}" class="btn-secondary">Download</a>
            </div>

            <div class="w-full overflow-x-auto">
                <table class="sim-table w-full">
                    <thead>
                        <tr>
                            <th>Periode</th>
                            <th>Mahasiswa</th>
                            <th>Prodi</th>
                            <th>Status</th>
                            <th>Pelaporan</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($results as $result)
                            @php $status = $result->final_status ?? $result->initial_status; @endphp
                            <tr>
                                <td>{{ $result->evaluation->period->name }}</td>
                                <td>{{ $result->evaluation->student->name }}</td>
                                <td>{{ $result->evaluation->student->program_studi }}</td>
                                <td>
                                    <span class="badge {{ $status === 'layak' ? 'status-layak' : ($status === 'layak_dengan_catatan' ? 'status-catatan' : 'status-tidak') }}">
                                        {{ str($status)->replace('_', ' ')->title() }}
                                    </span>
                                </td>
                                <td><span class="inline-block h-4 w-10 {{ $result->evaluation->community_report ? 'bg-[#ff2f2f]' : 'bg-[#28ff28]' }}"></span></td>
                                <td>{{ $result->system_notes }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6">Belum ada laporan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $results->links() }}</div>
        </div>
    </section>
@endsection
