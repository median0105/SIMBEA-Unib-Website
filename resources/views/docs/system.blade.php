@extends('layouts.app', ['title' => 'Analisis Sistem SIMBEST'])

@section('content')
    <section class="panel p-6 lg:p-8">
        <p class="text-sm uppercase tracking-[0.3em] text-emerald-300">System Analysis</p>
        <h1 class="mt-3 text-3xl font-semibold">Analisis lengkap SIMBEST</h1>
        <div class="mt-8 grid gap-6 lg:grid-cols-2">
            <article class="panel-soft p-5">
                <h2 class="text-xl font-semibold">Use Case</h2>
                <div class="mt-4 space-y-3 text-sm text-slate-300">
                    <p><strong>Universitas:</strong> kelola periode, mahasiswa, kriteria, lakukan evaluasi, tetapkan hasil awal.</p>
                    <p><strong>WD3:</strong> lihat hasil evaluasi, beri catatan, setujui atau ubah hasil final.</p>
                    <p><strong>Prodi:</strong> lihat rekap evaluasi dan filter mahasiswa berdasarkan program studi.</p>
                </div>
            </article>
            <article class="panel-soft p-5">
                <h2 class="text-xl font-semibold">Logika Bisnis</h2>
                <div class="mt-4 space-y-3 text-sm text-slate-300">
                    <p>Evaluasi dihitung dari IP semester 1, IP semester 2, IPK dua tahun terakhir, keberlanjutan KRS, dan laporan masyarakat.</p>
                    <p>Status otomatis: <strong>Layak</strong>, <strong>Layak dengan Catatan</strong>, <strong>Tidak Layak</strong>.</p>
                    <p>WD3 dapat menguatkan hasil awal atau mengubah status final.</p>
                </div>
            </article>
        </div>
    </section>

    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        <section class="panel p-6">
            <h2 class="text-2xl font-semibold">ERD dan Relasi</h2>
            <div class="mt-5 rounded-2xl bg-slate-950/70 p-5 font-mono text-sm text-emerald-200">
                users 1---n evaluation_periods<br>
                users 1---n evaluations<br>
                users 1---n approvals<br>
                students 1---n evaluations<br>
                evaluation_periods 1---n evaluations<br>
                evaluations 1---1 evaluation_results<br>
                evaluation_results 1---n approvals<br>
                criteria = master bobot penilaian
            </div>
            <div class="mt-5 space-y-2 text-sm text-slate-300">
                <p><strong>Tabel inti:</strong> `users`, `students`, `criteria`, `evaluation_periods`, `evaluations`, `evaluation_results`, `approvals`.</p>
                <p><strong>users:</strong> mendukung multi role `universitas`, `wd3`, `prodi`.</p>
                <p><strong>students:</strong> identitas mahasiswa dan prodi.</p>
                <p><strong>evaluations:</strong> menyimpan data IP/IPK, KRS, laporan masyarakat, evaluator.</p>
                <p><strong>evaluation_results:</strong> menyimpan skor per komponen dan status.</p>
            </div>
        </section>

        <section class="panel p-6">
            <h2 class="text-2xl font-semibold">Struktur Laravel</h2>
            <div class="mt-5 rounded-2xl bg-slate-950/70 p-5 font-mono text-sm text-sky-200">
                app/<br>
                |-- Http/Controllers<br>
                |-- Http/Middleware<br>
                |-- Http/Requests<br>
                |-- Models<br>
                |-- Services/EvaluationScoringService.php<br>
                resources/views/<br>
                |-- auth dashboard students periods criteria evaluations approvals reports docs<br>
                database/migrations<br>
                database/seeders
            </div>
            <div class="mt-5 space-y-2 text-sm text-slate-300">
                <p><strong>Models:</strong> User, Student, Criterion, EvaluationPeriod, Evaluation, EvaluationResult, Approval.</p>
                <p><strong>Controllers:</strong> LoginController, DashboardController, StudentController, PeriodController, CriterionController, EvaluationController, ApprovalController, ReportController, DocumentationController.</p>
                <p><strong>Middleware:</strong> `role` untuk pembatasan akses berbasis peran.</p>
            </div>
        </section>
    </div>

    <section class="panel mt-6 p-6">
        <h2 class="text-2xl font-semibold">Alur Sistem Langkah demi Langkah</h2>
        <div class="mt-5 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <div class="panel-soft p-5"><p class="text-sm text-slate-400">1. Input Master</p><p class="mt-2">Universitas menyiapkan akun, periode, mahasiswa, dan kriteria evaluasi.</p></div>
            <div class="panel-soft p-5"><p class="text-sm text-slate-400">2. Evaluasi</p><p class="mt-2">Evaluator memasukkan IP, IPK, status KRS, dan laporan masyarakat.</p></div>
            <div class="panel-soft p-5"><p class="text-sm text-slate-400">3. Hasil Awal</p><p class="mt-2">Sistem menghitung skor otomatis dan menghasilkan status awal.</p></div>
            <div class="panel-soft p-5"><p class="text-sm text-slate-400">4. Approval & Laporan</p><p class="mt-2">WD3 menetapkan hasil final, Prodi melihat rekap, dan data dapat diexport.</p></div>
        </div>
    </section>

    <section class="panel mt-6 p-6">
        <h2 class="text-2xl font-semibold">Best Practice</h2>
        <div class="mt-5 space-y-2 text-sm text-slate-300">
            <p>Pisahkan logika scoring ke service agar mudah diuji dan diubah.</p>
            <p>Gunakan Form Request untuk validasi dan middleware untuk otorisasi.</p>
            <p>Simpan hasil komputasi di tabel terpisah agar histori evaluasi tetap stabil.</p>
            <p>Jika ingin production-ready, langkah berikutnya adalah tambah audit log, unit test, import Excel, dan PDF generator.</p>
        </div>
    </section>
@endsection
