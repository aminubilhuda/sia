<?php

namespace App\Http\Requests;

use App\Http\Traits\TrimsInput;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePembayaranSppRequest extends FormRequest
{
    use TrimsInput;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tagihan_spp_id' => 'required|exists:tagihan_spp,id',
            'siswa_id' => 'required|exists:siswa,id',
            'nomor_kwitansi' => ['required', 'string', 'max:50', Rule::unique('pembayaran_spp', 'nomor_kwitansi')->ignore($this->route('pembayaran_spp'))],
            'tanggal_bayar' => 'required|date',
            'nominal_bayar' => 'required|numeric|min:0',
            'metode_bayar' => 'required|string',
            'bukti_bayar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'catatan' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'tagihan_spp_id.required' => 'Tagihan SPP wajib dipilih.',
            'tagihan_spp_id.exists' => 'Tagihan SPP tidak ditemukan.',
            'siswa_id.required' => 'Siswa wajib dipilih.',
            'siswa_id.exists' => 'Siswa tidak ditemukan.',
            'nomor_kwitansi.required' => 'Nomor kwitansi wajib diisi.',
            'nomor_kwitansi.unique' => 'Nomor kwitansi sudah digunakan.',
            'nomor_kwitansi.max' => 'Nomor kwitansi maksimal 50 karakter.',
            'tanggal_bayar.required' => 'Tanggal bayar wajib diisi.',
            'tanggal_bayar.date' => 'Format tanggal bayar tidak valid.',
            'nominal_bayar.required' => 'Nominal bayar wajib diisi.',
            'nominal_bayar.numeric' => 'Nominal bayar harus berupa angka.',
            'nominal_bayar.min' => 'Nominal bayar minimal 0.',
            'metode_bayar.required' => 'Metode bayar wajib dipilih.',
            'bukti_bayar.image' => 'Bukti bayar harus berupa gambar.',
            'bukti_bayar.mimes' => 'Bukti bayar harus bertipe JPG, JPEG, atau PNG.',
            'bukti_bayar.max' => 'Ukuran bukti bayar maksimal 2MB.',
        ];
    }
}
