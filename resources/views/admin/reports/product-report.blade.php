<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Produk</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #2c3e50;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
            color: #2c3e50;
        }
        .header p {
            margin: 5px 0;
            color: #7f8c8d;
            font-size: 10px;
        }
        .summary {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }
        .summary-item {
            display: table-cell;
            width: 25%;
            padding: 10px;
            background: #ecf0f1;
            border-radius: 5px;
            text-align: center;
            margin-right: 10px;
        }
        .summary-item h3 {
            margin: 0;
            font-size: 9px;
            color: #7f8c8d;
        }
        .summary-item .value {
            font-size: 16px;
            font-weight: bold;
            color: #2c3e50;
            margin-top: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table th {
            background: #34495e;
            color: white;
            padding: 8px;
            font-size: 10px;
            text-align: left;
        }
        table td {
            padding: 6px 8px;
            border-bottom: 1px solid #ecf0f1;
            font-size: 9px;
        }
        table tr:nth-child(even) {
            background: #f8f9fa;
        }
        .footer {
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #ecf0f1;
            font-size: 8px;
            color: #7f8c8d;
            text-align: center;
        }
        .category-badge {
            background: #3498db;
            color: white;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 8px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN DAFTAR PRODUK</h1>
        <p>Toko Elektronik</p>
        <p>Dicetak pada: {{ date('d F Y, H:i') }} WIB</p>
    </div>

    <div class="summary">
        <div class="summary-item">
            <h3>Total Produk</h3>
            <div class="value">{{ $totalProducts }}</div>
        </div>
        <div class="summary-item">
            <h3>Total Kategori</h3>
            <div class="value">{{ $totalCategories }}</div>
        </div>
        <div class="summary-item">
            <h3>Total Stok</h3>
            <div class="value">{{ $totalStock }}</div>
        </div>
        <div class="summary-item">
            <h3>Nilai Inventori</h3>
            <div class="value">Rp {{ number_format($totalValue, 0, ',', '.') }}</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 25%;">Nama Produk</th>
                <th style="width: 15%;">Kategori</th>
                <th style="width: 20%;">Deskripsi</th>
                <th style="width: 15%;">Harga</th>
                <th style="width: 10%;">Stok</th>
                <th style="width: 10%;">Total Nilai</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $index => $product)
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td><strong>{{ $product->name }}</strong></td>
                <td><span class="category-badge">{{ $product->category->name }}</span></td>
                <td>{{ Str::limit($product->description, 50) }}</td>
                <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                <td style="text-align: center;">{{ $product->stock }}</td>
                <td>Rp {{ number_format($product->price * $product->stock, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Laporan ini digenerate otomatis oleh sistem Web Admin Toko Elektronik</p>
        <p>© {{ date('Y') }} Toko Elektronik. All rights reserved.</p>
    </div>
</body>
</html>
