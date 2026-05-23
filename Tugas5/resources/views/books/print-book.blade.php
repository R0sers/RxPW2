<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Laporan Data Buku</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --blue-dark:   #1565c0;
            --blue-mid:    #1e88e5;
            --blue-light:  #bbdefb;
            --blue-pale:   #e3f2fd;
            --blue-xpale:  #f0f8ff;
            --white:       #ffffff;
            --text-dark:   #0d2a4a;
            --text-mid:    #1a5276;
            --text-muted:  #5b8db8;
            --border:      #c5dff8;
            --accent:      #0277bd;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--white);
            color: var(--text-dark);
            padding: 40px 50px;
            font-size: 12.5px;
            line-height: 1.6;
        }

        /* ── HEADER ─────────────────────────────────── */
        .header {
            margin-bottom: 30px;
        }

        .header-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--blue-dark);
            border-radius: 12px;
            padding: 20px 28px;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .header-badge {
            width: 52px;
            height: 52px;
            background: rgba(255,255,255,0.15);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .header-badge svg {
            width: 26px;
            height: 26px;
            fill: #ffffff;
        }

        .header-eyebrow {
            font-size: 10px;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            color: var(--blue-light);
            font-weight: 500;
            margin-bottom: 3px;
        }

        .header-title {
            font-size: 26px;
            font-weight: 700;
            color: #ffffff;
            line-height: 1.1;
        }

        .header-sub {
            font-size: 12px;
            color: var(--blue-light);
            font-weight: 300;
            margin-top: 2px;
        }

        .date-box {
            background: rgba(255,255,255,0.15);
            color: #ffffff;
            font-size: 12px;
            font-weight: 600;
            padding: 8px 18px;
            border-radius: 8px;
            border: 1px solid rgba(255,255,255,0.25);
            letter-spacing: 0.5px;
            white-space: nowrap;
        }

        /* decorative strip */
        .header-strip {
            height: 4px;
            background: linear-gradient(to right, var(--blue-dark), var(--blue-mid), var(--blue-light));
            border-radius: 0 0 4px 4px;
            margin-bottom: 20px;
        }

        /* ── TABLE ───────────────────────────────────── */
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        thead tr {
            background: var(--blue-pale);
        }

        thead th {
            padding: 11px 14px;
            text-align: center;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--blue-dark);
            border-top: 2px solid var(--blue-mid);
            border-bottom: 2px solid var(--blue-mid);
            border-right: 1px solid var(--border);
        }

        thead th:first-child {
            border-left: 2px solid var(--blue-mid);
            border-radius: 8px 0 0 0;
        }

        thead th:last-child {
            border-right: 2px solid var(--blue-mid);
            border-radius: 0 8px 0 0;
        }

        tbody tr {
            background: var(--white);
        }

        tbody tr:nth-child(even) {
            background: var(--blue-xpale);
        }

        tbody tr:hover {
            background: var(--blue-pale);
        }

        tbody tr:last-child td:first-child { border-radius: 0 0 0 8px; }
        tbody tr:last-child td:last-child  { border-radius: 0 0 8px 0; }

        td {
            padding: 10px 14px;
            vertical-align: middle;
            border-bottom: 1px solid var(--border);
            border-right: 1px solid var(--border);
            font-size: 12px;
            color: var(--text-dark);
        }

        td:first-child {
            border-left: 2px solid var(--blue-mid);
        }

        tbody tr:last-child td {
            border-bottom: 2px solid var(--blue-mid);
        }

        td:last-child {
            border-right: 2px solid var(--blue-mid);
        }

        .text-center { text-align: center; }

        /* NO column */
        .col-no {
            font-weight: 700;
            font-size: 13px;
            color: var(--blue-mid);
            text-align: center;
        }

        /* Title */
        .col-title {
            font-weight: 600;
            color: var(--text-dark);
        }

        /* Author */
        .col-author {
            color: var(--text-mid);
            font-style: italic;
            font-size: 11.5px;
        }

        /* Year pill */
        .year-pill {
            display: inline-block;
            background: var(--blue-mid);
            color: #ffffff;
            font-size: 10px;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 20px;
            letter-spacing: 0.5px;
        }

        /* Cover image */
        .cover-img {
            display: block;
            margin: 0 auto;
            border-radius: 5px;
            border: 2px solid var(--border);
            box-shadow: 2px 3px 8px rgba(21,101,192,.15);
            object-fit: cover;
        }

        .empty-image {
            color: var(--text-muted);
            font-style: italic;
            font-size: 11px;
        }

        /* ── FOOTER ─────────────────────────────────── */
        .footer {
            margin-top: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 20px;
            background: var(--blue-pale);
            border-radius: 8px;
            border: 1px solid var(--border);
        }

        .footer-left {
            font-size: 10.5px;
            color: var(--text-muted);
        }

        .footer-right {
            font-size: 10.5px;
            color: var(--text-muted);
        }

        .footer-right span {
            color: var(--blue-dark);
            font-weight: 600;
        }

        /* ── PRINT ───────────────────────────────────── */
        @media print {
            body { padding: 20px 30px; }
            .footer { position: fixed; bottom: 20px; left: 30px; right: 30px; }
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <div class="header">
        <div class="header-top">
            <div class="header-left">
                <div class="header-badge">
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M6 2a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6H6zm7 1.5L18.5 9H13V3.5zM8 13h8v1.5H8V13zm0 3h5v1.5H8V16zm0-6h3v1.5H8V10z"/>
                    </svg>
                </div>
                <div>
                    <div class="header-eyebrow">Sistem Informasi Perpustakaan</div>
                    <div class="header-title">Data Buku</div>
                    <div class="header-sub">Laporan Data Buku Tahun 2026</div>
                </div>
            </div>
            <div class="date-box">{{ date('d M Y') }}</div>
        </div>
        <div class="header-strip"></div>
    </div>

    <!-- TABLE -->
    <table id="table-data">
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="26%">Judul Buku</th>
                <th width="20%">Penulis</th>
                <th width="9%">Tahun</th>
                <th width="22%">Penerbit</th>
                <th width="19%">Cover</th>
            </tr>
        </thead>

        <tbody>
            @php $no = 1; @endphp

            @foreach ($books as $book)
                <tr>
                    <td class="col-no">{{ $no++ }}</td>
                    <td class="col-title">{{ $book->title }}</td>
                    <td class="col-author">{{ $book->author }}</td>
                    <td class="text-center">
                        <span class="year-pill">{{ $book->year }}</span>
                    </td>
                    <td>{{ $book->publisher }}</td>
                    <td class="text-center">
                        @if ($book->cover !== null)
                            <img
                                src="{{ public_path('storage/cover_buku/' . $book->cover) }}"
                                width="70"
                                height="90"
                                class="cover-img"
                            />
                        @else
                            <span class="empty-image">Tidak tersedia</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- FOOTER -->
    <div class="footer">
        <div class="footer-left">Dokumen ini digenerate secara otomatis oleh sistem</div>
        <div class="footer-right">Dicetak pada: <span>{{ date('d M Y') }}</span></div>
    </div>

</body>

</html>