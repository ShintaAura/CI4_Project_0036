<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Dashboard extends Controller
{
    public function index()
    {
        $data['title'] = 'Dashboard';
        $data['jadwal'] = [
            [
                'hari' => 'Selasa',
                'jam_mulai' => '07:30:00',
                'jam_selesai' => '09:10:00',
                'ruang' => 'C.6',
                'kode_mk' => 'KB338',
                'mata_kuliah' => 'Desain Sistem Informasi',
                'dosen' => 'Prastuti Sulistyorini, M.Kom',
                'jenis' => 'Teori',
                'kode_kelas' => '3P51',
            ],
            [
                'hari' => 'Selasa',
                'jam_mulai' => '09:15:00',
                'jam_selesai' => '10:55:00',
                'ruang' => 'A1.2',
                'kode_mk' => 'KK164',
                'mata_kuliah' => 'Sistem Informasi Akuntansi',
                'dosen' => 'TRIA TITIANA, M.Si.Akt.',
                'jenis' => 'Teori',
                'kode_kelas' => '3P51',
            ],
            [
                'hari' => 'Selasa',
                'jam_mulai' => '11:00:00',
                'jam_selesai' => '12:40:00',
                'ruang' => 'D1.1',
                'kode_mk' => 'KB214',
                'mata_kuliah' => 'Pemrograman Berbasis Web II',
                'dosen' => 'Taufiqurrohman',
                'jenis' => 'Teori',
                'kode_kelas' => '3P51',
            ],
            [
                'hari' => 'Selasa',
                'jam_mulai' => '13:00:00',
                'jam_selesai' => '14:40:00',
                'ruang' => 'LAB 5',
                'kode_mk' => 'KB214',
                'mata_kuliah' => 'Pemrograman Berbasis Web II',
                'dosen' => 'Taufiqurrohman',
                'jenis' => 'Praktek',
                'kode_kelas' => '3P51A',
            ],
            [
                'hari' => 'Rabu',
                'jam_mulai' => '07:30:00',
                'jam_selesai' => '09:10:00',
                'ruang' => 'LAB 3',
                'kode_mk' => 'KB353',
                'mata_kuliah' => 'Pengembangan Kecerdasan Buatan',
                'dosen' => 'Eko Budi Susanto, M.Kom',
                'jenis' => 'Praktek',
                'kode_kelas' => '3P51A',
            ],
            [
                'hari' => 'Rabu',
                'jam_mulai' => '11:00:00',
                'jam_selesai' => '12:40:00',
                'ruang' => 'D1.1',
                'kode_mk' => 'KB343',
                'mata_kuliah' => 'Statistik',
                'dosen' => 'Tri Pudji Wahjuningsih, M.Si',
                'jenis' => 'Teori',
                'kode_kelas' => '3P51',
            ],
            [
                'hari' => 'Rabu',
                'jam_mulai' => '13:00:00',
                'jam_selesai' => '14:40:00',
                'ruang' => 'D1.1',
                'kode_mk' => 'KB343',
                'mata_kuliah' => 'Statistik',
                'dosen' => 'Tri Pudji Wahjuningsih, M.Si',
                'jenis' => 'Teori',
                'kode_kelas' => '3P51',
            ],
            [
                'hari' => 'Kamis',
                'jam_mulai' => '11:00:00',
                'jam_selesai' => '12:40:00',
                'ruang' => 'LAB 3',
                'kode_mk' => 'KB317',
                'mata_kuliah' => 'Pengelolaan DBMS',
                'dosen' => 'ENY JUMIATI, M.Kom',
                'jenis' => 'Praktek',
                'kode_kelas' => '3P51A',
            ],
            [
                'hari' => 'Kamis',
                'jam_mulai' => '13:00:00',
                'jam_selesai' => '14:40:00',
                'ruang' => 'LAB 3',
                'kode_mk' => 'KB342',
                'mata_kuliah' => 'Fundamental ERP',
                'dosen' => 'ENY JUMIATI, M.Kom',
                'jenis' => 'Praktek',
                'kode_kelas' => '3P51A',
            ],
            [
                'hari' => 'Jumat',
                'jam_mulai' => '07:30:00',
                'jam_selesai' => '09:10:00',
                'ruang' => 'LAB 4',
                'kode_mk' => 'KB340',
                'mata_kuliah' => 'Jaringan Komputer',
                'dosen' => 'Wahyu Setianto, M.Kom',
                'jenis' => 'Praktek',
                'kode_kelas' => '3P51A',
            ],
            [
                'hari' => 'Jumat',
                'jam_mulai' => '09:15:00',
                'jam_selesai' => '10:55:00',
                'ruang' => 'BHS 1',
                'kode_mk' => 'PK003',
                'mata_kuliah' => 'Bahasa Inggris II',
                'dosen' => 'RISKI SULISTIYANINGSIH, M.Hum',
                'jenis' => 'Teori',
                'kode_kelas' => '3P51',
            ],
        ];

        $data['jumlahMataKuliah'] = count(array_unique(array_column($data['jadwal'], 'kode_mk')));
        $data['jumlahKelas'] = 9;

        return view('dashboard', $data);
    }
}
