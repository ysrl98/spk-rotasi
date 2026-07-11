<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Jabatan;
use App\Models\TargetProfil;
use App\Models\Arsip;
use App\Models\Observasi;
use App\Models\HasilRotasi;
use App\Models\Kriteria;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /**
     * Menampilkan Dashboard Master Laporan dengan Pratinjau Data
     */
    public function index(Request $request)
    {
        // Ambil semua periode aktif yang unik dari hasil rotasi untuk filter dropdown
        $periodes = HasilRotasi::join('tb_event_penugasan', 'tb_hasil_rotasi.id_event', '=', 'tb_event_penugasan.id')
            ->select('tb_event_penugasan.judul_event as nama_periode', 'tb_hasil_rotasi.id_event as id_event')
            ->groupBy('tb_hasil_rotasi.id_event', 'tb_event_penugasan.judul_event')
            ->orderByRaw('MAX(tb_hasil_rotasi.id) DESC')
            ->get();

        // Gunakan periode teratas sebagai default jika parameter tidak diisi
        $selectedPeriodeId = $request->get('periode') ?? ($periodes->first()->id_event ?? null);
        
        $selectedPeriodeName = 'Belum Ada Event';
        if ($selectedPeriodeId) {
            $selectedPeriodeObj = \App\Models\EventPenugasan::find($selectedPeriodeId);
            $selectedPeriodeName = $selectedPeriodeObj ? $selectedPeriodeObj->judul_event : 'Event Tidak Diketahui';
        }

        // === DATA PRATINJAU UNTUK SETIAP TAB LAPORAN ===

        // Tab 1: Nominatif Pegawai
        $dataPegawai = User::where('role', 'Pegawai')->with('jabatan')->orderBy('nama', 'asc')->get();

        // Tab 2: Peta Jabatan
        $dataJabatan = Jabatan::orderBy('nama_jabatan', 'asc')->get();

        // Tab 3: Standar Kompetensi Target
        $dataTarget = Jabatan::with('targetProfil.kriteria')->orderBy('nama_jabatan', 'asc')->get();

        // Tab 4: Rekap Arsip
        $dataArsip = User::where('role', 'Pegawai')->with(['arsip', 'jabatan'])->orderBy('nama', 'asc')->get();

        // Tab 5: Rekap Observasi
        $dataObservasi = User::where('role', 'Pegawai')->with(['observasi', 'jabatan'])->orderBy('nama', 'asc')->get();

        // Tab 6: Detail SPK (berdasarkan event)
        $dataDetailSpk = HasilRotasi::with(['user.jabatan', 'jabatan'])
            ->where('id_event', $selectedPeriodeId)
            ->get()
            ->groupBy('id_jabatan_tujuan');

        // Tab 7: Rekomendasi Peringkat (berdasarkan event)
        $dataRanking = HasilRotasi::with(['user.jabatan', 'jabatan'])
            ->where('id_event', $selectedPeriodeId)
            ->orderBy('id_jabatan_tujuan')
            ->orderByDesc('nilai_total')
            ->get()
            ->groupBy('id_jabatan_tujuan');

        // Tab 8: SPT Penugasan (berdasarkan event)
        $dataSpt = HasilRotasi::with(['user.jabatan', 'jabatan'])
            ->where('id_event', $selectedPeriodeId)
            ->whereIn('status_validasi', ['Disetujui', 'Dieksekusi'])
            ->get();

        return view('laporan.index', compact(
            'periodes', 'selectedPeriodeId', 'selectedPeriodeName',
            'dataPegawai', 'dataJabatan', 'dataTarget',
            'dataArsip', 'dataObservasi',
            'dataDetailSpk', 'dataRanking', 'dataSpt'
        ));
    }

    /**
     * 1. Cetak Laporan Daftar Nominatif Pegawai
     */
    public function pegawai(Request $request)
    {
        $pegawais = User::where('role', 'Pegawai')->with('jabatan')->orderBy('nama', 'asc')->get();
        $tanggal_cetak = Carbon::now()->locale('id')->translatedFormat('d F Y');
        
        $data = [
            'pegawais' => $pegawais,
            'tanggal_cetak' => $tanggal_cetak,
            'title' => 'Laporan Daftar Nominatif Pegawai'
        ];

        $pdf = Pdf::loadView('laporan.pegawai_pdf', $data);
        $pdf->setPaper('a4', 'portrait');
        return $pdf->stream('Laporan_Daftar_Nominatif_Pegawai.pdf');
    }

    /**
     * 2. Cetak Laporan Peta Jabatan
     */
    public function jabatan(Request $request)
    {
        $jabatans = Jabatan::orderBy('nama_jabatan', 'asc')->get();
        $tanggal_cetak = Carbon::now()->locale('id')->translatedFormat('d F Y');

        $data = [
            'jabatans' => $jabatans,
            'tanggal_cetak' => $tanggal_cetak,
            'title' => 'Laporan Peta Jabatan & Kuota Formasi'
        ];

        $pdf = Pdf::loadView('laporan.jabatan_pdf', $data);
        $pdf->setPaper('a4', 'portrait');
        return $pdf->stream('Laporan_Peta_Jabatan_Kejari.pdf');
    }

    /**
     * 3. Cetak Laporan Standar Kompetensi Target Jabatan
     */
    public function target(Request $request)
    {
        $jabatans = Jabatan::with('targetProfil.kriteria')->orderBy('nama_jabatan', 'asc')->get();
        $tanggal_cetak = Carbon::now()->locale('id')->translatedFormat('d F Y');

        $data = [
            'jabatans' => $jabatans,
            'tanggal_cetak' => $tanggal_cetak,
            'title' => 'Laporan Standar Kompetensi Target Jabatan'
        ];

        $pdf = Pdf::loadView('laporan.target_pdf', $data);
        $pdf->setPaper('a4', 'portrait');
        return $pdf->stream('Laporan_Standar_Kompetensi_Target_Jabatan.pdf');
    }

    /**
     * 4. Cetak Laporan Rekapitulasi Nilai Arsip Pegawai
     */
    public function arsip(Request $request)
    {
        $pegawais = User::where('role', 'Pegawai')->with('arsip')->orderBy('nama', 'asc')->get();
        $tanggal_cetak = Carbon::now()->locale('id')->translatedFormat('d F Y');

        $data = [
            'pegawais' => $pegawais,
            'tanggal_cetak' => $tanggal_cetak,
            'title' => 'Laporan Rekapitulasi Nilai Arsip Pegawai'
        ];

        $pdf = Pdf::loadView('laporan.arsip_pdf', $data);
        $pdf->setPaper('a4', 'portrait');
        return $pdf->stream('Laporan_Rekap_Nilai_Arsip_Pegawai.pdf');
    }

    /**
     * 5. Cetak Laporan Rekapitulasi Hasil Observasi Pegawai
     */
    public function observasi(Request $request)
    {
        $pegawais = User::where('role', 'Pegawai')->with('observasi')->orderBy('nama', 'asc')->get();
        $tanggal_cetak = Carbon::now()->locale('id')->translatedFormat('d F Y');

        $data = [
            'pegawais' => $pegawais,
            'tanggal_cetak' => $tanggal_cetak,
            'title' => 'Laporan Rekapitulasi Hasil Observasi Pegawai'
        ];

        $pdf = Pdf::loadView('laporan.observasi_pdf', $data);
        $pdf->setPaper('a4', 'portrait');
        return $pdf->stream('Laporan_Rekap_Nilai_Observasi_Pegawai.pdf');
    }

    /**
     * 6. Cetak Laporan Lampiran Detail Perhitungan SPK
     */
    public function detailSpk(Request $request)
    {
        $periodeId = $request->get('periode');
        if (!$periodeId) {
            $periodeId = HasilRotasi::orderBy('id', 'desc')->value('id_event');
        }

        $hasilRotasi = HasilRotasi::with(['user.jabatan', 'jabatan', 'eventPenugasan'])
            ->where('id_event', $periodeId)
            ->get()
            ->groupBy('id_jabatan_tujuan');

        if ($hasilRotasi->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada data perhitungan SPK untuk event: ' . ($periodeId ?? '-'));
        }

        $tanggal_cetak = Carbon::now()->locale('id')->translatedFormat('d F Y');

        $periodeName = $hasilRotasi->first() ? $hasilRotasi->first()->first()->eventPenugasan->judul_event : 'Event Tidak Diketahui';

        $data = [
            'hasilRotasi' => $hasilRotasi,
            'periode' => $periodeName,
            'tanggal_cetak' => $tanggal_cetak,
            'title' => 'Laporan Detail Perhitungan SPK Profile Matching'
        ];

        $pdf = Pdf::loadView('laporan.detail_spk_pdf', $data);
        $pdf->setPaper('a4', 'landscape');
        return $pdf->stream('Laporan_Detail_Perhitungan_SPK_' . str_replace(' ', '_', $periodeName) . '.pdf');
    }

    /**
     * 7. Cetak Laporan Peringkat Rekomendasi Penugasan
     */
    public function ranking(Request $request)
    {
        $periodeId = $request->get('periode');
        if (!$periodeId) {
            $periodeId = HasilRotasi::orderBy('id', 'desc')->value('id_event');
        }

        $hasilRotasi = HasilRotasi::with(['user.jabatan', 'jabatan', 'eventPenugasan'])
            ->where('id_event', $periodeId)
            ->orderBy('id_jabatan_tujuan')
            ->orderByDesc('nilai_total')
            ->get()
            ->groupBy('id_jabatan_tujuan');

        if ($hasilRotasi->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada data rekomendasi peringkat untuk event: ' . ($periodeId ?? '-'));
        }

        $tanggal_cetak = Carbon::now()->locale('id')->translatedFormat('d F Y');

        $periodeName = $hasilRotasi->first() ? $hasilRotasi->first()->first()->eventPenugasan->judul_event : 'Event Tidak Diketahui';

        $data = [
            'hasilRotasi' => $hasilRotasi,
            'periode' => $periodeName,
            'tanggal_cetak' => $tanggal_cetak,
            'title' => 'Laporan Rekomendasi Peringkat Penugasan Pegawai'
        ];

        $pdf = Pdf::loadView('laporan.ranking_pdf', $data);
        $pdf->setPaper('a4', 'portrait');
        return $pdf->stream('Laporan_Rekomendasi_Peringkat_SPK_' . str_replace(' ', '_', $periodeName) . '.pdf');
    }

    /**
     * 8. Cetak Surat Perintah Tugas (SPT) Penugasan/Penempatan Internal (Massal)
     */
    public function cetakSPT(Request $request)
    {
        $periodeId = $request->get('periode');
        if (!$periodeId) {
            $periodeId = HasilRotasi::orderBy('id', 'desc')->value('id_event');
        }

        $hasilRotasi = HasilRotasi::with(['user.jabatan', 'jabatan', 'eventPenugasan'])
            ->where('id_event', $periodeId)
            ->whereIn('status_validasi', ['Disetujui', 'Dieksekusi'])
            ->get();

        if ($hasilRotasi->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada data penugasan yang disetujui/dieksekusi untuk dicetak SPT.');
        }

        $periodeName = $hasilRotasi->first()->eventPenugasan->judul_event;

        $data = [
            'tanggal_spt' => Carbon::now()->locale('id')->translatedFormat('d F Y'),
            'hasilRotasi' => $hasilRotasi,
            'periode' => $periodeName
        ];

        $pdf = Pdf::loadView('laporan.spt_pdf', $data);
        $pdf->setPaper('a4', 'portrait');

        return $pdf->stream('SPT_Penugasan_Internal_Pegawai_' . str_replace(' ', '_', $periodeName) . '.pdf');
    }

    /**
     * 9. Cetak SPT Individu (Admin/Pimpinan mencetak SPT untuk 1 pegawai berdasarkan ID HasilRotasi)
     */
    public function cetakSptIndividu($id)
    {
        $hasil = HasilRotasi::with(['user.jabatan', 'jabatan', 'eventPenugasan'])
            ->whereIn('status_validasi', ['Disetujui', 'Dieksekusi'])
            ->findOrFail($id);

        $data = [
            'tanggal_spt' => Carbon::now()->locale('id')->translatedFormat('d F Y'),
            'hasilRotasi' => collect([$hasil]),
            'periode' => $hasil->eventPenugasan->judul_event
        ];

        $pdf = Pdf::loadView('laporan.spt_pdf', $data);
        $pdf->setPaper('a4', 'portrait');

        $namaFile = 'SPT_' . str_replace(' ', '_', $hasil->user->nama) . '.pdf';
        return $pdf->stream($namaFile);
    }

    /**
     * 10. Cetak SPT Mandiri (Pegawai mengunduh SPT miliknya sendiri)
     */
    public function cetakSptSaya(Request $request)
    {
        $user = \Illuminate\Support\Facades\Auth::user();

        if ($user->role !== 'Pegawai') {
            return redirect()->back()->with('error', 'Hanya pegawai yang dapat mencetak SPT.');
        }

        $hasil = HasilRotasi::with(['user.jabatan', 'jabatan', 'eventPenugasan'])
            ->where('id_user', $user->id)
            ->whereIn('status_validasi', ['Disetujui', 'Dieksekusi'])
            ->orderBy('id', 'desc')
            ->first();

        if (!$hasil) {
            return redirect()->back()->with('error', 'Anda belum memiliki SPT yang sudah divalidasi oleh Pimpinan.');
        }

        $data = [
            'tanggal_spt' => Carbon::now()->locale('id')->translatedFormat('d F Y'),
            'hasilRotasi' => collect([$hasil]),
            'periode' => $hasil->eventPenugasan->judul_event
        ];

        $pdf = Pdf::loadView('laporan.spt_pdf', $data);
        $pdf->setPaper('a4', 'portrait');

        return $pdf->stream('SPT_Saya_' . str_replace(' ', '_', $user->nama) . '.pdf');
    }
}
