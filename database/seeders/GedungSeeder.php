<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Gedung;
use App\Models\Ruang;

class GedungSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Gedungs
        $gedung1 = Gedung::create([
            'nama_gedung' => 'Gedung Utama PLN'
        ]);

        $gedung2 = Gedung::create([
            'nama_gedung' => 'Gedung Administrasi'
        ]);

        $gedung3 = Gedung::create([
            'nama_gedung' => 'Gedung IT'
        ]);

        // Create Ruangs for Gedung Utama PLN
        Ruang::create([
            'nama_ruangan' => 'Meeting Room Executive A',
            'kapasitas' => 20,
            'fasilitas' => 'Proyektor, AC, WiFi, Whiteboard, Sound System',
            'gedung_id' => $gedung1->id,
            'status' => 'aktif'
        ]);

        Ruang::create([
            'nama_ruangan' => 'Meeting Room Executive B',
            'kapasitas' => 15,
            'fasilitas' => 'Proyektor, AC, WiFi, Whiteboard',
            'gedung_id' => $gedung1->id,
            'status' => 'aktif'
        ]);

        Ruang::create([
            'nama_ruangan' => 'Conference Hall',
            'kapasitas' => 100,
            'fasilitas' => 'Proyektor, AC, WiFi, Sound System, Panggung',
            'gedung_id' => $gedung1->id,
            'status' => 'aktif'
        ]);

        // Create Ruangs for Gedung Administrasi
        Ruang::create([
            'nama_ruangan' => 'Ruang Rapat A',
            'kapasitas' => 12,
            'fasilitas' => 'AC, WiFi, Whiteboard',
            'gedung_id' => $gedung2->id,
            'status' => 'aktif'
        ]);

        Ruang::create([
            'nama_ruangan' => 'Ruang Rapat B',
            'kapasitas' => 8,
            'fasilitas' => 'AC, WiFi, Whiteboard',
            'gedung_id' => $gedung2->id,
            'status' => 'nonaktif'
        ]);

        // Create Ruangs for Gedung IT
        Ruang::create([
            'nama_ruangan' => 'Lab Komputer',
            'kapasitas' => 30,
            'fasilitas' => '20 PC, Proyektor, AC, WiFi',
            'gedung_id' => $gedung3->id,
            'status' => 'aktif'
        ]);

        Ruang::create([
            'nama_ruangan' => 'Server Room',
            'kapasitas' => 5,
            'fasilitas' => 'AC khusus, UPS, Fire suppression',
            'gedung_id' => $gedung3->id,
            'status' => 'aktif'
        ]);
    }
}
