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
        .table-data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .table-data th {
            border: 1px solid #000;
            background-color: #f2f2f2;
            padding: 8px;
            font-weight: bold;
            text-align: center;
            font-size: 9.5pt;
            text-transform: uppercase;
        }
        .table-data td {
            border: 1px solid #000;
            padding: 7px 8px;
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

    <!-- TABEL DATA -->
    <table class="table-data">
        <thead>
            <tr>
                <th style="width: 5%;" rowspan="2">No</th>
                <th style="width: 18%;" rowspan="2">NIP</th>
                <th style="width: 32%;" rowspan="2">Nama Pegawai</th>
                <th colspan="4" style="width: 32%;">Kriteria Arsip (Objektif)</th>
                <th style="width: 13%;" rowspan="2">Status</th>
            </tr>
            <tr>
                <th style="width: 8%;">Pend.</th>
                <th style="width: 8%;">Masa K.</th>
                <th style="width: 8%;">SKP</th>
                <th style="width: 8%;">Disp.</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pegawais as $key => $p)
                @php
                    $isLengkap = $p->arsip 
                        && $p->arsip->nilai_pendidikan > 0 
                        && $p->arsip->nilai_masa_kerja > 0 
                        && $p->arsip->nilai_skp > 0 
                        && $p->arsip->nilai_disiplin > 0;
                @endphp
                <tr>
                    <td class="text-center">{{ $key + 1 }}</td>
                    <td class="text-center">{{ $p->nip }}</td>
                    <td><strong>{{ $p->nama }}</strong></td>
                    <td class="text-center">{{ $p->arsip->nilai_pendidikan ?? '-' }}</td>
                    <td class="text-center">{{ $p->arsip->nilai_masa_kerja ?? '-' }}</td>
                    <td class="text-center">{{ $p->arsip->nilai_skp ?? '-' }}</td>
                    <td class="text-center">{{ $p->arsip->nilai_disiplin ?? '-' }}</td>
                    <td class="text-center" style="font-weight: bold; color: {{ $isLengkap ? '#047857' : '#b91c1c' }}">
                        {{ $isLengkap ? 'LENGKAP' : 'KOSONG' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">Tidak ada data rekap nilai arsip.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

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
