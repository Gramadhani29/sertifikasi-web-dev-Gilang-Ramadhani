<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Inventori</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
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
            font-size: 20px;
            color: #2c3e50;
        }
        .header p {
            margin: 5px 0;
            color: #7f8c8d;
            font-size: 11px;
        }
        .summary {
            background: #ecf0f1;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
        }
        .summary h2 {
            margin: 0 0 10px 0;
            font-size: 14px;
            color: #2c3e50;
        }
        .summary-grid {
            display: table;
            width: 100%;
        }
        .summary-item {
            display: table-cell;
            width: 33.33%;
            padding: 10px;
            text-align: center;
        }
        .summary-item h3 {
            margin: 0;
            font-size: 10px;
            color: #7f8c8d;
        }
        .summary-item .value {
            font-size: 18px;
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
            padding: 10px;
            font-size: 11px;
            text-align: left;
        }
        table td {
            padding: 10px;
            border-bottom: 1px solid #ecf0f1;
            font-size: 11px;
        }
        table tr:nth-child(even) {
            background: #f8f9fa;
        }
        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #ecf0f1;
            font-size: 9px;
            color: #7f8c8d;
            text-align: center;
        }
        .highlight {
            background: #3498db;
            color: white;
            padding: 3px 8px;
            border-radius: 3px;
            font-weight: bold;
        }
        .section-title {
            margin-top: 20px;
            margin-bottom: 10px;
            font-size: 14px;
            color: #2c3e50;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN INVENTORI</h1>
        <p>Analisis Stok & Nilai Inventori per Kategori</p>
        <p>Toko Elektronik</p>
        <p>Dicetak pada: {{ date('d F Y, H:i') }} WIB</p>
    </div>

    <div class="summary">
        <h2>Ringkasan Total</h2>
        <div class="summary-grid">
            <div class="summary-item">
                <h3>Total Produk</h3>
                <div class="value">{{ $totalProducts }}</div>
            </div>
            <div class="summary-item">
                <h3>Total Stok</h3>
                <div class="value">{{ $totalStock }}</div>
            </div>
            <div class="summary-item">
                <h3>Nilai Inventori</h3>
                <div class="value">Rp {{ number_format($totalValue / 1000000, 2) }}jt</div>
            </div>
        </div>
    </div>

    <h3 class="section-title">Detail per Kategori</h3>
    
    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 25%;">Kategori</th>
                <th style="width: 15%;">Jumlah Produk</th>
                <th style="width: 15%;">Total Stok</th>
                <th style="width: 20%;">Nilai Inventori</th>
                <th style="width: 20%;">Persentase Nilai</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categoryData as $index => $data)
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td><strong>{{ $data['name'] }}</strong></td>
                <td style="text-align: center;">
                    <span class="highlight">{{ $data['total_products'] }} produk</span>
                </td>
                <td style="text-align: center;">{{ number_format($data['total_stock']) }} unit</td>
                <td>Rp {{ number_format($data['total_value'], 0, ',', '.') }}</td>
                <td style="text-align: center;">
                    {{ number_format(($data['total_value'] / $totalValue) * 100, 1) }}%
                </td>
            </tr>
            @endforeach
            <tr style="background: #34495e; color: white; font-weight: bold;">
                <td colspan="2" style="text-align: right; padding: 10px;">TOTAL</td>
                <td style="text-align: center;">{{ $totalProducts }} produk</td>
                <td style="text-align: center;">{{ number_format($totalStock) }} unit</td>
                <td>Rp {{ number_format($totalValue, 0, ',', '.') }}</td>
                <td style="text-align: center;">100%</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        <p>Laporan ini digenerate otomatis oleh sistem Web Admin Toko Elektronik</p>
        <p>Data diambil secara real-time dari database pada waktu pencetakan</p>
        <p>© {{ date('Y') }} Toko Elektronik. All rights reserved.</p>
    </div>
</body>
</html>
