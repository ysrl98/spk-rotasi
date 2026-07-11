<!DOCTYPE html>
<html>
<head>
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11pt;
            line-height: 1.4;
            color: #000;
            margin: 0;
            padding: 0;
        }

        .judul-laporan {
            text-align: center;
            font-size: 13pt;
            font-weight: bold;
            text-transform: uppercase;
            text-decoration: underline;
            margin-bottom: 20px;
        }
        .section-title {
            font-size: 11pt;
            font-weight: bold;
            text-transform: uppercase;
            margin-top: 15px;
            margin-bottom: 5px;
        }
        .table-data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            page-break-inside: avoid;
        }
        .table-data th {
            border: 1px solid #000;
            background-color: #f2f2f2;
            padding: 6px 8px;
            font-weight: bold;
            text-align: center;
            font-size: 9.5pt;
            text-transform: uppercase;
        }
        .table-data td {
            border: 1px solid #000;
            padding: 6px 8px;
            font-size: 9.5pt;
        }
        .text-center {
            text-align: center;
        }
        .tanda-tangan-container {
            float: right;
            width: 250px;
            text-align: center;
            margin-top: 20px;
            page-break-inside: avoid;
        }
        .tanda-tangan-jabatan {
            font-weight: bold;
            margin-bottom: 70px;
        }
        .tanda-tangan-nama {
            font-weight: bold;
            text-decoration: underline;
        }
        .tanda-tangan-nip {
            font-size: 10pt;
        }
    </style>
</head>
<body>

    <!-- KOP SURAT RESMI -->
    @include('laporan.partials.kop-surat')

    <!-- JUDUL LAPORAN -->
    <div class="judul-laporan">{{ $title }}</div>

    <!-- LOOPING JABATAN & TARGETNYA -->
    @forelse($jabatans as $key => $j)
        <div class="section-title">{{ $key + 1 }}. Jabatan Tujuan: {{ $j->nama_jabatan }}</div>
        <table class="table-data">
            <thead>
                <tr>
                    <th style="width: 10%;">No</th>
                    <th style="width: 45%;">Kriteria Kompetensi</th>
                    <th style="width: 25%;">Tipe Faktor</th>
                    <th style="width: 20%;">Nilai Target</th>
                </tr>
            </thead>
            <tbody>
                @forelse($j->targetProfil as $idx => $t)
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td>{{ $t->kriteria->nama_kriteria ?? '-' }}</td>
                        <td class="text-center">{{ $t->tipe_faktor }}</td>
                        <td class="text-center" style="font-weight: bold;">{{ $t->nilai_target }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">Belum ada standar kompetensi kriteria yang diatur.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    @empty
        <p class="text-center">Tidak ada data standar kompetensi target jabatan.</p>
    @endforelse

    <!-- TANDA TANGAN (KASUBAG BIN) -->
    <div class="tanda-tangan-container">
        <div>Banjarmasin, {{ $tanggal_cetak }}</div>
        <div class="tanda-tangan-jabatan">
            Kepala Sub Bagian Pembinaan<br>
            Kejaksaan Negeri Banjarmasin,
        </div>
        <div class="tanda-tangan-nama">M. SYARIFUDDIN, S.H., M.H.</div>
        <div class="tanda-tangan-nip">Jaksa Pratama NIP. 19780415 200501 1 002</div>
    </div>

</body>
</html>
