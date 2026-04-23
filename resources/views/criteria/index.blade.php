@extends('layouts.app', ['title' => 'Kriteria Evaluasi'])

@section('content')
    <div class="grid gap-5 lg:grid-cols-[320px_1fr]">
        <section class="sim-section">
            <div class="sim-section-title">Akun / Kriteria</div>
            <form method="POST" action="{{ route('criteria.store') }}" class="grid gap-3 p-4">
                @csrf
                <input class="field" name="name" placeholder="Nama kriteria">
                <input class="field" name="code" placeholder="Kode">
                <input class="field" name="weight" placeholder="Bobot (%)">
                <input class="field" name="minimum_score" placeholder="Minimum skor">
                <input class="field" name="maximum_score" placeholder="Maximum skor">
                <textarea class="field" name="description" placeholder="Deskripsi"></textarea>
                <label class="flex items-center gap-3 text-xs text-[#333]">
                    <input type="checkbox" name="is_active" value="1" checked>
                    Kriteria aktif
                </label>
                <button class="btn-primary w-fit">Simpan</button>
            </form>
        </section>

        <section class="sim-section">
            <div class="sim-section-title">Daftar Kriteria</div>
            <div class="p-4">
                <table class="sim-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>Bobot</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($criteria as $criterion)
                            <tr>
                                <td>{{ $criterion->code }}</td>
                                <td>{{ $criterion->name }}</td>
                                <td>{{ $criterion->weight }}%</td>
                                <td>
                                    <span class="badge {{ $criterion->is_active ? 'status-layak' : 'status-tidak' }}">
                                        {{ $criterion->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4">Belum ada kriteria.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
