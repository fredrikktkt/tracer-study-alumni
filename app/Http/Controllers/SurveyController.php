<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SurveyController extends Controller
{
    public function index() {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $survey = $user->survey;
        return view('survey.index', compact('survey'));
    }

    public function store(Request $request) {
        $request->validate([
            'status_pekerjaan' => 'required|in:Bekerja,Belum Bekerja,Wirausaha,Melanjutkan Studi',
            'nama_perusahaan' => 'nullable|string|max:255',
            'posisi_jabatan' => 'nullable|string|max:255',
            'bidang_industri' => 'nullable|string|max:255',
            'kesesuaian_jurusan' => 'nullable|in:Sangat Sesuai,Sesuai,Kurang Sesuai,Tidak Sesuai',
            'gaji_range' => 'nullable|integer|between:1,4',
            'waktu_tunggu_kerja' => 'nullable|integer|min:0',
            'lokasi_kerja' => 'nullable|string|max:255',
            'saran' => 'nullable|string',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->survey()->updateOrCreate(
            ['user_id' => Auth::id()],
            $request->except('_token')
        );

        return back()->with('success', 'Survey berhasil disimpan.');
    }
}