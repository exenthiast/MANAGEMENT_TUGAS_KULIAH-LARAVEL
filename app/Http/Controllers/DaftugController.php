<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DaftugController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $userId = 1;

        $tugas = \DB::table('tugas')
            ->join('mata_kuliah', 'tugas.id_mk', '=', 'mata_kuliah.id')
            ->select(
                'tugas.id',
                'mata_kuliah.nama_mk',
                'mata_kuliah.jenis',
                'tugas.deskripsi',
                'tugas.deadline',
                'tugas.status'
            )
            ->where('tugas.id_user', $userId)
            ->get();

        return view('daftar-tugas', compact('tugas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
