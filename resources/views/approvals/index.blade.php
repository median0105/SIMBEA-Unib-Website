@extends('layouts.app', ['title' => 'Approval WD3'])

@section('content')
    <section class="sim-section">
        <div class="sim-section-title">Pelaporan Kelayakan</div>
        <div class="space-y-5 p-4">
            @forelse ($results as $result)
                <div class="sim-section">
                    <div class="grid gap-4 p-4 lg:grid-cols-[1fr_280px]">
                        <div>
                            <table class="sim-table">
                                <tbody>
                                    <tr><th class="w-[140px]">Nama</th><td>{{ $result->evaluation->student->name }}</td></tr>
                                    <tr><th>NIM</th><td>{{ $result->evaluation->student->nim }}</td></tr>
                                    <tr><th>Fakultas</th><td>{{ $result->evaluation->student->faculty ?? '-' }}</td></tr>
                                    <tr><th>Semester</th><td>{{ $result->evaluation->period->name }}</td></tr>
                                </tbody>
                            </table>
                        </div>
                        <form method="POST" action="{{ route('approvals.store', $result) }}" class="grid gap-3">
                            @csrf
                            <select class="field mt-0" name="decision">
                                <option value="approved">Setujui</option>
                                <option value="revision">Layak dengan Catatan</option>
                                <option value="rejected">Tolak</option>
                            </select>
                            <textarea class="field mt-0" name="notes" placeholder="Catatan WD3"></textarea>
                            <button class="btn-primary w-fit">Simpan</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="border border-[#d9d9d9] bg-white p-4">Belum ada hasil evaluasi untuk direview.</div>
            @endforelse

            <div>{{ $results->links() }}</div>
        </div>
    </section>
@endsection
