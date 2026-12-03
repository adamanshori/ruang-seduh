<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Daftar Menu - Ruang Seduh</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #2f1d13;
            margin: 24px;
        }
        .header {
            border-bottom: 2px solid #4b2e1e;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }
        .brand {
            font-size: 20px;
            font-weight: bold;
            color: #4b2e1e;
            margin: 0 0 4px 0;
        }
        .subtitle {
            margin: 0;
            color: #6b5446;
            font-size: 11px;
        }
        .report-title {
            font-size: 15px;
            font-weight: bold;
            margin: 0 0 6px 0;
        }
        .meta {
            margin-bottom: 14px;
            font-size: 11px;
            color: #4a3a30;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #d5c6b6;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #4b2e1e;
            color: #ffffff;
            font-size: 11px;
        }
        tr:nth-child(even) td {
            background-color: #faf5ef;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .summary {
            margin-top: 16px;
            font-size: 11px;
        }
        .footer {
            margin-top: 28px;
            text-align: right;
            font-size: 11px;
            color: #6b5446;
        }
    </style>
</head>
<body>
    <div class="header">
        <p class="brand">{{ $profile?->company_name ?? 'Ruang Seduh' }}</p>
        <p class="subtitle">
            {{ str_replace(["\r\n", "\n"], ', ', $profile?->address ?? 'Jl. Cinda No. 12, Jakarta, Indonesia') }}
            | Telp: {{ $profile?->phone ?? '0812-3456-7890' }}
            | Email: {{ $profile?->email ?? 'halo@ruangseduh.test' }}
        </p>
    </div>

    <p class="report-title">LAPORAN DAFTAR PRODUK / MENU</p>
    <div class="meta">
        Kategori: <strong>{{ $selectedCategory !== '' ? $selectedCategory : 'Semua Kategori' }}</strong>
        &nbsp;|&nbsp;
        Filter Best Seller: <strong>{{ $bestSellerOnly ? 'Ya' : 'Semua' }}</strong>
        &nbsp;|&nbsp;
        Dicetak pada: <strong>{{ $printedAt->format('d/m/Y H:i') }}</strong>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 32px;" class="text-center">No</th>
                <th>Nama Menu</th>
                <th style="width: 85px;">Kategori</th>
                <th style="width: 75px;">Penyajian</th>
                <th style="width: 75px;">Status</th>
                <th>Deskripsi</th>
                <th style="width: 90px;" class="text-right">Harga</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($menus as $index => $menu)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td><strong>{{ $menu->name }}</strong></td>
                    <td>{{ $menu->category }}</td>
                    <td>{{ $menu->serving }}</td>
                    <td>{{ $menu->is_best_seller ? 'Best Seller' : 'Reguler' }}</td>
                    <td>{{ $menu->description }}</td>
                    <td class="text-right">Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data menu.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary">
        <strong>Ringkasan:</strong>
        Total Item: <strong>{{ $menus->count() }}</strong> |
        Best Seller: <strong>{{ $bestSellerCount }}</strong> |
        Total Akumulasi Harga: <strong>Rp {{ number_format($totalPrice, 0, ',', '.') }}</strong>
    </div>

    <div class="footer">
        Dokumen ini digenerate otomatis oleh Sistem Informasi {{ $profile?->company_name ?? 'Ruang Seduh' }}.
    </div>
</body>
</html>
