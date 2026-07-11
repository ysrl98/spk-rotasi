<!DOCTYPE html>
<html>
<head>
    <title>{{ $title }}</title>
    <style>
        @page {
            margin: 1.2cm 1.5cm;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 10pt;
            line-height: 1.3;
            color: #000;
            margin: 0;
            padding: 0;
        }

        .judul-laporan {
            text-align: center;
            font-size: 12pt;
            font-weight: bold;
            text-transform: uppercase;
            text-decoration: underline;
            margin-bottom: 5px;
        }
        .periode-laporan {
            text-align: center;
            font-size: 10.5pt;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .section-title {
            font-size: 10.5pt;
            font-weight: bold;
            text-transform: uppercase;
            margin-top: 15px;
            margin-bottom: 6px;
        }
        .table-data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
            page-break-inside: avoid;
        }
        .table-data th {
            border: 1px solid #000;
            background-color: #f2f2f2;
            padding: 6px;
            font-weight: bold;
            text-align: center;
            font-size: 8.5pt;
            text-transform: uppercase;
        }
        .table-data td {
            border: 1px solid #000;
            padding: 6px;
            font-size: 8.5pt;
        }
        .text-center {
            text-align: center;
        }
        .tanda-tangan-container {
            float: right;
            width: 250px;
            text-align: center;
            margin-top: 15px;
            page-break-inside: avoid;
        }
        .tanda-tangan-jabatan {
            font-weight: bold;
            margin-bottom: 60px;
        }
        .tanda-tangan-nama {
            font-weight: bold;
            text-decoration: underline;
        }
        .tanda-tangan-nip {
            font-size: 9pt;
        }
        .kriteria-list {
            list-style-type: none;
            margin: 0;
            padding: 0;
        }
        .kriteria-item {
            margin-bottom: 2px;
            border-bottom: 1px dashed #ddd;
            padding-bottom: 2px;
        }
        .kriteria-item:last-child {
            border-bottom: none;
        }
    </style>
</head>
<body>

    <!-- KOP SURAT RESMI -->
    @include('laporan.partials.kop-surat')

    <!-- JUDUL LAPORAN -->
    <div class="judul-laporan">{{ $title }}</div>
    <div class="periode-laporan">EVENT: {{ strtoupper($periode) }}</div>

    <!-- LOOP PER JABATAN TUJUAN -->
    @foreach($hasilRotasi as $id_jabatan => $rows)
        @php
            $jabatan = $rows->first()->jabatan;
        @endphp
        <div class="section-title">Jabatan Sasaran Penugasan: {{ $jabatan->nama_jabatan ?? 'Jabatan Tidak Diketahui' }}</div>
        
        <table class="table-data">
            <thead>
                <tr>
                    <th style="width: 4%;">No</th>
                    <th style="width: 20%;">Nama & NIP Kandidat</th>
                    <th style="width: 44%;">Detail Nilai Kompetensi, GAP & Bobot Kriteria</th>
                    <th style="width: 8%;">Nilai Core (CF)</th>
                    <th style="width: 8%;">Nilai Sec. (SF)</th>
                    <th style="width: 16%;">Hasil Total & Rumus Akhir</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rows as $key => $row)
                    <tr>
                        <td class="text-center">{{ $key + 1 }}</td>
                        <td>
                            <strong>{{ $row->pegawai->nama }}</strong><br>
                            NIP. {{ $row->pegawai->nip }}
                        </td>
                        <td>
                            @if(isset($row->detail_kalkulasi['kriteria']))
                                <div class="kriteria-list">
                                    @foreach($row->detail_kalkulasi['kriteria'] as $k)
                                        <div class="kriteria-item">
                                            <strong>{{ $k['nama_kriteria'] }}</strong> ({{ $k['tipe_faktor'] }}): 
                                            Riil = {{ $k['nilai_riil'] }} | Target = {{ $k['nilai_target'] }} | 
                                            GAP = {{ $k['gap'] }} | <strong>Bobot = {{ $k['bobot'] }}</strong>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-center">-</span>
                            @endif
                        </td>
                        <td class="text-center" style="font-weight: bold;">
                            {{ $row->detail_kalkulasi['ncf'] ?? '-' }}
                        </td>
                        <td class="text-center" style="font-weight: bold;">
                            {{ $row->detail_kalkulasi['nsf'] ?? '-' }}
                        </td>
                        <td>
                            <strong>Total: {{ number_format($row->nilai_total, 2) }}</strong><br>
                            <span style="font-size: 7.5pt; color: #555;">
                                {{ $row->detail_kalkulasi['rumus_akhir'] ?? '-' }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endforeach

    <!-- TANDA TANGAN (KAJARI) -->
    <div class="tanda-tangan-container">
        <div>Banjarmasin, {{ $tanggal_cetak }}</div>
        <div class="tanda-tangan-jabatan">
            Kepala Kejaksaan Negeri Banjarmasin,
        </div>
        <div class="tanda-tangan-nama">HERRY NOVIAN, S.H., M.H.</div>
        <div class="tanda-tangan-nip">Jaksa Utama Pratama NIP. 19691114 199403 1 002</div>
    </div>

</body>
</html>
