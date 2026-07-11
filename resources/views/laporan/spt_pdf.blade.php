<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Perintah Tugas Penugasan Internal Kejaksaan Negeri</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11.5pt;
            line-height: 1.5;
            margin: 20px 40px;
            color: #000;
        }

        .title {
            text-align: center;
            margin-bottom: 25px;
        }
        .title h3 {
            font-size: 13pt;
            text-decoration: underline;
            margin: 0;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .title p {
            margin: 4px 0 0 0;
            font-weight: bold;
        }
        .content {
            margin-bottom: 30px;
        }
        .content table.konsideran {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .content table.konsideran td {
            vertical-align: top;
            padding: 3px 5px;
        }
        .content table.konsideran td.label-col {
            width: 100px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .content table.konsideran td.separator-col {
            width: 15px;
            text-align: center;
        }
        .tabel-pegawai {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            margin-bottom: 15px;
            font-size: 10.5pt;
            page-break-inside: avoid;
        }
        .tabel-pegawai th, .tabel-pegawai td {
            border: 1px solid #000;
            padding: 6px 8px;
        }
        .tabel-pegawai th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-align: center;
            text-transform: uppercase;
        }
        .signature-container {
            width: 100%;
            margin-top: 30px;
            page-break-inside: avoid;
        }
        .signature-box {
            float: right;
            width: 320px;
            text-align: center;
        }
        .signature-box p {
            margin: 0;
        }
        .signature-box .jabatan {
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 65px;
        }
        .signature-box .nama {
            font-weight: bold;
            text-decoration: underline;
        }
        .signature-box .nip {
            font-size: 10pt;
        }
        .clearfix::after {
            content: "";
            clear: both;
            display: table;
        }
        .text-center {
            text-align: center;
        }
        ol, ul {
            margin: 0;
            padding-left: 20px;
        }
        li {
            margin-bottom: 4px;
            text-align: justify;
        }
    </style>
</head>
<body>

    <!-- KOP SURAT RESMI -->
    @include('laporan.partials.kop-surat')

    <!-- JUDUL DOKUMEN -->
    <div class="title">
        <h3>Surat Perintah Tugas</h3>
        <p>Nomor: Prin-{{ rand(100, 999) }}/O.3.10/Cp.2/{{ Carbon\Carbon::now()->format('m/Y') }}</p>
    </div>

    <!-- KONSIDERAN (MENIMBANG & DASAR) -->
    <div class="content">
        <table class="konsideran">
            <tr>
                <td class="label-col">Menimbang</td>
                <td class="separator-col">:</td>
                <td>
                    <ol type="a">
                        <li>bahwa untuk kelancaran pelaksanaan tugas-tugas kedinasan, bantuan personil, serta pelayanan publik di lingkungan Kejaksaan Negeri Banjarmasin, perlu dilakukan penugasan internal pegawai;</li>
                        <li>bahwa Pegawai Negeri Sipil yang namanya tercantum dalam Surat Perintah Tugas ini dinilai cakap dan memenuhi standar kompetensi kriteria untuk melaksanakan tugas penugasan internal tersebut;</li>
                        <li>bahwa untuk kepentingan dinas di atas, perlu diterbitkan Surat Perintah Tugas oleh Kepala Kejaksaan Negeri Banjarmasin.</li>
                    </ol>
                </td>
            </tr>
            <tr>
                <td class="label-col">Dasar</td>
                <td class="separator-col">:</td>
                <td>
                    <ol>
                        <li>Undang-Undang Nomor 11 Tahun 2021 tentang Perubahan atas Undang-Undang Nomor 16 Tahun 2004 tentang Kejaksaan Republik Indonesia;</li>
                        <li>Peraturan Presiden Republik Indonesia Nomor 38 Tahun 2010 tentang Organisasi dan Tata Kerja Kejaksaan Republik Indonesia;</li>
                        <li>Hasil Analisis Kinerja Kriteria dan Rekomendasi Peringkat Sistem Pendukung Keputusan (SPK) Penugasan Internal Pegawai Kejaksaan Negeri Banjarmasin pada Event: {{ $periode }}.</li>
                    </ol>
                </td>
            </tr>
        </table>

        <!-- MEMERINTAHKAN -->
        <div style="text-align: center; font-weight: bold; font-size: 12pt; margin: 25px 0 15px 0; text-transform: uppercase; letter-spacing: 1px; text-decoration: underline;">
            MEMERINTAHKAN:
        </div>

        <table class="konsideran">
            <tr>
                <td class="label-col">Kepada</td>
                <td class="separator-col">:</td>
                <td>Pegawai Negeri Sipil Kejaksaan Negeri Banjarmasin yang namanya tercantum di bawah ini:</td>
            </tr>
        </table>

        <!-- DAFTAR PEGAWAI YANG DITUGASKAN -->
        <table class="tabel-pegawai">
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 25%;">Nama / NIP</th>
                    <th style="width: 20%;">Pangkat / Golongan</th>
                    <th style="width: 25%;">Jabatan Definitif</th>
                    <th style="width: 25%;">Tugas BKO (Penugasan)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($hasilRotasi as $index => $row)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>
                        <strong>{{ $row->pegawai->nama }}</strong><br>
                        NIP. {{ $row->pegawai->nip }}
                    </td>
                    <td class="text-center">
                        {{ $row->pegawai->pangkat }} <br> 
                        ({{ $row->pegawai->golongan }})
                    </td>
                    <td>{{ $row->pegawai->jabatan->nama_jabatan ?? 'Staf / Fungsional' }}</td>
                    <td><strong>{{ $row->jabatan->nama_jabatan }}</strong></td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- UNTUK -->
        <table class="konsideran">
            <tr>
                <td class="label-col">Untuk</td>
                <td class="separator-col">:</td>
                <td>
                    <ol>
                        <li>Melaksanakan tugas kedinasan internal baru pada pos/jabatan tujuan sebagaimana tercantum dalam lajur 5 (lima) tabel di atas terhitung mulai tanggal ditetapkan Surat Perintah Tugas ini;</li>
                        <li>Melaporkan berkala pelaksanaan tugas penugasan internal tersebut kepada Kepala Kejaksaan Negeri Banjarmasin melalui Kasi Langsung;</li>
                        <li>Melaksanakan perintah tugas ini dengan penuh rasa tanggung jawab, disiplin, dan dedikasi kedinasan yang tinggi.</li>
                    </ol>
                </td>
            </tr>
        </table>
    </div>

    <!-- TANDA TANGAN KAJARI -->
    <div class="signature-container clearfix">
        <div class="signature-box">
            <p>Ditetapkan di : Banjarmasin</p>
            <p>Pada tanggal : {{ $tanggal_spt }}</p>
            <p class="jabatan">Kepala Kejaksaan Negeri Banjarmasin,</p>
            
            <p class="nama">HERRY NOVIAN, S.H., M.H.</p>
            <p class="nip">Jaksa Utama Pratama NIP. 19691114 199403 1 002</p>
        </div>
    </div>

</body>
</html>
