<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use App\Models\Survey;

class StatistikController extends Controller
{
    public function index() {
        $statusKerja = Survey::selectRaw('status_pekerjaan, COUNT(*) as total')
            ->groupBy('status_pekerjaan')->pluck('total', 'status_pekerjaan')->toArray();

        $gaji = Survey::selectRaw('gaji_range, COUNT(*) as total')
            ->whereNotNull('gaji_range')->groupBy('gaji_range')
            ->pluck('total', 'gaji_range')->toArray();

        $tahunLulus = Alumni::selectRaw('tahun_lulus, COUNT(*) as total')
            ->whereNotNull('tahun_lulus')->groupBy('tahun_lulus')
            ->orderBy('tahun_lulus')->pluck('total', 'tahun_lulus')->toArray();

        $kesesuaian = Survey::selectRaw('kesesuaian_jurusan, COUNT(*) as total')
            ->whereNotNull('kesesuaian_jurusan')->groupBy('kesesuaian_jurusan')
            ->pluck('total', 'kesesuaian_jurusan')->toArray();

        return view('statistik.index', compact('statusKerja', 'gaji', 'tahunLulus', 'kesesuaian'));
    }
}