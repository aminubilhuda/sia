<?php

namespace Database\Seeders;

use App\Models\Jurusan;
use Illuminate\Database\Seeder;

class JurusanSeeder extends Seeder
{
    public function run(): void
    {
        $jurusans = [
            ['kode' => 'IPA', 'nama' => 'IPA', 'deskripsi' => 'Ilmu Pengetahuan Alam'],
            ['kode' => 'IPS', 'nama' => 'IPS', 'deskripsi' => 'Ilmu Pengetahuan Sosial'],
            ['kode' => 'BHS', 'nama' => 'Bahasa', 'deskripsi' => 'Program Bahasa'],
            ['kode' => 'MM', 'nama' => 'Multimedia', 'deskripsi' => 'Multimedia'],
            ['kode' => 'TKJ', 'nama' => 'Teknik Komputer dan Jaringan', 'deskripsi' => 'TKJ'],
            ['kode' => 'AKL', 'nama' => 'Akuntansi dan Keuangan Lembaga', 'deskripsi' => 'Akuntansi'],
            ['kode' => 'OTKP', 'nama' => 'Otomatisasi dan Tata Kelola Perkantoran', 'deskripsi' => 'OTKP'],
            ['kode' => 'BDP', 'nama' => 'Bisnis Daring dan Pemasaran', 'deskripsi' => 'BDP'],
            ['kode' => 'PH', 'nama' => 'Perhotelan', 'deskripsi' => 'Perhotelan'],
            ['kode' => 'TBG', 'nama' => 'Tata Boga', 'deskripsi' => 'Tata Boga'],
            ['kode' => 'TBS', 'nama' => 'Tata Busana', 'deskripsi' => 'Tata Busana'],
            ['kode' => 'RPL', 'nama' => 'Rekayasa Perangkat Lunak', 'deskripsi' => 'RPL'],
            ['kode' => 'DPIB', 'nama' => 'Desain Permodelan dan Informasi Bangunan', 'deskripsi' => 'DPIB'],
            ['kode' => 'TPM', 'nama' => 'Teknik Pemesinan', 'deskripsi' => 'Teknik Pemesinan'],
            ['kode' => 'TKR', 'nama' => 'Teknik Kendaraan Ringan', 'deskripsi' => 'TKR'],
            ['kode' => 'MIPA', 'nama' => 'MIPA', 'deskripsi' => 'Matematika dan Ilmu Pengetahuan Alam'],
            ['kode' => 'AGAMA', 'nama' => 'Agama', 'deskripsi' => 'Program Keagamaan'],
        ];

        foreach ($jurusans as $data) {
            Jurusan::firstOrCreate(
                ['nama' => $data['nama']],
                $data
            );
        }
    }
}
