<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = [
            'nim' => '251011700781',
            'nama' => 'Dias Pakusa Dewo',
            'prodi' => 'Sistem Informasi',
            'alamat' => 'Puri Husada Agung Block D5',
            'kampus' => 'Universitas Pamulang',
            'email' => 'dias1dewo@gmail.com',
            'status' => 'Aktif',
            'img'     => 'public/image/images.jpg',
        ];

        return view('page.profile', compact('mahasiswa'));
    }
}
