<?php

namespace App\Http\Controllers;

use App\Models\Counselor;
use App\Models\StoryCategory;
use App\Models\Student;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index(): View
    {
        $user = Auth::user();

        $totalSiswa = Student::query()->count();

        $totalKonselor = Counselor::query()->count();

        $kategoriList = StoryCategory::query()->pluck('name')->toArray();
        $totalKategori = count($kategoriList);

        $nama = $user?->username ?? 'Admin';
        $jabatan = 'Admin sekolah';
        $sapaan = 'Halo, '.explode(' ', trim($nama))[0].'.';
        $sekolah = 'Sekolah';

        return view('admin.dashboard', [
            'user' => $user,
            'active' => 'beranda',
            'nama' => $nama,
            'jabatan' => $jabatan,
            'sapaan' => $sapaan,
            'sekolah' => $sekolah,
            'totalSiswa' => $totalSiswa,
            'totalKonselor' => $totalKonselor,
            'kategoriList' => $kategoriList,
            'totalKategori' => $totalKategori,
        ]);
    }
}
