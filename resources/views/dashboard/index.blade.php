@extends('layouts.app', ['title' => 'Dashboard SIMBEST'])

@section('content')
    <section class="sim-section">
        <div class="sim-section-title">Halaman Utama</div>
        <div class="grid gap-5 p-4 lg:grid-cols-[230px_1fr]">
            <div class="space-y-3">
                <div class="sim-section border-[#ececec] p-3">
                    <p class="text-xs font-semibold">Role</p>
                    <p class="mt-2 text-sm uppercase">{{ $user->role }}</p>
                </div>
                <div class="sim-section border-[#ececec] p-3">
                    <p class="text-xs font-semibold">Mahasiswa</p>
                    <p class="mt-2 text-2xl font-bold">{{ $stats['students'] }}</p>
                </div>
                <div class="sim-section border-[#ececec] p-3">
                    <p class="text-xs font-semibold">Evaluasi</p>
                    <p class="mt-2 text-2xl font-bold">{{ $stats['evaluations'] }}</p>
                </div>
                <div class="sim-section border-[#ececec] p-3">
                    <p class="text-xs font-semibold">Approval</p>
                    <p class="mt-2 text-2xl font-bold">{{ $stats['approvals'] }}</p>
                </div>
            </div>

            <div class="sim-section border-[#ececec] p-4">
                <p class="text-center text-sm font-semibold">diagram jumlah penerima beasiswa</p>
                <div class="mx-auto mt-8 flex h-[300px] w-[300px] items-center justify-center rounded-full bg-[#d8d8d8]">
                    <div class="text-xs font-semibold text-[#666]">Beasiswa</div>
                </div>
            </div>
        </div>
    </section>

    <div class="mt-5 grid gap-5 lg:grid-cols-2">
        <section class="sim-section">
            <div class="sim-section-title">Status kelayakan</div>
            <div class="p-4">
                <table class="sim-table">
                    <thead>
                        <tr>
                            <th>Status</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>Layak</td><td>{{ $statusStats['layak'] ?? 0 }}</td></tr>
                        <tr><td>Layak dengan Catatan</td><td>{{ $statusStats['layak_dengan_catatan'] ?? 0 }}</td></tr>
                        <tr><td>Tidak Layak</td><td>{{ $statusStats['tidak_layak'] ?? 0 }}</td></tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="sim-section">
            <div class="sim-section-title">Hasil evaluasi terbaru</div>
            <div class="p-4">
                <table class="sim-table">
                    <thead>
                        <tr>
                            <th>Mahasiswa</th>
                            <th>Prodi</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($latestResults as $result)
                            @php $status = $result->final_status ?? $result->initial_status; @endphp
                            <tr>
                                <td>{{ $result->evaluation->student->name }}</td>
                                <td>{{ $result->evaluation->student->program_studi }}</td>
                                <td>
                                    <span class="badge {{ $status === 'layak' ? 'status-layak' : ($status === 'layak_dengan_catatan' ? 'status-catatan' : 'status-tidak') }}">
                                        {{ str($status)->replace('_', ' ')->title() }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3">Belum ada hasil evaluasi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
