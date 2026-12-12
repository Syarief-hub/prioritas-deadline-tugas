<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('judul', config('app.name'))</title>
        <style>
            :root {
                color-scheme: light;
                --latar: #eef1f6;
                --kartu: #ffffff;
                --garis: #dfe4ec;
                --teks: #1b2430;
                --teks-lembut: #5b6779;
                --aksen: #1c4f9c;
                --aksen-lembut: #eaf1fc;
                --merah: #a61b1b;
                --merah-latar: #ffe6e6;
                --kuning: #7a5a00;
                --kuning-latar: #fff4c2;
                --hijau: #1f7a33;
                --hijau-latar: #e3f9e5;
                --abu: #4a5563;
                --abu-latar: #eceff3;
            }

            * {
                box-sizing: border-box;
            }

            body {
                margin: 0;
                padding: clamp(1rem, 3vw, 2.5rem) clamp(0.75rem, 3vw, 2rem);
                font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
                background: var(--latar);
                color: var(--teks);
                line-height: 1.55;
                -webkit-text-size-adjust: 100%;
            }

            .wadah {
                max-width: 1040px;
                margin: 0 auto;
            }

            .hero {
                margin-bottom: clamp(1.25rem, 3vw, 2rem);
            }

            .merek {
                margin: 0 0 0.35rem;
                font-size: 0.75rem;
                font-weight: 700;
                letter-spacing: 0.12em;
                text-transform: uppercase;
                color: var(--aksen);
            }

            h1 {
                margin: 0 0 0.6rem;
                font-size: clamp(1.6rem, 1.2rem + 1.8vw, 2.2rem);
                line-height: 1.2;
            }

            h2 {
                margin: 0 0 0.75rem;
                font-size: clamp(1.05rem, 1rem + 0.4vw, 1.25rem);
            }

            .keterangan {
                margin: 0;
                max-width: 62ch;
                color: var(--teks-lembut);
            }

            .bagian {
                margin-bottom: clamp(1.5rem, 4vw, 2.25rem);
            }

            .kartu {
                background: var(--kartu);
                border: 1px solid var(--garis);
                border-radius: 12px;
                box-shadow: 0 1px 2px rgba(27, 36, 48, 0.04);
            }

            .tabel-kartu {
                overflow: hidden;
            }

            table {
                width: 100%;
                border-collapse: collapse;
                font-size: 0.95rem;
            }

            caption {
                padding: 0.9rem 1rem;
                text-align: left;
                color: var(--teks-lembut);
                font-size: 0.85rem;
            }

            th,
            td {
                padding: 0.7rem 0.9rem;
                text-align: left;
                border-bottom: 1px solid var(--garis);
                vertical-align: top;
            }

            th {
                background: #f7f9fc;
                font-weight: 600;
                font-size: 0.82rem;
                text-transform: uppercase;
                letter-spacing: 0.03em;
                color: var(--teks-lembut);
                white-space: nowrap;
            }

            tbody tr:last-child td {
                border-bottom: none;
            }

            .baris-prioritas td {
                background: var(--aksen-lembut);
            }

            .baris-prioritas td:first-child {
                box-shadow: inset 4px 0 0 var(--aksen);
            }

            .nama-tugas {
                display: flex;
                flex-direction: column;
                gap: 0.3rem;
                font-weight: 600;
            }

            .lencana {
                display: inline-block;
                padding: 0.15rem 0.55rem;
                border-radius: 999px;
                font-size: 0.78rem;
                font-weight: 600;
                white-space: nowrap;
            }

            .lencana-merah {
                background: var(--merah-latar);
                color: var(--merah);
            }

            .lencana-kuning {
                background: var(--kuning-latar);
                color: var(--kuning);
            }

            .lencana-hijau {
                background: var(--hijau-latar);
                color: var(--hijau);
            }

            .lencana-selesai {
                background: var(--abu-latar);
                color: var(--abu);
            }

            .lencana-prioritas {
                align-self: flex-start;
                padding: 0.1rem 0.5rem;
                border-radius: 4px;
                background: var(--aksen);
                color: #ffffff;
                font-size: 0.72rem;
                font-weight: 700;
                letter-spacing: 0.03em;
                text-transform: uppercase;
            }

            .teks-terlambat {
                color: var(--merah);
                font-weight: 600;
            }

            .ringkasan-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(11rem, 1fr));
                gap: 0.75rem;
            }

            .ringkasan-item {
                padding: 0.9rem 1rem;
            }

            .ringkasan-label {
                margin: 0 0 0.25rem;
                font-size: 0.75rem;
                font-weight: 700;
                letter-spacing: 0.06em;
                text-transform: uppercase;
                color: var(--teks-lembut);
            }

            .ringkasan-nilai {
                margin: 0;
                font-size: 1.35rem;
                font-weight: 700;
                line-height: 1.25;
            }

            .ringkasan-nama {
                font-size: 1rem;
            }

            .ringkasan-keterangan {
                margin: 0.15rem 0 0;
                font-size: 0.85rem;
                color: var(--teks-lembut);
            }

            .kosong {
                margin: 0;
                padding: 2rem 1.25rem;
                text-align: center;
                color: var(--teks-lembut);
            }

            .form-kartu {
                padding: clamp(1rem, 2.5vw, 1.5rem);
            }

            form {
                margin: 0;
            }

            .form-grid {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 1rem 1.25rem;
            }

            .kolom {
                min-width: 0;
            }

            .kolom-lebar {
                grid-column: 1 / -1;
            }

            .kolom-tombol {
                display: flex;
                justify-content: flex-end;
                grid-column: 1 / -1;
                padding-top: 0.25rem;
            }

            .saringan-grid {
                display: grid;
                grid-template-columns: minmax(0, 2fr) minmax(0, 1fr) auto;
                align-items: end;
                gap: 1rem 1.25rem;
            }

            .saringan-aksi {
                display: flex;
                flex-wrap: wrap;
                gap: 0.5rem;
            }

            .kotak-kosong {
                padding: 1.5rem 1.25rem;
                text-align: center;
            }

            .kotak-kosong .kosong {
                padding: 0 0 1rem;
            }

            .kosong-aksi {
                margin: 0;
            }

            label {
                display: block;
                margin-bottom: 0.3rem;
                font-weight: 600;
                font-size: 0.88rem;
            }

            input[type="text"],
            input[type="number"],
            input[type="datetime-local"],
            select {
                width: 100%;
                padding: 0.55rem 0.7rem;
                border: 1px solid #c6cedb;
                border-radius: 8px;
                font: inherit;
                font-size: 1rem;
                background: #ffffff;
                color: inherit;
                appearance: none;
            }

            input[type="datetime-local"],
            select {
                min-height: 2.7rem;
            }

            input:focus,
            select:focus {
                outline: 2px solid var(--aksen);
                outline-offset: 1px;
                border-color: var(--aksen);
            }

            .bantuan {
                margin: 0.3rem 0 0;
                font-size: 0.8rem;
                color: var(--teks-lembut);
            }

            .galat {
                margin: 0.3rem 0 0;
                font-size: 0.85rem;
                color: var(--merah);
            }

            .galat-ringkasan {
                margin-bottom: 1.25rem;
                padding: 0.8rem 1rem;
                border: 1px solid #f2b8b8;
                border-radius: 8px;
                background: #fff5f5;
                color: #8a1f1f;
                font-size: 0.9rem;
            }

            .galat-ringkasan ul {
                margin: 0.5rem 0 0;
                padding-left: 1.25rem;
            }

            .pesan-sukses {
                margin-bottom: 1.5rem;
                padding: 0.8rem 1rem;
                border: 1px solid #a9dcb3;
                border-radius: 8px;
                background: #f0fbf2;
                color: var(--hijau);
                font-size: 0.9rem;
            }

            .tombol {
                display: inline-flex;
                text-decoration: none;
                align-items: center;
                justify-content: center;
                min-height: 2.35rem;
                padding: 0.4rem 0.85rem;
                border: 1px solid #c6cedb;
                border-radius: 8px;
                background: #ffffff;
                color: var(--teks);
                font: inherit;
                font-size: 0.85rem;
                font-weight: 600;
                cursor: pointer;
                white-space: nowrap;
            }

            .tombol:hover {
                background: #f4f6fa;
            }

            .tombol-utama {
                min-height: 2.7rem;
                padding: 0.55rem 1.3rem;
                border-color: var(--aksen);
                background: var(--aksen);
                color: #ffffff;
                font-size: 0.95rem;
            }

            .tombol-utama:hover {
                background: #163f7d;
            }

            .tombol-selesai {
                border-color: #a9dcb3;
                background: var(--hijau-latar);
                color: var(--hijau);
            }

            .tombol-selesai:hover {
                background: #d5f4da;
            }

            .tombol-hapus {
                border-color: #f2b8b8;
                background: #fff5f5;
                color: var(--merah);
            }

            .tombol-hapus:hover {
                background: var(--merah-latar);
            }

            .aksi {
                display: flex;
                flex-wrap: wrap;
                gap: 0.4rem;
            }

            @media (max-width: 760px) {
                body {
                    padding: 1rem 0.75rem 2rem;
                }

                .form-grid {
                    grid-template-columns: minmax(0, 1fr);
                }

                .ringkasan-grid {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }

                .saringan-grid {
                    grid-template-columns: minmax(0, 1fr);
                }

                .saringan-aksi .tombol {
                    flex: 1 1 auto;
                }

                .kolom-tombol {
                    justify-content: stretch;
                }

                .kolom-tombol .tombol-utama {
                    width: 100%;
                }

                .tabel-kartu {
                    background: transparent;
                    border: none;
                    border-radius: 0;
                    box-shadow: none;
                    overflow: visible;
                }

                table,
                thead,
                tbody,
                tr,
                th,
                td {
                    display: block;
                }

                thead {
                    display: none;
                }

                caption {
                    padding: 0 0 0.5rem;
                }

                tbody tr {
                    margin-bottom: 0.75rem;
                    padding: 0.35rem 0;
                    border: 1px solid var(--garis);
                    border-radius: 12px;
                    background: var(--kartu);
                    box-shadow: 0 1px 2px rgba(27, 36, 48, 0.04);
                }

                tbody tr:last-child {
                    margin-bottom: 0;
                }

                tbody tr.baris-prioritas {
                    border-color: #bcd4f5;
                    box-shadow: inset 4px 0 0 var(--aksen);
                }

                .baris-prioritas td:first-child {
                    box-shadow: none;
                }

                td {
                    display: grid;
                    grid-template-columns: 8.5rem minmax(0, 1fr);
                    gap: 0.5rem;
                    align-items: start;
                    padding: 0.5rem 0.9rem;
                    border-bottom: 1px solid var(--garis);
                }

                td:last-child {
                    border-bottom: none;
                }

                td::before {
                    content: attr(data-label);
                    font-size: 0.75rem;
                    font-weight: 600;
                    text-transform: uppercase;
                    letter-spacing: 0.03em;
                    color: var(--teks-lembut);
                    padding-top: 0.15rem;
                }

                .baris-prioritas td::before {
                    color: var(--aksen);
                }

                .baris-prioritas td {
                    background: transparent;
                }

                .aksi {
                    gap: 0.5rem;
                }

                .aksi .tombol {
                    flex: 1 1 auto;
                }
            }

            @media (max-width: 420px) {
                td {
                    grid-template-columns: minmax(0, 1fr);
                    gap: 0.15rem;
                }
            }

            @media (prefers-reduced-motion: no-preference) {
                .tombol {
                    transition: background-color 0.15s ease;
                }
            }
        </style>
    </head>
    <body>
        <div class="wadah">
            @yield('konten')
        </div>
    </body>
</html>
