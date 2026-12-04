<?php

namespace App\Http\Controllers;

use App\Exports\CounselorsExport;
use App\Imports\CounselorsImport;
use App\Models\Counselor;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class CounselorController extends Controller
{
    public function index(Request $request): View
    {
        $search = (string) $request->string('search');

        $counselors = Counselor::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('name', 'like', "%{$search}%")
                        ->orWhere('nip', 'like', "%{$search}%")
                        ->orWhere('employee_number', 'like', "%{$search}%")
                        ->orWhere('status', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.counselors.index', [
            'counselors' => $counselors,
            'search' => $search,
        ]);
    }

    public function data(Request $request)
    {
        $query = Counselor::query();

        return DataTables::of($query)
            ->addColumn('nama', fn (Counselor $counselor) => $counselor->name)
            ->addColumn('nip', fn (Counselor $counselor) => $counselor->nip ?: $counselor->employee_number)
            ->toJson();
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'nip' => ['nullable', 'string', 'max:255', 'unique:counselors,nip'],
            'employee_number' => ['nullable', 'string', 'max:255', 'unique:counselors,employee_number'],
        ]);

        if (empty($validated['employee_number'])) {
            $validated['employee_number'] = $validated['nip'] ?? null;
        }
        if (empty($validated['nip'])) {
            $validated['nip'] = $validated['employee_number'] ?? null;
        }

        $user = User::create([
            'username' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'id_role' => 2,
        ]);

        Counselor::create([
            'user_id' => $user->id,
            'name' => $validated['name'],
            'nip' => $validated['nip'] ?? null,
            'employee_number' => $validated['employee_number'] ?? null,
        ]);

        return redirect()->route('admin.counselors.index')->with('success', 'Counselor created successfully.');
    }

    public function update(Request $request, Counselor $counselor): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.($counselor->user?->id ?? 'NULL')],
            'password' => ['nullable', 'string', 'min:8'],
            'nip' => ['nullable', 'string', 'max:255', 'unique:counselors,nip,'.$counselor->id],
            'employee_number' => ['nullable', 'string', 'max:255', 'unique:counselors,employee_number,'.$counselor->id],
        ]);

        if (empty($validated['employee_number'])) {
            $validated['employee_number'] = $validated['nip'] ?? $counselor->employee_number;
        }
        if (empty($validated['nip'])) {
            $validated['nip'] = $validated['employee_number'] ?? $counselor->nip;
        }

        $user = $counselor->user;
        if (! $user) {
            $user = User::create([
                'username' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'] ?? 'password',
                'id_role' => 2,
            ]);
            $counselor->user_id = $user->id;
        } else {
            $user->username = $validated['name'];
            $user->email = $validated['email'];
            if (! empty($validated['password'])) {
                $user->password = $validated['password'];
            }
            $user->save();
        }

        $counselor->name = $validated['name'];
        $counselor->nip = $validated['nip'] ?? null;
        $counselor->employee_number = $validated['employee_number'] ?? null;
        $counselor->save();

        return redirect()->route('admin.counselors.index')->with('success', 'Counselor updated successfully.');
    }

    public function destroy(Counselor $counselor): RedirectResponse
    {
        $counselor->delete();

        return redirect()->route('admin.counselors.index')->with('success', 'Counselor deleted successfully.');
    }

    public function export()
    {
        return Excel::download(new CounselorsExport, 'counselors.xlsx');
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120'],
        ]);

        $import = new CounselorsImport;
        Excel::import($import, $request->file('file'));

        return redirect()->route('admin.counselors.index')->with(
            'success',
            "Import konselor selesai: {$import->importedCount} data ditambahkan, {$import->skippedCount} data dilewati."
        );
    }
}
