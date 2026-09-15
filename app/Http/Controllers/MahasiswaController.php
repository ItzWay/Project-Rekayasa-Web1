<?php

namespace App\Http\Controllers;

class MahasiswaController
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
        ];

        return view('mahasiswa', compact('mahasiswa'));
    }
}
