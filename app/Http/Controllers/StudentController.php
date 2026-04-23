<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRequest;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(): View
    {
        $query = Student::query()->latest();

        if ($search = request('search')) {
            $query->where(function ($builder) use ($search): void {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('nim', 'like', "%{$search}%")
                    ->orWhere('program_studi', 'like', "%{$search}%");
            });
        }

        if ($programStudi = request('program_studi')) {
            $query->where('program_studi', $programStudi);
        }

        if (auth()->user()->role === 'prodi' && auth()->user()->program_studi) {
            $query->where('program_studi', auth()->user()->program_studi);
        }

        $students = $query->paginate(10)->withQueryString();
        $programs = Student::query()->select('program_studi')->distinct()->orderBy('program_studi')->pluck('program_studi');

        return view('students.index', compact('students', 'programs'));
    }

    public function store(StoreStudentRequest $request): RedirectResponse
    {
        Student::create($request->validated());

        return back()->with('status', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function update(StoreStudentRequest $request, Student $student): RedirectResponse
    {
        $student->update($request->validated());

        return back()->with('status', 'Data mahasiswa berhasil diperbarui.');
    }
}
