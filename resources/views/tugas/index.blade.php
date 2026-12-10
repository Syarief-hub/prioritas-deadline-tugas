@extends('layouts.app')

@section('judul', 'Prioritas Tugas')

@section('konten')
    <header class="hero">
        <p class="merek">Aplikasi Tugas Kuliah</p>
        <h1>Prioritas Tugas</h1>
        <p class="keterangan">
            Mahasiswa sering punya banyak tugas dari mata kuliah berbeda dengan deadline yang berdekatan.
            Halaman ini menghitung waktu mulai paling lambat setiap tugas (deadline dikurangi estimasi
            pengerjaan), mengurutkannya dari yang paling mendesak, lalu menandai tugas yang harus
            dikerjakan lebih dulu.
        </p>
    </header>

    @if (session('sukses'))
        <div class="pesan-sukses" role="status">{{ session('sukses') }}</div>
    @endif

    <section class="bagian">
        <h2>Tambah tugas</h2>

        @include('tugas._form')
    </section>

    <section class="bagian">
        <h2>Tugas belum selesai</h2>

        @include('tugas._tabel', [
            'daftarBaris' => $tugasAktif,
            'kosong' => 'Tidak ada tugas yang belum selesai.',
            'tandaiPrioritas' => true,
        ])
    </section>

    <section class="bagian">
        <h2>Tugas selesai</h2>

        @include('tugas._tabel', [
            'daftarBaris' => $tugasSelesai,
            'kosong' => 'Belum ada tugas yang selesai.',
            'tandaiPrioritas' => false,
        ])
    </section>
@endsection
