<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Surat Permohonan — {{ $permintaan->kode_tiket }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" crossorigin="anonymous">
    <style>
        body {
            background-color: #E5E7EB;
            font-family: "Times New Roman", Times, serif;
            color: #111827;
        }
        .sheet-a4 {
            background: #FFFFFF;
            max-width: 210mm;
            min-height: 297mm;
            margin: 1.5rem auto;
            padding: 20mm 22mm;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }
        .kop-surat {
            border-bottom: 3px double #111827;
            padding-bottom: 10px;
            margin-bottom: 20px;
            text-align: center;
        }
        .toolbar-print {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            max-width: 210mm;
            margin: 1rem auto 0;
        }
        @media print {
            body {
                background: #FFFFFF;
            }
            .no-print {
                display: none !important;
            }
            .sheet-a4 {
                margin: 0;
                padding: 0;
                box-shadow: none;
                max-width: 100%;
                min-height: auto;
            }
        }
    </style>
</head>
<body>
<div class="toolbar-print d-flex justify-content-between align-items-center gap-2 px-2 no-print">
    <a href="{{ route('permintaan.show', $permintaan) }}" class="btn btn-light border text-dark btn-sm shadow-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Detail
    </a>
    <button type="button" onclick="window.print()" class="btn btn-primary btn-sm shadow-sm">
        <i class="bi bi-printer me-1"></i> Cetak / Simpan PDF
    </button>
</div>

<div class="sheet-a4">
    <div class="kop-surat">
        <div style="font-size: 13pt; font-weight: bold; letter-spacing: 0.5px;">PEMERINTAH KABUPATEN LAMPUNG UTARA</div>
        <div style="font-size: 15pt; font-weight: bold;">{{ strtoupper($permintaan->perangkatDaerah?->nama ?? 'PERANGKAT DAERAH') }}</div>
        <div style="font-size: 10pt;">Sistem Pengelolaan Permintaan Pengembangan Aplikasi (SIPAD) — Diskominfo Lampung Utara</div>
    </div>

    <div class="text-center mb-4">
        <div style="font-size: 13pt; font-weight: bold; text-decoration: underline;">SURAT PERMOHONAN PENGEMBANGAN APLIKASI</div>
        <div style="font-size: 11pt;">Nomor Tiket: <strong>{{ $permintaan->kode_tiket }}</strong></div>
    </div>

    <p style="font-size: 11.5pt; line-height: 1.6; text-align: justify;">
        Dengan hormat, bersama surat ini kami mengajukan permohonan pengembangan/layanan aplikasi perangkat daerah dengan rincian sebagai berikut:
    </p>

    <table class="table table-bordered table-sm mb-4" style="font-size: 11pt;">
        <tbody>
            <tr>
                <th style="width: 32%; background-color: #F9FAFB;">Kode Tiket</th>
                <td><strong>{{ $permintaan->kode_tiket }}</strong></td>
            </tr>
            <tr>
                <th style="background-color: #F9FAFB;">Perangkat Daerah</th>
                <td>{{ $permintaan->perangkatDaerah?->nama ?? '-' }} ({{ $permintaan->perangkatDaerah?->kode ?? '-' }})</td>
            </tr>
            <tr>
                <th style="background-color: #F9FAFB;">Nama Pemohon</th>
                <td>{{ $permintaan->pemohon?->name ?? '-' }}</td>
            </tr>
            <tr>
                <th style="background-color: #F9FAFB;">Judul Permintaan</th>
                <td><strong>{{ $permintaan->judul }}</strong></td>
            </tr>
            <tr>
                <th style="background-color: #F9FAFB;">Jenis Layanan</th>
                <td>{{ $permintaan->jenis->label() }}</td>
            </tr>
            <tr>
                <th style="background-color: #F9FAFB;">Tanggal Pengajuan</th>
                <td>{{ $permintaan->created_at?->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i') }} WIB</td>
            </tr>
            <tr>
                <th style="background-color: #F9FAFB;">Target Selesai</th>
                <td>{{ $permintaan->target_selesai?->translatedFormat('d F Y') }}</td>
            </tr>
            <tr>
                <th style="background-color: #F9FAFB;">Status Terakhir</th>
                <td><strong>{{ $permintaan->status->label() }}</strong></td>
            </tr>
            <tr>
                <th style="background-color: #F9FAFB;">Prioritas &amp; Developer</th>
                <td>
                    {{ $permintaan->prioritas?->label() ?? 'Belum ditetapkan' }}
                    &middot;
                    {{ $permintaan->developer?->name ?? 'Belum ditugaskan' }}
                </td>
            </tr>
        </tbody>
    </table>

    <div class="mb-3" style="font-size: 11pt;">
        <div class="fw-bold mb-1">Deskripsi Kebutuhan:</div>
        <div class="border p-3" style="white-space: pre-line; background-color: #FCFCFD;">{{ $permintaan->deskripsi }}</div>
    </div>

    @if ($permintaan->alasan_penolakan)
        <div class="mb-3" style="font-size: 11pt;">
            <div class="fw-bold text-danger mb-1">Alasan Penolakan:</div>
            <div class="border border-danger p-3 text-danger">{{ $permintaan->alasan_penolakan }}</div>
        </div>
    @endif

    @if ($permintaan->lampiran->isNotEmpty())
        <div class="mb-4" style="font-size: 10.5pt;">
            <div class="fw-bold mb-1">Daftar Berkas Lampiran:</div>
            <ol class="mb-0">
                @foreach ($permintaan->lampiran as $file)
                    <li>{{ $file->nama_asli }} ({{ number_format($file->ukuran / 1024, 1) }} KB)</li>
                @endforeach
            </ol>
        </div>
    @endif

    <div class="row mt-5 pt-3" style="font-size: 11pt;">
        <div class="col-6 text-center">
            <div>Mengetahui,</div>
            <div>Admin / Pengelola Diskominfo</div>
            <div style="height: 64px;"></div>
            <div class="fw-bold text-decoration-underline">__________________________</div>
            <div class="small">Dinas Komunikasi dan Informatika</div>
        </div>
        <div class="col-6 text-center">
            <div>Lampung Utara, {{ now()->timezone('Asia/Jakarta')->translatedFormat('d F Y') }}</div>
            <div>Pemohon / Operator Instansi,</div>
            <div style="height: 64px;"></div>
            <div class="fw-bold text-decoration-underline">{{ $permintaan->pemohon?->name ?? '__________________________' }}</div>
            <div class="small">{{ $permintaan->perangkatDaerah?->nama ?? '-' }}</div>
        </div>
    </div>
</div>
</body>
</html>
