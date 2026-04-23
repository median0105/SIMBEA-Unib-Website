@extends('layouts.app', ['title' => 'Periode Evaluasi'])

@section('content')
    <div class="grid gap-5 lg:grid-cols-[320px_1fr]">
        <section class="sim-section">
            <div class="sim-section-title">Tahun Akademik</div>
            <form method="POST" action="{{ route('periods.store') }}" class="grid gap-3 p-4">
                @csrf
                <input class="field" name="name" placeholder="Nama periode">
                <input class="field" name="academic_year" placeholder="Tahun akademik">
                <input class="field" type="date" name="start_date">
                <input class="field" type="date" name="end_date">
                <select class="field" name="status">
                    <option value="draft">Draft</option>
                    <option value="active">Active</option>
                    <option value="closed">Closed</option>
                </select>
                <textarea class="field" name="description" placeholder="Deskripsi periode"></textarea>
                <button class="btn-primary w-fit">Simpan Periode</button>
            </form>
        </section>

        <section class="sim-section">
            <div class="sim-section-title">Daftar Periode</div>
            <div class="space-y-3 p-4">
                @foreach ($periods as $period)
                    <div class="border border-[#d9d9d9] bg-white p-4">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-sm font-semibold">{{ $period->name }}</p>
                                <p class="mt-1 text-xs text-[#666]">{{ $period->academic_year }} - {{ $period->start_date->format('d M Y') }} s/d {{ $period->end_date->format('d M Y') }}</p>
                            </div>
                            <span class="badge {{ $period->status === 'active' ? 'status-layak' : ($period->status === 'draft' ? 'status-catatan' : 'status-tidak') }}">
                                {{ strtoupper($period->status) }}
                            </span>
                        </div>
                    </div>
                @endforeach

                <div>{{ $periods->links() }}</div>
            </div>
        </section>
    </div>
@endsection
