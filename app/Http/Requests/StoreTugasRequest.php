<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTugasRequest extends FormRequest
{
    /**
     * Semua pengunjung boleh menambah tugas (tidak ada login).
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi tambah tugas.
     *
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'nama_tugas' => ['required', 'string', 'max:255'],
            'mata_kuliah' => ['required', 'string', 'max:255'],
            'deadline' => ['required', 'date'],
            'estimasi_pengerjaan' => ['required', 'integer', 'between:1,24'],
        ];
    }

    /**
     * Pesan kesalahan dalam bahasa Indonesia.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama_tugas.required' => 'Nama tugas wajib diisi.',
            'nama_tugas.string' => 'Nama tugas harus berupa teks.',
            'nama_tugas.max' => 'Nama tugas maksimal 255 karakter.',

            'mata_kuliah.required' => 'Mata kuliah wajib diisi.',
            'mata_kuliah.string' => 'Mata kuliah harus berupa teks.',
            'mata_kuliah.max' => 'Mata kuliah maksimal 255 karakter.',

            'deadline.required' => 'Deadline wajib diisi.',
            'deadline.date' => 'Deadline harus berupa tanggal dan jam yang valid.',

            'estimasi_pengerjaan.required' => 'Estimasi pengerjaan wajib diisi.',
            'estimasi_pengerjaan.integer' => 'Estimasi pengerjaan harus bilangan bulat dalam jam (tanpa desimal).',
            'estimasi_pengerjaan.between' => 'Estimasi pengerjaan harus antara 1 sampai 24 jam.',
        ];
    }

    /**
     * Nama atribut yang ramah untuk pesan kesalahan.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'nama_tugas' => 'nama tugas',
            'mata_kuliah' => 'mata kuliah',
            'deadline' => 'deadline',
            'estimasi_pengerjaan' => 'estimasi pengerjaan',
        ];
    }
}
