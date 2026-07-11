<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $now = Carbon::now();

        // 0. Hapus data lama agar seeder bisa dijalankan berulang kali tanpa error duplikat
        Schema::disableForeignKeyConstraints();
        DB::table('tb_hasil_rotasi')->truncate();
        DB::table('tb_kandidat_rotasi')->truncate();
        DB::table('tb_event_penugasan')->truncate();
        DB::table('tb_observasi')->truncate();
        DB::table('tb_arsip')->truncate();
        DB::table('tb_target_profil')->truncate();
        DB::table('tb_bobot_gap')->truncate();
        DB::table('tb_kriteria')->truncate();
        DB::table('tb_kriteria')->truncate();
        DB::table('tb_jabatan')->truncate();
        DB::table('tb_users')->truncate();
        if (Schema::hasTable('tb_pengaturan')) {
            DB::table('tb_pengaturan')->truncate();
        }
        Schema::enableForeignKeyConstraints();

        // =====================================================
        // LANGKAH 1: Buat Users Sistem (Admin, Kasi, Pimpinan)
        // =====================================================
        DB::table('tb_users')->insert([
            ['nip' => 'admin', 'nama' => 'Administrator', 'password' => Hash::make('password'), 'role' => 'Admin', 'created_at' => $now, 'updated_at' => $now],
            ['nip' => 'pimpinan', 'nama' => 'Kepala Kejaksaan', 'password' => Hash::make('password'), 'role' => 'Pimpinan', 'created_at' => $now, 'updated_at' => $now],
        ]);
        
        // =====================================================
        // LANGKAH 2: Data Master Jabatan (6 Bidang Kejari Banjarmasin)
        // =====================================================
        $this->call(KejariBanjarmasinSeeder::class);

        // Buat 6 Kasi untuk setiap bidang
        $kasiData = [
            ['nama' => 'Kasi Pembinaan', 'nip' => '200000000000000001', 'id_jabatan' => 1],
            ['nama' => 'Kasi Intelijen', 'nip' => '200000000000000002', 'id_jabatan' => 2],
            ['nama' => 'Kasi Pidum',     'nip' => '200000000000000003', 'id_jabatan' => 3],
            ['nama' => 'Kasi Pidsus',    'nip' => '200000000000000004', 'id_jabatan' => 4],
            ['nama' => 'Kasi Datun',     'nip' => '200000000000000005', 'id_jabatan' => 5],
            ['nama' => 'Kasi PB3R',      'nip' => '200000000000000006', 'id_jabatan' => 6],
        ];

        foreach($kasiData as $k) {
            DB::table('tb_users')->insert([
                'nip' => $k['nip'],
                'nama' => $k['nama'],
                'password' => Hash::make('password'),
                'role' => 'Kasi',
                'id_jabatan' => $k['id_jabatan'],
                'jenjang_pendidikan' => 'S2',
                'jurusan' => 'Ilmu Hukum',
                'masa_kerja_bulan' => 120,
                'skor_skp_terakhir' => 90,
                'created_at' => $now,
                'updated_at' => $now
            ]);
        }
        $atasanId = DB::table('tb_users')->where('role', 'Kasi')->where('id_jabatan', 2)->first()->id;



        // =====================================================
        // LANGKAH 3: Pengaturan Bobot Dinamis (Core 60%, Secondary 40%)
        // =====================================================
        if (Schema::hasTable('tb_pengaturan')) {
            DB::table('tb_pengaturan')->insert([
                'persen_core' => 60,
                'persen_secondary' => 40,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // =====================================================
        // LANGKAH 4: Data Pegawai Riil (18 Pegawai dengan Jabatan Asal)
        // =====================================================
        $pegawaiData = [
            // Pembinaan (id_jabatan: 1)
            ['nama' => 'Muhammad Rizky Pratama',   'nip' => '199001152015011001', 'pangkat' => 'Penata Muda',            'golongan' => 'III/a', 'id_jabatan' => 1, 'tmt' => '2021-03-15', 'pendidikan' => 'S1', 'mk' => 60],
            
            // Intelijen (id_jabatan: 2)
            ['nama' => 'Dina Permatasari',         'nip' => '199103252017012004', 'pangkat' => 'Penata Muda',            'golongan' => 'III/a', 'id_jabatan' => 2, 'tmt' => '2022-01-05', 'pendidikan' => 'S1', 'mk' => 48],
            
            // Pidum (id_jabatan: 3)
            ['nama' => 'Rini Anggraini',           'nip' => '199306152019022007', 'pangkat' => 'Penata Muda',            'golongan' => 'III/a', 'id_jabatan' => 3, 'tmt' => '2020-02-20', 'pendidikan' => 'S1', 'mk' => 54],
            
            // Pidsus (id_jabatan: 4)
            ['nama' => 'Fitri Handayani',          'nip' => '199104102015022010', 'pangkat' => 'Penata',                 'golongan' => 'III/c', 'id_jabatan' => 4, 'tmt' => '2019-04-01', 'pendidikan' => 'S2', 'mk' => 96],
            
            // Datun (id_jabatan: 5)
            ['nama' => 'Dewi Sartika',             'nip' => '199205122016022013', 'pangkat' => 'Penata Muda Tingkat I',  'golongan' => 'III/b', 'id_jabatan' => 5, 'tmt' => '2020-10-01', 'pendidikan' => 'S1', 'mk' => 66],
        ];

        // Data Arsip (Objektif) - Nilai 1-5 realistis
        $arsipValues = [
            // [pendidikan, masa_kerja, skp, disiplin]
            [4, 3, 4, 4],  // Rizky
            [4, 3, 4, 5],  // Dina
            [4, 3, 4, 4],  // Rini
            [5, 5, 5, 5],  // Fitri
            [4, 3, 4, 4],  // Dewi
        ];

        // Data Observasi (Subjektif) - Nilai 1-5 realistis
        $observasiValues = [
            // [inisiatif, kerjasama]
            [4, 4],  // Rizky
            [5, 4],  // Dina
            [4, 5],  // Rini
            [5, 4],  // Fitri
            [4, 5],  // Dewi
        ];

        $arsips = [];
        $observasis = [];
        $pegawaiIds = [];
        
        $skorMap = [
            5 => 95,
            4 => 85,
            3 => 78,
            2 => 72,
            1 => 65,
        ];

        foreach ($pegawaiData as $idx => $p) {
            // Buat User Pegawai
            $userId = DB::table('tb_users')->insertGetId([
                'nip' => $p['nip'],
                'nama' => $p['nama'],
                'password' => Hash::make('password123'),
                'role' => 'Pegawai',
                'pangkat' => $p['pangkat'],
                'golongan' => $p['golongan'],
                'id_jabatan' => $p['id_jabatan'],
                'tmt_jabatan' => $p['tmt'],
                'hukuman_disiplin' => $arsipValues[$idx][3] == 1 ? true : false,
                'jenjang_pendidikan' => $p['pendidikan'],
                'jurusan' => 'Ilmu Komputer', // Default dummy
                'skor_skp_terakhir' => $skorMap[$arsipValues[$idx][2]] ?? 80,
                'file_skp' => 'skp/dummy.pdf',
                'masa_kerja_bulan' => $p['mk'],
                'riwayat_diklat' => 'Diklat PIM ' . rand(1, 4),
                'file_ijazah' => 'ijazah/dummy.pdf',
                'status_validasi' => 'approved',
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $pegawaiIds[] = $userId;

            // Generate Data Arsip otomatis dari rule engine User
            $userModel = \App\Models\User::find($userId);
            $userModel->syncArsip();

            // Data Observasi
            $observasis[] = [
                'id_user' => $userId,
                'id_penilai' => DB::table('tb_users')->where('role', 'Kasi')->where('id_jabatan', $p['id_jabatan'])->first()->id ?? $atasanId,
                'nilai_inisiatif' => $observasiValues[$idx][0],
                'nilai_kerjasama' => $observasiValues[$idx][1],
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::table('tb_observasi')->insert($observasis);

        // =====================================================
        // LANGKAH 5: Hasil Rotasi SPK (Simulasi Proses SPK selesai)
        // =====================================================
        
        $eventId = DB::table('tb_event_penugasan')->insertGetId([
            'judul_event' => 'Pencarian BKO IT Intelijen',
            'deskripsi' => 'Membutuhkan personil yang memahami komputer.',
            'id_jabatan' => 2, // Intelijen
            'kuota' => 1,
            'kebutuhan_jurusan' => 'Ilmu Komputer',
            'tgl_mulai' => '2026-06-01',
            'tgl_akhir' => '2026-06-30',
            'status' => 'Validasi',
            'created_at' => $now,
            'updated_at' => $now
        ]);

        $eventId2 = DB::table('tb_event_penugasan')->insertGetId([
            'judul_event' => 'Pencarian BKO Administrasi Pidum',
            'deskripsi' => 'Membutuhkan staf tambahan untuk administrasi.',
            'id_jabatan' => 3, // Pidum
            'kuota' => 2,
            'kebutuhan_jurusan' => 'Administrasi Negara',
            'tgl_mulai' => '2026-06-01',
            'tgl_akhir' => '2026-06-30',
            'status' => 'Validasi',
            'created_at' => $now,
            'updated_at' => $now
        ]);

        $hasilRotasi = [
            // Kandidat untuk Jabatan Tujuan: Staf Seksi Intelijen (id=2)
            ['id_event' => $eventId, 'id_user' => $pegawaiIds[0],  'id_jabatan_tujuan' => 2, 'nilai_total' => 4.32, 'status_validasi' => 'Disetujui', 'detail_kalkulasi' => json_encode(['core' => 4.50, 'secondary' => 4.00]), 'created_at' => $now, 'updated_at' => $now],
            ['id_event' => $eventId, 'id_user' => $pegawaiIds[2],  'id_jabatan_tujuan' => 2, 'nilai_total' => 4.10, 'status_validasi' => 'Menunggu', 'detail_kalkulasi' => json_encode(['core' => 4.20, 'secondary' => 3.90]), 'created_at' => $now, 'updated_at' => $now],
            ['id_event' => $eventId, 'id_user' => $pegawaiIds[3], 'id_jabatan_tujuan' => 2, 'nilai_total' => 3.85, 'status_validasi' => 'Ditolak', 'detail_kalkulasi' => json_encode(['core' => 3.80, 'secondary' => 3.95]), 'created_at' => $now, 'updated_at' => $now],

            // Kandidat untuk Jabatan Tujuan: Staf Seksi Pidum (id=3)
            ['id_event' => $eventId2, 'id_user' => $pegawaiIds[1],  'id_jabatan_tujuan' => 3, 'nilai_total' => 4.65, 'status_validasi' => 'Disetujui', 'detail_kalkulasi' => json_encode(['core' => 4.80, 'secondary' => 4.40]), 'created_at' => $now, 'updated_at' => $now],
            ['id_event' => $eventId2, 'id_user' => $pegawaiIds[4],  'id_jabatan_tujuan' => 3, 'nilai_total' => 4.28, 'status_validasi' => 'Disetujui', 'detail_kalkulasi' => json_encode(['core' => 4.30, 'secondary' => 4.25]), 'created_at' => $now, 'updated_at' => $now],
        ];

        DB::table('tb_hasil_rotasi')->insert($hasilRotasi);

        $this->command->info('===========================================');
        $this->command->info('  SEEDER BERHASIL!');
        $this->command->info('===========================================');
        $this->command->info('  Users     : admin / pimpinan / NIP Kasi (password: password)');
        $this->command->info('  Pegawai   : Login menggunakan NIP masing-masing (password: password123)');
        $this->command->info('  Jabatan   : 6 bidang');
        $this->command->info('  Kriteria  : 6 kriteria (4 arsip + 2 observasi)');
        $this->command->info('  Target    : 36 target profil (6x6)');
        $this->command->info('  Bobot GAP : 9 level');
        $this->command->info('  Arsip     : 5 data (semua pegawai)');
        $this->command->info('  Observasi : 5 data (semua pegawai)');
        $this->command->info('  HasilSPK  : 5 hasil (2 event x beberapa kandidat)');
        $this->command->info('    - 4 Disetujui (tampil di SPT)');
        $this->command->info('    - 3 Menunggu');
        $this->command->info('    - 2 Ditolak');
        $this->command->info('===========================================');
    }
}