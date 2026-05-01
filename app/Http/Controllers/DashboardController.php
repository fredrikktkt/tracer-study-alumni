<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use App\Models\Survey;


class DashboardController extends Controller
{
    public function index() {
        $totalAlumni = Alumni::count();
        $totalSurvey = Survey::count();
        $bekerja = Survey::where('status_pekerjaan', 'Bekerja')->count();
        $belumBekerja = Survey::where('status_pekerjaan', 'Belum Bekerja')->count();
        $wirausaha = Survey::where('status_pekerjaan', 'Wirausaha')->count();
        $studi = Survey::where('status_pekerjaan', 'Melanjutkan Studi')->count();

        $persentaseBekerja = $totalSurvey > 0 ? round(($bekerja / $totalSurvey) * 100, 1) : 0;

        
        $kesesuaian = Survey::selectRaw('kesesuaian_jurusan, COUNT(*) as total')
            ->whereNotNull('kesesuaian_jurusan')
            ->groupBy('kesesuaian_jurusan')
            ->pluck('total', 'kesesuaian_jurusan')->toArray();

        return view('dashboard.index', compact(
            'totalAlumni', 'totalSurvey', 'bekerja', 'belumBekerja',
            'wirausaha', 'studi', 'persentaseBekerja', 'kesesuaian'
        ));
    }
}