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

    @include('tugas._ringkasan')

    <section class="bagian">
        <h2>Tambah tugas</h2>

        @include('tugas._form')
    </section>

    <section class="bagian">
        <h2>Cari dan saring tugas</h2>

        @include('tugas._saringan')
    </section>

    @php
        $adaHasilSaringan = $tugasAktif->isNotEmpty() || $tugasSelesai->isNotEmpty();
    @endphp

    @if ($saringanAktif && ! $adaHasilSaringan)
        <section class="bagian">
            <div class="kartu kotak-kosong">
                <p class="kosong">Tidak ada tugas yang cocok dengan pencarian/filter yang dipilih.</p>
                <p class="kosong-aksi">
                    <a class="tombol" href="{{ route('tugas.index') }}">Hapus saringan</a>
                </p>
            </div>
        </section>
    @else
        <section class="bagian">
            <h2>Tugas belum selesai</h2>

            @include('tugas._tabel', [
                'daftarBaris' => $tugasAktif,
                'kosong' => $saringanAktif
                    ? 'Tidak ada tugas belum selesai yang cocok dengan saringan.'
                    : 'Tidak ada tugas yang belum selesai.',
                'tandaiPrioritas' => true,
            ])
        </section>

        <section class="bagian">
            <h2>Tugas selesai</h2>

            @include('tugas._tabel', [
                'daftarBaris' => $tugasSelesai,
                'kosong' => $saringanAktif
                    ? 'Tidak ada tugas selesai yang cocok dengan saringan.'
                    : 'Belum ada tugas yang selesai.',
                'tandaiPrioritas' => false,
            ])
        </section>
    @endif
@endsection
