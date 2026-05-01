<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AlumniController extends Controller
{
    public function index(Request $request) {
        $query = Alumni::with('user');
        if ($request->search) {
            $query->where('nama_lengkap', 'like', "%{$request->search}%")
                  ->orWhere('nim', 'like', "%{$request->search}%");
        }
        $alumni = $query->latest()->paginate(10);
        return view('alumni.index', compact('alumni'));
    }

    public function profile() {
        $alumni = Auth::user()->alumni;
        return view('alumni.profile', compact('alumni'));
    }

    public function update(Request $request) {
        $alumni = Auth::user()->alumni;
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'no_telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'fakultas' => 'nullable|string',
            'program_studi' => 'nullable|string',
            'tahun_lulus' => 'nullable|integer|min:2000|max:' . date('Y'),
            'foto_profile' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->except('foto_profile');
        if ($request->hasFile('foto_profile')) {
            $data['foto_profile'] = $request->file('foto_profile')->store('foto_profile', 'public');
        }
        $alumni->update($data);

        return back()->with('success', 'Profile berhasil diupdate.');
    }
}