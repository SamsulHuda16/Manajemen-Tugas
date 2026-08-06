<?php

namespace App\Http\Controllers;

use App\Models\Tugas;
use App\Models\TugasKomentar;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TugasController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Tugas::with('user');

        // Jika user adalah Karyawan, hanya bisa lihat tugasnya sendiri
        if ($user->jabatan === 'Karyawan') {
            $query->where('user_id', $user->id);
        } elseif ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter prioritas
        if ($request->filled('prioritas')) {
            $query->where('prioritas', $request->prioritas);
        }

        // Filter pencarian judul
        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        // Filter rentang tanggal
        if ($request->filled('tgl_mulai')) {
            $query->whereDate('tgl_mulai', '>=', $request->tgl_mulai);
        }
        if ($request->filled('tgl_selesai')) {
            $query->whereDate('deadline', '<=', $request->tgl_selesai);
        }

        $tugas = $query->latest()->get();
        $karyawanList = User::where('jabatan', 'Karyawan')->get();

        $data = [
            'title'          => 'Data Tugas',
            'menuAdminTugas' => 'active',
            'tugas'          => $tugas,
            'karyawanList'   => $karyawanList,
            'filters'        => $request->all(),
        ];

        return view('admin/tugas/index', $data);
    }

    public function kanban()
    {
        $user = Auth::user();
        $query = Tugas::with('user');

        if ($user->jabatan === 'Karyawan') {
            $query->where('user_id', $user->id);
        }

        $allTugas = $query->latest()->get();

        $kanban = [
            'Belum Dikerjakan'  => $allTugas->where('status', 'Belum Dikerjakan'),
            'Sedang Dikerjakan' => $allTugas->where('status', 'Sedang Dikerjakan'),
            'Revisi'            => $allTugas->where('status', 'Revisi'),
            'Selesai'           => $allTugas->where('status', 'Selesai'),
        ];

        $data = [
            'title'          => 'Papan Tugas (Kanban Board)',
            'menuAdminTugas' => 'active',
            'kanban'         => $kanban,
        ];

        return view('admin/tugas/kanban', $data);
    }

    public function create()
    {
        $karyawanList = User::where('jabatan', 'Karyawan')->get();

        $data = [
            'title'          => 'Tambah Data Tugas',
            'menuAdminTugas' => 'active',
            'karyawanList'   => $karyawanList,
        ];

        return view('admin/tugas/create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'     => 'required|string|max:255',
            'user_id'   => 'required|exists:users,id',
            'tgl_mulai' => 'required|date',
            'deadline'  => 'required|date|after_or_equal:tgl_mulai',
            'prioritas' => 'required|in:Tinggi,Sedang,Rendah',
            'deskripsi' => 'nullable|string',
        ], [
            'judul.required'          => 'Judul tugas wajib diisi',
            'user_id.required'        => 'Pilih karyawan penerima tugas',
            'user_id.exists'          => 'Karyawan yang dipilih tidak ditemukan',
            'tgl_mulai.required'      => 'Pilih tanggal mulai',
            'deadline.required'       => 'Pilih deadline tugas',
            'deadline.after_or_equal' => 'Deadline tidak boleh sebelum tanggal mulai',
            'prioritas.required'      => 'Pilih prioritas tugas',
        ]);

        // Pastikan penerima tugas adalah Karyawan
        $assignedUser = User::findOrFail($request->user_id);
        if ($assignedUser->jabatan !== 'Karyawan') {
            return redirect()->back()->withInput()->with('error', 'Tugas hanya dapat diberikan kepada pengguna bertipe Karyawan.');
        }

        $tugas = Tugas::create([
            'judul'     => $request->judul,
            'deskripsi' => $request->deskripsi,
            'user_id'   => $request->user_id,
            'tgl_mulai' => $request->tgl_mulai,
            'deadline'  => $request->deadline,
            'prioritas' => $request->prioritas,
            'status'    => 'Belum Dikerjakan',
        ]);

        // Automasi status is_tugas pada user
        $tugas->user->updateStatusIsTugas();

        return redirect()->route('tugas')->with('success', 'Tugas berhasil dibuat dan ditugaskan');
    }

    public function show($id)
    {
        $tugas = Tugas::with(['user', 'komentar.user'])->findOrFail($id);

        // Karyawan hanya boleh lihat tugasnya sendiri
        if (Auth::user()->jabatan === 'Karyawan' && $tugas->user_id !== Auth::id()) {
            return redirect()->route('tugas')->with('error', 'Akses ditolak! Anda tidak memiliki akses ke tugas milik karyawan lain.');
        }

        $data = [
            'title'          => 'Detail Tugas',
            'menuAdminTugas' => 'active',
            'tugas'          => $tugas,
        ];

        return view('admin/tugas/show', $data);
    }

    public function edit($id)
    {
        $tugas = Tugas::findOrFail($id);
        $karyawanList = User::where('jabatan', 'Karyawan')->get();

        $data = [
            'title'          => 'Edit Data Tugas',
            'menuAdminTugas' => 'active',
            'tugas'          => $tugas,
            'karyawanList'   => $karyawanList,
        ];

        return view('admin/tugas/edit', $data);
    }

    public function update(Request $request, $id)
    {
        $tugas = Tugas::findOrFail($id);
        $oldUserId = $tugas->user_id;

        $request->validate([
            'judul'     => 'required|string|max:255',
            'user_id'   => 'required|exists:users,id',
            'tgl_mulai' => 'required|date',
            'deadline'  => 'required|date|after_or_equal:tgl_mulai',
            'prioritas' => 'required|in:Tinggi,Sedang,Rendah',
            'status'    => 'required|in:Belum Dikerjakan,Sedang Dikerjakan,Selesai,Revisi',
            'deskripsi' => 'nullable|string',
        ]);

        // Pastikan penerima tugas adalah Karyawan
        $assignedUser = User::findOrFail($request->user_id);
        if ($assignedUser->jabatan !== 'Karyawan') {
            return redirect()->back()->withInput()->with('error', 'Tugas hanya dapat diberikan kepada pengguna bertipe Karyawan.');
        }

        $tugas->update([
            'judul'     => $request->judul,
            'deskripsi' => $request->deskripsi,
            'user_id'   => $request->user_id,
            'tgl_mulai' => $request->tgl_mulai,
            'deadline'  => $request->deadline,
            'prioritas' => $request->prioritas,
            'status'    => $request->status,
        ]);

        // Update status is_tugas user lama dan baru
        $tugas->user->updateStatusIsTugas();
        if ($oldUserId != $tugas->user_id) {
            $oldUser = User::find($oldUserId);
            if ($oldUser) $oldUser->updateStatusIsTugas();
        }

        return redirect()->route('tugas')->with('success', 'Data tugas berhasil diperbarui');
    }

    public function updateStatus(Request $request, $id)
    {
        $tugas = Tugas::findOrFail($id);
        $user = Auth::user();

        if ($user->jabatan === 'Karyawan') {
            if ($tugas->user_id !== $user->id) {
                return redirect()->route('tugas')->with('error', 'Akses ditolak! Anda tidak dapat mengedit tugas milik karyawan lain.');
            }
            if ($request->status === 'Revisi') {
                return redirect()->back()->with('error', 'Status Revisi hanya dapat ditentukan oleh Admin.');
            }
        }

        $request->validate([
            'status'           => 'required|in:Belum Dikerjakan,Sedang Dikerjakan,Selesai,Revisi',
            'catatan_karyawan' => 'nullable|string',
            'catatan_admin'    => 'nullable|string',
            'lampiran'         => 'nullable|file|mimes:jpg,jpeg,png,pdf,zip,rar,doc,docx|max:10240',
        ]);

        $dataUpdate = [
            'status' => $request->status,
        ];

        if ($request->has('catatan_karyawan')) {
            $dataUpdate['catatan_karyawan'] = $request->catatan_karyawan;
        }

        if ($request->has('catatan_admin')) {
            $dataUpdate['catatan_admin'] = $request->catatan_admin;
        }

        if ($request->hasFile('lampiran')) {
            $uploadDir = public_path('uploads/lampiran');
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            if ($tugas->lampiran && file_exists(public_path($tugas->lampiran))) {
                @unlink(public_path($tugas->lampiran));
            }

            $file = $request->file('lampiran');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $file->getClientOriginalName());
            $file->move($uploadDir, $filename);
            $dataUpdate['lampiran'] = 'uploads/lampiran/' . $filename;
        }

        $tugas->update($dataUpdate);
        $tugas->user->updateStatusIsTugas();

        return redirect()->back()->with('success', 'Status tugas dan lampiran berhasil diperbarui');
    }

    public function storeKomentar(Request $request, $id)
    {
        $tugas = Tugas::findOrFail($id);
        $user = Auth::user();

        if ($user->jabatan === 'Karyawan' && $tugas->user_id !== $user->id) {
            return redirect()->route('tugas')->with('error', 'Akses ditolak! Anda tidak dapat mengomentari tugas milik karyawan lain.');
        }

        $request->validate([
            'komentar' => 'required|string',
        ], [
            'komentar.required' => 'Komentar tidak boleh kosong',
        ]);

        TugasKomentar::create([
            'tugas_id' => $tugas->id,
            'user_id'  => $user->id,
            'komentar' => $request->komentar,
        ]);

        return redirect()->back()->with('success', 'Komentar berhasil ditambahkan');
    }

    public function destroy($id)
    {
        $tugas = Tugas::findOrFail($id);
        $user = $tugas->user;

        if ($tugas->lampiran && file_exists(public_path($tugas->lampiran))) {
            @unlink(public_path($tugas->lampiran));
        }

        $tugas->delete();
        if ($user) {
            $user->updateStatusIsTugas();
        }

        return redirect()->route('tugas')->with('success', 'Tugas berhasil dihapus');
    }

    public function exportPdf(Request $request)
    {
        $user = Auth::user();
        $query = Tugas::with('user');

        if ($user->jabatan === 'Karyawan') {
            $query->where('user_id', $user->id);
        } elseif ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $tugas = $query->latest()->get();

        return view('admin/tugas/export_pdf', [
            'title' => 'Laporan Rekapitulasi Penugasan',
            'tugas' => $tugas,
        ]);
    }

    public function exportExcel(Request $request)
    {
        $user = Auth::user();
        $query = Tugas::with('user');

        if ($user->jabatan === 'Karyawan') {
            $query->where('user_id', $user->id);
        } elseif ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $tugas = $query->latest()->get();

        $filename = 'Laporan_Penugasan_' . date('Y-m-d_H-i') . '.csv';
        $headers = [
            'Content-type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=$filename",
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        $callback = function () use ($tugas) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['No', 'Judul Tugas', 'Penanggung Jawab', 'Prioritas', 'Status', 'Tgl Mulai', 'Deadline']);

            foreach ($tugas as $index => $item) {
                fputcsv($file, [
                    $index + 1,
                    $item->judul,
                    $item->user->nama ?? '-',
                    $item->prioritas,
                    $item->status,
                    $item->tgl_mulai ? $item->tgl_mulai->format('d-m-Y H:i') : '-',
                    $item->deadline ? $item->deadline->format('d-m-Y H:i') : '-',
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
