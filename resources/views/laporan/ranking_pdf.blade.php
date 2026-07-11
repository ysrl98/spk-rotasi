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
            margin-bottom: 5px;
        }
        .periode-laporan {
            text-align: center;
            font-size: 11pt;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .section-title {
            font-size: 11.5pt;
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
            padding: 8px;
            font-weight: bold;
            text-align: center;
            font-size: 10pt;
            text-transform: uppercase;
        }
        .table-data td {
            border: 1px solid #000;
            padding: 7px 8px;
            font-size: 10pt;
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
    <div class="periode-laporan">EVENT: {{ strtoupper($periode) }}</div>

    <!-- LOOP PER JABATAN TUJUAN -->
    @foreach($hasilRotasi as $id_jabatan => $rows)
        @php
            $jabatan = $rows->first()->jabatan;
        @endphp
        <div class="section-title">Jabatan Tujuan: {{ $jabatan->nama_jabatan ?? 'Jabatan Tidak Diketahui' }}</div>
        <table class="table-data">
            <thead>
                <tr>
                    <th style="width: 12%;">Peringkat</th>
                    <th style="width: 28%;">NIP</th>
                    <th style="width: 35%;">Nama Pegawai</th>
                    <th style="width: 25%;">Nilai Akhir (Total)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rows as $key => $row)
                    <tr style="{{ $key === 0 ? 'background-color: #f0fdf4;' : '' }}">
                        <td class="text-center" style="font-weight: bold;">
                            {{ $key + 1 }}
                            @if($key === 0)
                                <span style="font-size: 8pt; color: #15803d; display: block;">(Rekomendasi)</span>
                            @endif
                        </td>
                        <td class="text-center">{{ $row->pegawai->nip }}</td>
                        <td><strong>{{ $row->pegawai->nama }}</strong></td>
                        <td class="text-center" style="font-weight: bold; font-size: 10.5pt;">
                            {{ number_format($row->nilai_total, 4) }}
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
