<?php

namespace App\Http\Controllers;

use App\Models\Tugas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->jabatan === 'Karyawan') {
            $totalTugas = Tugas::where('user_id', $user->id)->count();
            $tugasSelesai = Tugas::where('user_id', $user->id)->where('status', 'Selesai')->count();
            $tugasProses = Tugas::where('user_id', $user->id)->whereIn('status', ['Belum Dikerjakan', 'Sedang Dikerjakan', 'Revisi'])->count();
            $recentTugas = Tugas::where('user_id', $user->id)->with('user')->latest()->take(5)->get();

            $data = [
                'title'         => 'Dashboard Karyawan',
                'menuDashboard' => 'active',
                'totalTugas'    => $totalTugas,
                'tugasSelesai'  => $tugasSelesai,
                'tugasProses'   => $tugasProses,
                'recentTugas'   => $recentTugas,
            ];
        } else {
            $totalUser = User::count();
            $karyawanSibuk = User::where('jabatan', 'Karyawan')->where('is_tugas', true)->count();
            $karyawanFree = User::where('jabatan', 'Karyawan')->where('is_tugas', false)->count();

            $totalTugas = Tugas::count();
            $tugasSelesai = Tugas::where('status', 'Selesai')->count();
            $tugasProses = Tugas::whereIn('status', ['Belum Dikerjakan', 'Sedang Dikerjakan', 'Revisi'])->count();
            $recentTugas = Tugas::with('user')->latest()->take(5)->get();

            $data = [
                'title'         => 'Dashboard Admin',
                'menuDashboard' => 'active',
                'totalUser'     => $totalUser,
                'karyawanSibuk' => $karyawanSibuk,
                'karyawanFree'  => $karyawanFree,
                'totalTugas'    => $totalTugas,
                'tugasSelesai'  => $tugasSelesai,
                'tugasProses'   => $tugasProses,
                'recentTugas'   => $recentTugas,
            ];
        }

        return view('dashboard', $data);
    }
}
