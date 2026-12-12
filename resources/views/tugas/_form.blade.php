<div class="kartu form-kartu">
    @if ($errors->any())
        <div class="galat-ringkasan" role="alert">
            <strong>Tugas tidak disimpan.</strong> Periksa kembali isian berikut:
            <ul>
                @foreach ($errors->all() as $pesan)
                    <li>{{ $pesan }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('tugas.store') }}">
        @csrf

        <div class="form-grid">
            <div class="kolom">
                <label for="nama_tugas">Nama tugas</label>
                <input id="nama_tugas" name="nama_tugas" type="text" value="{{ old('nama_tugas') }}"
                       placeholder="mis. Laporan Praktikum Basis Data" aria-describedby="galat-nama_tugas">
                @error('nama_tugas')
                    <p class="galat" id="galat-nama_tugas">{{ $message }}</p>
                @enderror
            </div>

            <div class="kolom">
                <label for="mata_kuliah">Mata kuliah</label>
                <input id="mata_kuliah" name="mata_kuliah" type="text" value="{{ old('mata_kuliah') }}"
                       placeholder="mis. Basis Data" aria-describedby="galat-mata_kuliah">
                @error('mata_kuliah')
                    <p class="galat" id="galat-mata_kuliah">{{ $message }}</p>
                @enderror
            </div>

            <div class="kolom">
                <label for="deadline">Deadline (tanggal dan jam)</label>
                <input id="deadline" name="deadline" type="datetime-local" value="{{ old('deadline') }}"
                       aria-describedby="galat-deadline">
                @error('deadline')
                    <p class="galat" id="galat-deadline">{{ $message }}</p>
                @enderror
            </div>

            <div class="kolom">
                <label for="estimasi_pengerjaan">Estimasi pengerjaan (jam)</label>
                {{-- Tanpa min/max agar nilai 0 dan 25 tetap terkirim dan ditolak oleh StoreTugasRequest dengan pesan Indonesia. --}}
                <input id="estimasi_pengerjaan" name="estimasi_pengerjaan" type="number" step="1"
                       value="{{ old('estimasi_pengerjaan') }}" placeholder="1 - 24"
                       aria-describedby="bantuan-estimasi galat-estimasi_pengerjaan">
                <p class="bantuan" id="bantuan-estimasi">Bilangan bulat 1 sampai 24 jam.</p>
                @error('estimasi_pengerjaan')
                    <p class="galat" id="galat-estimasi_pengerjaan">{{ $message }}</p>
                @enderror
            </div>

            <div class="kolom kolom-tombol">
                <button type="submit" class="tombol tombol-utama">Tambah tugas</button>
            </div>
        </div>
    </form>
</div>
