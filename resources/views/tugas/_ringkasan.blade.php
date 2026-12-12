@php
    $terdekat = $ringkasan['tugasTerdekat'];
@endphp

<section class="bagian" aria-labelledby="judul-ringkasan">
    <h2 id="judul-ringkasan">Ringkasan beban tugas</h2>

    <div class="ringkasan-grid">
        <div class="kartu ringkasan-item">
            <p class="ringkasan-label">Tugas aktif</p>
            <p class="ringkasan-nilai">{{ $ringkasan['jumlahAktif'] }} tugas</p>
        </div>

        <div class="kartu ringkasan-item">
            <p class="ringkasan-label">Terlambat</p>
            <p class="ringkasan-nilai @if ($ringkasan['jumlahTerlambat'] > 0) teks-terlambat @endif">
                {{ $ringkasan['jumlahTerlambat'] }} tugas
            </p>
        </div>

        <div class="kartu ringkasan-item">
            <p class="ringkasan-label">Total estimasi</p>
            <p class="ringkasan-nilai">{{ $ringkasan['totalEstimasi'] }} jam</p>
        </div>

        <div class="kartu ringkasan-item">
            <p class="ringkasan-label">Berikutnya</p>
            @if ($terdekat)
                <p class="ringkasan-nilai ringkasan-nama">{{ $terdekat['nama_tugas'] }}</p>
                <p class="ringkasan-keterangan">{{ $terdekat['mata_kuliah'] }}</p>
            @else
                <p class="ringkasan-nilai">Belum ada</p>
                <p class="ringkasan-keterangan">Tidak ada tugas aktif.</p>
            @endif
        </div>
    </div>
</section>
