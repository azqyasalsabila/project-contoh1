<?php

namespace App\Http\Controllers;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = [
            'nama'   => 'Azkia Salsabila',
            'nim'    => '251011700720',
            'prodi'  => 'Sistem Informasi',
            'email'  => 'azqyaslsbla@gmail.com',
            'kampus' => 'Universitas Pamulang',
        ];

        return view('page.profile', compact('mahasiswa'));
    }
}