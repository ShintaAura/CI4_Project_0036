<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Mahasiswa extends Controller
{
    public function profil()
    {
        $data['title'] = 'Profil Mahasiswa';
        $data['mahasiswa'] = [
            'nama'           => 'Shinta Aura Natagama Negara',
            'nim'            => '25.230.0036',
            'jurusan'        => 'Sistem Informatika',
            'ipk'            => '3.75',
            'semester'       => '3',
            'alamat'         => 'Pekalongan',
            'no_hp'          => '0812-3456-7890',
            'email'          => 'shinta.aura@mhs.ac.id',
        ];

        return view('profil_mahasiswa', $data);
    }
}
