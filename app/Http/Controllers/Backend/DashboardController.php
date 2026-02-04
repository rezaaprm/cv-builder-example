<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Dashboard;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    public function index()
    {
        $data = Dashboard::all();

        $expertises = \App\Models\Expertise::all();

        return view('backend.dashboard.index', compact('data', 'expertises'));
    }

    public function create()
    {
        $readonly = false;
        return view('backend.dashboard.create', compact('readonly'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'dashboard' => 'required|string',
            'foto'      => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
            'location'  => 'nullable|string',
            'phone'     => 'nullable|string',
            'email'     => 'nullable|email',
        ]);

        // Ambil semua input teks dulu (termasuk 'dashboard')
        $input = $request->all();

        // Jika ada file foto, proses uploadnya
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');

            // Simpan file ke folder 'photos' di disk 'public'
            $path = $file->store('photos', 'public');

            // Masukkan path file tadi ke dalam array $input
            $input['foto'] = $path;
        }

        // Simpan array $input yang sudah lengkap (ada dashboard + ada foto) ke DB
        Dashboard::create($input);

        return redirect()->route('dashboard.index')->with('success', 'Data Berhasil Disimpan');
    }

    public function edit(string $id)
    {
        $data = Dashboard::findOrFail($id);
        $readonly = false;
        return view('backend.dashboard.edit', compact('data', 'readonly'));
    }

    public function update(Request $request, string $id)
    {
        // Cari data yang mau diedit berdasarkan ID
        $data = Dashboard::findOrFail($id);

        // Validasi input
        $request->validate([
            'dashboard' => 'required|string',
            'foto'      => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
        ]);

        $input = $request->all();

        // Logika Update Foto
        if ($request->hasFile('foto')) {
            // Hapus foto lama dari storage agar tidak jadi sampah
            if ($data->foto) {
                Storage::disk('public')->delete($data->foto);
            }

            // Simpan foto baru
            $file = $request->file('foto');
            $path = $file->store('photos', 'public');
            $input['foto'] = $path;
        } else {
            // Jika tidak upload foto baru, tetap pakai foto yang lama
            $input['foto'] = $data->foto;
        }

        // Update data (Bukan create!)
        $data->update($input);

        return redirect()->route('dashboard.index')->with('success', 'Data Berhasil Diperbarui');
    }

    public function confirmDelete($id)
    {
        $data = Dashboard::findOrFail($id);
        $readonly = true;
        return view('backend.dashboard.delete', compact('data', 'readonly'));
    }

    public function destroy(string $id)
    {
        $data = Dashboard::findOrFail($id);

        // Hapus file fisik dari storage sebelum menghapus data database/softdelete
        // Jika ingin tetap menyimpan file saat softdelete, ini bisa dilewati
        /*
        if ($data->foto) {
            Storage::disk('public')->delete($data->foto);
        }
        */

        $data->delete();

        return redirect()->route('dashboard.index')->with('success', 'Data Berhasil Dihapus');
    }
}
