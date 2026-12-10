@php
    $daftarBaris = $daftarBaris ?? collect();
    $tandaiPrioritas = $tandaiPrioritas ?? false;
@endphp

<div class="kartu tabel-kartu">
    @if ($daftarBaris->isEmpty())
        <p class="kosong">{{ $kosong }}</p>
    @else
        <table>
            <caption>{{ $daftarBaris->count() }} tugas</caption>
            <thead>
                <tr>
                    <th scope="col">Nama Tugas</th>
                    <th scope="col">Mata Kuliah</th>
                    <th scope="col">Deadline</th>
                    <th scope="col">Estimasi</th>
                    <th scope="col">Mulai paling lambat</th>
                    <th scope="col">Sisa waktu</th>
                    <th scope="col">Status</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($daftarBaris as $baris)
                    @php
                        $tugas = $baris['tugas'];
                        $prioritas = $tandaiPrioritas && $loop->first;

                        $kelasLencana = match ($baris['status']) {
                            'Terlambat', 'Mulai sekarang' => 'lencana-merah',
                            'Hari ini', 'Besok' => 'lencana-kuning',
                            'Selesai' => 'lencana-selesai',
                            default => 'lencana-hijau',
                        };
                    @endphp
                    <tr @class(['baris-prioritas' => $prioritas])>
                        <td data-label="Nama Tugas">
                            <span class="nama-tugas">
                                @if ($prioritas)
                                    <span class="lencana-prioritas">Kerjakan ini dulu</span>
                                @endif
                                {{ $tugas->nama_tugas }}
                            </span>
                        </td>
                        <td data-label="Mata Kuliah">{{ $tugas->mata_kuliah }}</td>
                        <td data-label="Deadline">{{ $tugas->deadline->locale('id')->translatedFormat('d F Y, H.i') }}</td>
                        <td data-label="Estimasi">{{ $tugas->estimasi_pengerjaan }} jam</td>
                        <td data-label="Mulai paling lambat">{{ $baris['waktuMulaiPalingLambat']->locale('id')->translatedFormat('d F Y, H.i') }}</td>
                        <td data-label="Sisa waktu" @class(['teks-terlambat' => $baris['status'] === 'Terlambat'])>{{ $baris['sisaWaktu'] }}</td>
                        <td data-label="Status"><span class="lencana {{ $kelasLencana }}">{{ $baris['status'] }}</span></td>
                        <td data-label="Aksi">
                            <div class="aksi">
                                @unless ($tugas->status_selesai)
                                    <form method="POST" action="{{ route('tugas.selesai', $tugas) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="tombol tombol-selesai">Tandai selesai</button>
                                    </form>
                                @endunless

                                <form method="POST" action="{{ route('tugas.destroy', $tugas) }}"
                                      onsubmit="return confirm('Hapus tugas &quot;{{ $tugas->nama_tugas }}&quot;?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="tombol tombol-hapus">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
