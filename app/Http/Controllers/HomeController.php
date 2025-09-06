<?php

namespace App\Http\Controllers;

use  Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $userId = 1;
        
        $total = DB::table('tugas')->where('id_user', $userId)->count();
        $selesai = DB::table('tugas')->where('id_user', $userId)->where('status', 'Selesai')->count();
        $belum = DB::table('tugas')->where('id_user', $userId)->where('status', 'Belum Selesai')->count();
        $mendekati = DB::table('tugas')->where('id_user', $userId)
            ->where('status', 'Belum Selesai')
            ->whereDate('deadline', '>=', now())
            ->orderBy('deadline', 'asc')
            ->get();

        $deadline = DB::table('tugas')
            ->join('mata_kuliah', 'tugas.id_mk', '=', 'mata_kuliah.id')
            ->select('tugas.*', 'mata_kuliah.nama_mk')
            ->where('tugas.id_user', $userId)
            ->where('tugas.status', 'belum')
            ->orderBy('tugas.deadline', 'asc')
            ->limit(5)
            ->get();

        $terbaru = DB::table('tugas')
            ->join('mata_kuliah', 'tugas.id_mk', '=', 'mata_kuliah.id')
            ->select('tugas.*', 'mata_kuliah.nama_mk')
            ->where('tugas.id_user', $userId)
            ->orderBy('tugas.created_at', 'desc')
            ->limit(5)
            ->get();

        return view('home', compact('total', 'selesai', 'belum', 'mendekati', 'deadline', 'terbaru'));
    }
}