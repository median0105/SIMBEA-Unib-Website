@extends('layouts.app', ['title' => 'Data Mahasiswa'])

@section('content')
    <div class="grid gap-5 xl:grid-cols-[320px_1fr]">
        @if(auth()->user()->role === 'universitas')
            <section class="sim-section">
                <div class="sim-section-title">Tambah Penerima</div>
                <form method="POST" action="{{ route('students.store') }}" class="grid gap-3 p-4">
                    @csrf
                    <input class="field" name="nim" placeholder="NIM">
                    <input class="field" name="name" placeholder="Nama mahasiswa">
                    <input class="field" name="program_studi" placeholder="Program studi">
                    <input class="field" name="faculty" placeholder="Fakultas">
                    <input class="field" name="semester" placeholder="Semester">
                    <input class="field" name="entry_year" placeholder="Tahun masuk">
                    <input class="field" name="phone" placeholder="No. HP">
                    <input class="field" name="email" placeholder="Email">
                    <input class="field" name="status" value="aktif" placeholder="Status">
                    <textarea class="field" name="address" placeholder="Alamat"></textarea>
                    <button class="btn-primary w-fit">Simpan Mahasiswa</button>
                </form>
            </section>
        @endif

        <section class="sim-section">
            <div class="sim-section-title">Daftar Mahasiswa</div>
            <div class="p-4">
                <form method="GET" class="mb-4 grid gap-3 md:grid-cols-[1fr_220px_120px]">
                    <input class="field mt-0" name="search" value="{{ request('search') }}" placeholder="Search">
                    <select class="field mt-0" name="program_studi">
                        <option value="">Semua prodi</option>
                        @foreach ($programs as $program)
                            <option value="{{ $program }}" @selected(request('program_studi') === $program)>{{ $program }}</option>
                        @endforeach
                    </select>
                    <button class="btn-secondary">Filter</button>
                </form>

                <div class="overflow-x-auto">
                    <table class="sim-table">
                        <thead>
                            <tr>
                                <th>NIM</th>
                                <th>Nama</th>
                                <th>Program Studi</th>
                                <th>Semester</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($students as $student)
                                <tr>
                                    <td>{{ $student->nim }}</td>
                                    <td>{{ $student->name }}</td>
                                    <td>{{ $student->program_studi }}</td>
                                    <td>{{ $student->semester }}</td>
                                    <td>
                                        <span class="badge {{ strtolower($student->status) === 'aktif' ? 'status-layak' : 'status-tidak' }}">
                                            {{ ucfirst($student->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5">Belum ada data mahasiswa.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">{{ $students->links() }}</div>
            </div>
        </section>
    </div>
@endsection
