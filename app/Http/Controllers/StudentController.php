<?php

namespace App\Http\Controllers;

use App\Exports\StudentsExport;
use App\Imports\StudentsImport;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $search = (string) $request->string('search');

        $students = Student::query()
            ->with('user')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('name', 'like', "%{$search}%")
                        ->orWhere('student_number', 'like', "%{$search}%")
                        ->orWhere('rayon', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.students.index', [
            'students' => $students,
            'search' => $search,
        ]);
    }

    public function data(Request $request)
    {
        $query = Student::query()->with('user');

        return DataTables::of($query)
            ->addColumn('nama', fn (Student $student) => $student->name)
            ->addColumn('email', fn (Student $student) => $student->user?->email)
            ->addColumn('nis', fn (Student $student) => $student->student_number)
            ->addColumn('rayon', fn (Student $student) => $student->rayon)
            ->toJson();
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'nis' => ['nullable', 'string', 'max:255', 'unique:students,student_number'],
            'rayon' => ['nullable', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $user = User::create([
            'username' => $validated['nama'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'id_role' => 3,
        ]);

        Student::create([
            'user_id' => $user->id,
            'name' => $validated['nama'],
            'student_number' => $validated['nis'] ?? null,
            'rayon' => $validated['rayon'] ?? null,
        ]);

        return redirect()->route('admin.students.index')->with('success', 'Student created successfully.');
    }

    public function update(Request $request, Student $student): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.($student->user?->id ?? 'NULL')],
            'nis' => ['nullable', 'string', 'max:255', 'unique:students,student_number,'.$student->id],
            'rayon' => ['nullable', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $user = $student->user;
        if (! $user) {
            $user = User::create([
                'username' => $validated['nama'],
                'email' => $validated['email'],
                'password' => $validated['password'] ?? 'password',
            ]);
            $student->user_id = $user->id;
        } else {
            $user->username = $validated['nama'];
            $user->email = $validated['email'];
            if (! empty($validated['password'])) {
                $user->password = $validated['password'];
            }
            $user->save();
        }

        $student->name = $validated['nama'];
        $student->student_number = $validated['nis'] ?? null;
        $student->rayon = $validated['rayon'] ?? null;
        $student->save();

        return redirect()->route('admin.students.index')->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        if ($student->user) {
            $student->user->delete();
        }
        $student->delete();

        return redirect()->route('admin.students.index')->with('success', 'Student deleted successfully.');
    }

    public function export()
    {
        return Excel::download(new StudentsExport, 'students.xlsx');
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120'],
        ]);

        $import = new StudentsImport;
        Excel::import($import, $request->file('file'));

        return redirect()->route('admin.students.index')->with(
            'success',
            "Import siswa selesai: {$import->importedCount} data ditambahkan, {$import->skippedCount} data dilewati."
        );
    }
}
