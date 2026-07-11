{{-- 
    Kop Surat Resmi Kejaksaan Negeri Banjarmasin
    @include('laporan.partials.kop-surat')
--}}

<style>
    .kop-surat-resmi {
        width: 100%;
        border-bottom: 4px solid #000;
        padding-bottom: 10px;
        margin-bottom: 20px;
        position: relative;
    }
    .kop-surat-resmi::after {
        content: '';
        display: block;
        border-bottom: 1.5px solid #000;
        margin-top: 2px;
    }
    .kop-surat-resmi table {
        width: 100%;
        border-collapse: collapse;
    }
    .kop-surat-resmi .logo-cell {
        width: 90px;
        vertical-align: middle;
        text-align: center;
        padding-right: 12px;
    }
    .kop-surat-resmi .logo-cell img {
        width: 75px;
        height: auto;
    }
    .kop-surat-resmi .text-cell {
        vertical-align: middle;
        text-align: center;
    }
    .kop-surat-resmi .spacer-cell {
        width: 90px;
    }
    .kop-instansi-atas {
        font-family: 'Times New Roman', Times, serif;
        font-size: 12pt;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin: 0;
        line-height: 1.3;
        color: #000;
    }
    .kop-instansi-induk {
        font-family: 'Times New Roman', Times, serif;
        font-size: 13pt;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin: 2px 0;
        line-height: 1.3;
        color: #000;
    }
    .kop-instansi-utama {
        font-family: 'Times New Roman', Times, serif;
        font-size: 17pt;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin: 3px 0;
        line-height: 1.2;
        color: #000;
    }
    .kop-alamat {
        font-family: 'Times New Roman', Times, serif;
        font-size: 9pt;
        font-style: italic;
        margin: 4px 0 0 0;
        line-height: 1.3;
        color: #333;
    }
</style>

<div class="kop-surat-resmi">
    <table>
        <tr>
            <td class="logo-cell">
                <img src="{{ public_path('img/logo.png') }}" alt="Logo Kejaksaan RI">
            </td>
            <td class="text-cell">
                <div class="kop-instansi-atas">Kejaksaan Republik Indonesia</div>
                <div class="kop-instansi-induk">Kejaksaan Tinggi Kalimantan Selatan</div>
                <div class="kop-instansi-utama">Kejaksaan Negeri Banjarmasin</div>
                <div class="kop-alamat">
                    Jl. Lambung Mangkurat No. 1 Banjarmasin 70111 &bull; Telp. (0511) 3352011 &bull; Fax. (0511) 3352012
                    <br>Email: kejari.banjarmasin@kejaksaan.go.id &bull; Website: www.kejari-banjarmasin.go.id
                </div>
            </td>
            <td class="spacer-cell"></td>
        </tr>
    </table>
</div>
