<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Arsip;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class SimulasiPegawaiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Truncate users where role is 'Pegawai'
        // First delete their related records if foreign keys restrict it
        $pegawais = User::where('role', 'Pegawai')->get();
        foreach ($pegawais as $pegawai) {
            DB::table('tb_arsip')->where('id_user', $pegawai->id)->delete();
            DB::table('tb_kandidat_rotasi')->where('id_user', $pegawai->id)->delete();
            DB::table('tb_observasi')->where('id_user', $pegawai->id)->delete();
            DB::table('tb_hasil_rotasi')->where('id_user', $pegawai->id)->delete();
            $pegawai->delete();
        }

        // 2. Buat 5 Pegawai dummy
        $dummyPegawais = [
            [
                'nip' => '198001012005011001',
                'nama' => 'Budi Santoso',
                'pangkat' => 'Penata Muda',
                'golongan' => 'III/a',
                'jenjang_pendidikan' => 'S1',
                'jurusan' => 'Hukum Pidana',
            ],
            [
                'nip' => '198502022010022002',
                'nama' => 'Siti Aminah',
                'pangkat' => 'Pengatur Tk. I',
                'golongan' => 'II/d',
                'jenjang_pendidikan' => 'D3',
                'jurusan' => 'Manajemen Informatika',
            ],
            [
                'nip' => '199003032015031003',
                'nama' => 'Agus Pratama',
                'pangkat' => 'Penata Muda Tk. I',
                'golongan' => 'III/b',
                'jenjang_pendidikan' => 'S1',
                'jurusan' => 'Hukum Perdata',
            ],
            [
                'nip' => '199504042020042004',
                'nama' => 'Rina Wijayanti',
                'pangkat' => 'Pengatur',
                'golongan' => 'II/c',
                'jenjang_pendidikan' => 'D3',
                'jurusan' => 'Akuntansi',
            ],
            [
                'nip' => '198805052012051005',
                'nama' => 'Dedi Kurniawan',
                'pangkat' => 'Penata',
                'golongan' => 'III/c',
                'jenjang_pendidikan' => 'S1',
                'jurusan' => 'Ilmu Pemerintahan',
            ]
        ];

        foreach ($dummyPegawais as $data) {
            $user = User::create([
                'nip' => $data['nip'],
                'nama' => $data['nama'],
                'password' => Hash::make('password123'),
                'role' => 'Pegawai',
                'pangkat' => $data['pangkat'],
                'golongan' => $data['golongan'],
                'jenjang_pendidikan' => $data['jenjang_pendidikan'],
                'jurusan' => $data['jurusan'],
                'masa_kerja_bulan' => rand(60, 240),
                'status_validasi' => 'approved',
                'hukuman_disiplin' => false,
                'skor_skp_terakhir' => rand(80, 95),
            ]);

            // Sync Data Arsip (this uses the logic in User model to calculate values)
            $user->syncArsip();
        }
    }
}
