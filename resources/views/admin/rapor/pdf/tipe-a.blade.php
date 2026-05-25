<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rapor Hasil Belajar — Kurikulum 2013</title>
    <style>
        @page {
            margin: 20mm;
            size: A4;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Times New Roman', Georgia, serif;
            font-size: 12pt;
            line-height: 1.5;
            color: #111827;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header .logo {
            width: 60px;
            height: 60px;
            margin: 0 auto 8px;
            background: #F97316;
            color: white;
            font-size: 24pt;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
        }

        .header .school-name {
            font-size: 14pt;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 2px;
        }

        .header .school-subtitle {
            font-size: 10pt;
            color: #4B5563;
        }

        .header .title {
            font-size: 13pt;
            font-weight: bold;
            margin-top: 12px;
            text-transform: uppercase;
        }

        .section {
            margin-bottom: 16px;
        }

        .section-title {
            font-size: 11pt;
            font-weight: bold;
            text-transform: uppercase;
            border-bottom: 2px solid #111827;
            padding-bottom: 4px;
            margin-bottom: 8px;
        }

        .info-grid {
            display: flex;
            flex-wrap: wrap;
        }

        .info-item {
            width: 50%;
            margin-bottom: 4px;
            font-size: 10pt;
        }

        .info-label {
            display: inline-block;
            width: 100px;
            color: #4B5563;
        }

        .info-value {
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10pt;
        }

        table th,
        table td {
            border: 1px solid #374151;
            padding: 5px 6px;
            vertical-align: top;
        }

        table th {
            background: #F3F4F6;
            font-weight: bold;
            text-align: center;
            font-size: 9pt;
        }

        table td {
            text-align: center;
        }

        table td.text-left {
            text-align: left;
        }

        .attendance-grid {
            display: flex;
            gap: 8px;
        }

        .attendance-item {
            flex: 1;
            border: 1px solid #374151;
            padding: 6px;
            text-align: center;
        }

        .attendance-item .label {
            font-size: 8pt;
            text-transform: uppercase;
            color: #4B5563;
        }

        .attendance-item .value {
            font-size: 14pt;
            font-weight: bold;
            margin-top: 2px;
        }

        .legend {
            margin-top: 8px;
            font-size: 9pt;
            color: #4B5563;
        }

        .legend span {
            margin-right: 16px;
        }

        .signature-section {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
        }

        .signature-box {
            width: 40%;
            text-align: center;
            font-size: 10pt;
        }

        .signature-box .space {
            height: 60px;
        }

        .signature-box .name {
            font-weight: bold;
            margin-top: 4px;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 9pt;
            color: #6B7280;
            border-top: 1px solid #D1D5DB;
            padding-top: 8px;
        }

        .rapor-status {
            font-size: 8pt;
            color: #6B7280;
            text-align: center;
            margin-top: 6px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">S</div>
        <div class="school-name">{{ $rapor->sekolah?->nama ?? 'Nama Sekolah' }}</div>
        <div class="school-subtitle">{{ $rapor->sekolah?->alamat ?? 'Alamat Sekolah' }}</div>
        <div class="title">RAPOR HASIL BELAJAR — KURIKULUM 2013</div>
    </div>

    <div class="section">
        <div class="section-title">Identitas Siswa</div>
        <div class="info-grid">
            <div class="info-item">
                <span class="info-label">Nama</span>: <span class="info-value">{{ $rapor->siswa?->nama_lengkap ?? '-' }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">NIS / NISN</span>: <span class="info-value">{{ $rapor->siswa?->nis ?? '-' }} / {{ $rapor->siswa?->nisn ?? '-' }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Kelas</span>: <span class="info-value">{{ $rapor->kelas?->nama_kelas ?? '-' }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Semester</span>: <span class="info-value">{{ $rapor->semester }} ({{ $rapor->semester == 1 ? 'Ganjil' : 'Genap' }})</span>
            </div>
            <div class="info-item">
                <span class="info-label">Thn Pelajaran</span>: <span class="info-value">{{ $rapor->tahunPelajaran?->nama ?? '-' }}</span>
            </div>
        </div>
    </div>

    <div class="section">
        <div class="section-title">Data Kehadiran</div>
        <div class="attendance-grid">
            <div class="attendance-item">
                <div class="label">Hadir</div>
                <div class="value">{{ $rapor->total_hadir ?? 0 }}</div>
            </div>
            <div class="attendance-item">
                <div class="label">Sakit</div>
                <div class="value">{{ $rapor->total_sakit ?? 0 }}</div>
            </div>
            <div class="attendance-item">
                <div class="label">Izin</div>
                <div class="value">{{ $rapor->total_izin ?? 0 }}</div>
            </div>
            <div class="attendance-item">
                <div class="label">Alpa</div>
                <div class="value">{{ $rapor->total_alpa ?? 0 }}</div>
            </div>
            <div class="attendance-item">
                <div class="label">Hari Efektif</div>
                <div class="value">{{ $rapor->total_hari_efektif ?? 0 }}</div>
            </div>
        </div>
    </div>

    <div class="section">
        <div class="section-title">Nilai Akademik</div>
        <table>
            <thead>
                <tr>
                    <th rowspan="2" style="width:5%">No</th>
                    <th rowspan="2" style="text-align:left;width:22%">Mata Pelajaran</th>
                    <th rowspan="2" style="width:8%">KKM</th>
                    <th colspan="2" style="width:18%">Pengetahuan</th>
                    <th colspan="2" style="width:18%">Keterampilan</th>
                    <th rowspan="2" style="width:14%">Sikap Spiritual</th>
                    <th rowspan="2" style="width:14%">Sikap Sosial</th>
                </tr>
                <tr>
                    <th style="width:9%">Angka</th>
                    <th style="width:9%">Predikat</th>
                    <th style="width:9%">Angka</th>
                    <th style="width:9%">Predikat</th>
                </tr>
            </thead>
            <tbody>
                @php $kkm = $rapor->templateRapor?->konfigurasi ? (is_string($rapor->templateRapor->konfigurasi) ? (json_decode($rapor->templateRapor->konfigurasi, true)['kkm'] ?? 75) : ($rapor->templateRapor->konfigurasi['kkm'] ?? 75)) : 75; @endphp
                @forelse ($rekapNilai ?? [] as $idx => $item)
                    @php
                        $nilai = $item->nilai_akhir ?? $item->nilai ?? 0;
                        $predikat = $item->predikat ?? ($nilai >= 86 ? 'A' : ($nilai >= 71 ? 'B' : ($nilai >= 56 ? 'C' : 'D')));
                        $nilaiPengetahuan = $item->nilai_pengetahuan ?? $nilai;
                        $nilaiKeterampilan = $item->nilai_keterampilan ?? $nilai;
                        $predPengetahuan = $nilaiPengetahuan >= 86 ? 'A' : ($nilaiPengetahuan >= 71 ? 'B' : ($nilaiPengetahuan >= 56 ? 'C' : 'D'));
                        $predKeterampilan = $nilaiKeterampilan >= 86 ? 'A' : ($nilaiKeterampilan >= 71 ? 'B' : ($nilaiKeterampilan >= 56 ? 'C' : 'D'));
                    @endphp
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td class="text-left">{{ $item->mataPelajaran?->nama ?? '-' }}</td>
                        <td>{{ $kkm }}</td>
                        <td>{{ $nilaiPengetahuan }}</td>
                        <td>{{ $predPengetahuan }}</td>
                        <td>{{ $nilaiKeterampilan }}</td>
                        <td>{{ $predKeterampilan }}</td>
                        <td>{{ $item->sikap_spiritual ?? '-' }}</td>
                        <td>{{ $item->sikap_sosial ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align:center;padding:20px;color:#9CA3AF;">Belum ada data nilai.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="legend">
            <strong>Predikat:</strong>
            <span>A (86–100)</span>
            <span>B (71–85)</span>
            <span>C (56–70)</span>
            <span>D (&lt;56)</span>
        </div>
    </div>

    @if ($rapor->ekstra_kurikuler)
        <div class="section">
            <div class="section-title">Ekstrakurikuler</div>
            <table>
                <thead>
                    <tr>
                        <th style="width:5%">No</th>
                        <th style="text-align:left;width:55%">Kegiatan</th>
                        <th style="width:40%">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @php $ekskulData = is_string($rapor->ekstra_kurikuler) ? json_decode($rapor->ekstra_kurikuler, true) : $rapor->ekstra_kurikuler; @endphp
                    @forelse ($ekskulData ?? [] as $idx => $eks)
                        <tr>
                            <td>{{ $idx + 1 }}</td>
                            <td class="text-left">{{ $eks['nama'] ?? $eks['kegiatan'] ?? '-' }}</td>
                            <td>{{ $eks['keterangan'] ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" style="text-align:center;padding:10px;color:#9CA3AF;">Tidak ada data ekstrakurikuler.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif

    @if ($rapor->catatan_wali_kelas)
        <div class="section">
            <div class="section-title">Catatan Wali Kelas</div>
            <p style="font-size:10pt;white-space:pre-line;">{{ $rapor->catatan_wali_kelas }}</p>
        </div>
    @endif

    @if ($rapor->prestasi)
        <div class="section">
            <div class="section-title">Prestasi</div>
            <p style="font-size:10pt;white-space:pre-line;">{{ $rapor->prestasi }}</p>
        </div>
    @endif

    <div class="signature-section">
        <div class="signature-box">
            <p>Mengetahui,</p>
            <p>Orang Tua / Wali</p>
            <div class="space"></div>
            <p>_________________________</p>
        </div>
        <div class="signature-box">
            @if ($rapor->tanggal_terbit)
                <p>{{ $rapor->sekolah?->kota ?? 'Kota' }}, {{ \Carbon\Carbon::parse($rapor->tanggal_terbit)->isoFormat('D MMMM Y') }}</p>
            @else
                <p>{{ $rapor->sekolah?->kota ?? 'Kota' }}, ____________</p>
            @endif
            <p>Wali Kelas</p>
            <div class="space"></div>
            <p class="name">{{ $rapor->kelas?->waliKelas?->nama_lengkap ?? '_________________________' }}</p>
            @if ($rapor->kelas?->waliKelas?->nip)
                <p style="font-size:9pt;">NIP. {{ $rapor->kelas?->waliKelas->nip }}</p>
            @endif
        </div>
    </div>

    <div class="footer">
        <p>Dokumen ini digenerate secara elektronik dari sistem SIAKAD.</p>
        <p>Rapor ini sah tanpa tanda tangan basah.</p>
    </div>
    <div class="rapor-status">
        Status: {{ $rapor->status }} | ID: {{ $rapor->id }}
    </div>
</body>
</html>
