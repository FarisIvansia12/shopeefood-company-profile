<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Merchant</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #222; font-size: 11px; }
        h1 { color: #ee4d2d; margin-bottom: 4px; }
        .meta { color: #666; margin-bottom: 18px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 7px; text-align: left; vertical-align: top; }
        th { background: #f5f5f5; }
    </style>
</head>
<body>
    <h1>Laporan Data Merchant</h1>
    <div class="meta">Company Profile ShopeeFood Indonesia · Dibuat {{ $generatedAt->format('d/m/Y H:i') }} · Total {{ $merchants->count() }} merchant</div>
    <table>
        <thead><tr><th>No.</th><th>Nama merchant</th><th>Kategori</th><th>Alamat</th><th>Jam operasional</th><th>Kisaran harga</th><th>Jumlah menu</th></tr></thead>
        <tbody>
            @forelse ($merchants as $merchant)
                <tr>
                    <td>{{ $loop->iteration }}</td><td>{{ $merchant->name }}</td><td>{{ $merchant->category }}</td>
                    <td>{{ $merchant->address }}</td><td>{{ $merchant->opening_hours }}</td>
                    <td>{{ $merchant->price_range ?? 'Tidak dicantumkan' }}</td><td>{{ $merchant->menu_items_count }}</td>
                </tr>
            @empty
                <tr><td colspan="7">Belum ada data merchant.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
