@if ($saringanAktif)
    <p class="bantuan">Menampilkan hasil saringan. Ringkasan di atas tetap menghitung semua tugas.</p>
@endif

<form method="GET" action="{{ route('tugas.index') }}" class="kartu form-kartu saringan-kartu">
    <div class="saringan-grid">
        <div class="kolom">
            <label for="cari">Cari tugas</label>
            <input
                type="text"
                id="cari"
                name="cari"
                value="{{ $cari }}"
                placeholder="Nama tugas atau mata kuliah"
                autocomplete="off"
            >
        </div>

        <div class="kolom">
            <label for="status">Status</label>
            <select id="status" name="status">
                @foreach ($opsiStatus as $pilihan)
                    <option value="{{ $pilihan }}" @selected($status === $pilihan)>{{ $pilihan }}</option>
                @endforeach
            </select>
        </div>

        <div class="kolom saringan-aksi">
            <button type="submit" class="tombol tombol-utama">Terapkan</button>
            @if ($saringanAktif)
                <a class="tombol" href="{{ route('tugas.index') }}">Hapus saringan</a>
            @endif
        </div>
    </div>
</form>
