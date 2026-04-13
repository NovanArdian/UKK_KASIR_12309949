<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; font-size: 11pt; }
        table { border-collapse: collapse; width: 100%; }
        th { background-color: #e5e7eb; padding: 6px 10px; border: 1px solid #9ca3af; text-align: left; }
        td { padding: 5px 10px; border: 1px solid #d1d5db; }
    </style>
</head>
<body>
    <table>
        <thead>
            <tr>
                <th>Nama Pelanggan</th>
                <th>No HP Pelanggan</th>
                <th>Poin Pelanggan</th>
                <th>Produk</th>
                <th>Total Harga</th>
                <th>Total Bayar</th>
                <th>Total Diskon Poin</th>
                <th>Total Kembalian</th>
                <th>Tanggal Pembelian</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pembelians as $p)
                @foreach($p->detailPembelians as $detail)
                <tr>
                    <td>{{ $p->nama_pembeli }}</td>
                    <td>{{ $p->member ? $p->member->no_telepon : '-' }}</td>
                    <td>{{ $p->member ? $p->member->poin : '-' }}</td>
                    <td>{{ $detail->product->nama_produk }}</td>
                    <td>Rp. {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                    <td>Rp. {{ number_format($p->bayar, 0, ',', '.') }}</td>
                    <td>Rp. {{ number_format($p->poin_digunakan, 0, ',', '.') }}</td>
                    <td>Rp. {{ number_format($p->kembalian, 0, ',', '.') }}</td>
                    <td>{{ $p->created_at->format('d-m-Y') }}</td>
                </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>
</body>
</html>