<?php

namespace App\Imports;

use App\Models\Siswa;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class SiswaImport implements SkipsOnFailure, ToModel, WithHeadingRow, WithValidation
{
    use SkipsFailures;

    public function model(array $row)
    {
        return new Siswa([
            'nisn' => $row['nisn'] ?? null,
            'nis' => $row['nis'],
            'nama_lengkap' => $row['nama_lengkap'],
            'nama_panggilan' => $row['nama_panggilan'] ?? null,
            'jenis_kelamin' => $row['jenis_kelamin'],
            'tempat_lahir' => $row['tempat_lahir'],
            'tanggal_lahir' => $this->parseDate($row['tanggal_lahir']),
            'agama' => $row['agama'],
            'alamat' => $row['alamat'],
            'rt_rw' => $row['rt_rw'] ?? null,
            'kelurahan' => $row['kelurahan'] ?? null,
            'kecamatan' => $row['kecamatan'] ?? null,
            'kota' => $row['kota'] ?? null,
            'provinsi' => $row['provinsi'] ?? null,
            'kode_pos' => $row['kode_pos'] ?? null,
            'telepon' => $row['telepon'] ?? null,
            'email' => $row['email'] ?? null,
            'anak_ke' => $row['anak_ke'] ?? null,
            'jumlah_saudara' => $row['jumlah_saudara'] ?? null,
            'tinggi_badan' => $row['tinggi_badan'] ?? null,
            'berat_badan' => $row['berat_badan'] ?? null,
            'golongan_darah' => $row['golongan_darah'] ?? null,
            'kebutuhan_khusus' => $row['kebutuhan_khusus'] ?? null,
            'asal_sekolah' => $row['asal_sekolah'] ?? null,
            'tanggal_masuk' => $this->parseDate($row['tanggal_masuk']),
            'status' => $row['status'],
        ]);
    }

    public function rules(): array
    {
        return [
            'nis' => 'required|string|max:20',
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required',
            'agama' => 'required|string|max:50',
            'alamat' => 'required|string',
            'tanggal_masuk' => 'required',
            'status' => 'required|string|max:50',
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            'nis.required' => 'NIS wajib diisi.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib diisi.',
            'jenis_kelamin.in' => 'Jenis kelamin harus L atau P.',
            'tempat_lahir.required' => 'Tempat lahir wajib diisi.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'agama.required' => 'Agama wajib diisi.',
            'alamat.required' => 'Alamat wajib diisi.',
            'tanggal_masuk.required' => 'Tanggal masuk wajib diisi.',
            'status.required' => 'Status wajib diisi.',
        ];
    }

    private function parseDate($value): ?string
    {
        if (empty($value)) {
            return null;
        }

        if (is_numeric($value)) {
            return Date::excelToDateTimeObject($value)->format('Y-m-d');
        }

        try {
            return date('Y-m-d', strtotime($value));
        } catch (\Exception $e) {
            return $value;
        }
    }
}
