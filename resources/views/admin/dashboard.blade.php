@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
<!-- Header dengan Tombol Download PDF -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2 style="color: #212529; margin: 0;">Dashboard</h2>
    <a href="{{ route('admin.reports.products') }}" class="btn btn-primary" style="display: flex; align-items: center; gap: 5px;">
        Download Laporan Produk
    </a>
</div>

<div class="stats-grid">
    <div class="stat-card blue">
        <h3>Total Produk</h3>
        <div class="value">{{ $totalProducts }}</div>
    </div>
    <div class="stat-card green">
        <h3>Total Kategori</h3>
        <div class="value">{{ $totalCategories }}</div>
    </div>
    <div class="stat-card orange">
        <h3>Total Stok</h3>
        <div class="value">{{ $totalStock }}</div>
    </div>
    <div class="stat-card purple">
        <h3>Nilai Inventori</h3>
        <div class="value">Rp {{ number_format($totalValue, 0, ',', '.') }}</div>
    </div>
</div>

<!-- Grafik Section - Styled seperti gambar -->
<div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 20px; margin-bottom: 30px;">
    <!-- Category Analysis - Bar Chart dengan Filter -->
    <div style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="color: #6C757D; font-size: 14px; font-weight: 500; margin: 0;">Analisis Kategori Produk</h3>
            <select id="chartTypeSelector" style="border: 1px solid #CED4DA; padding: 5px 10px; border-radius: 5px; font-size: 12px; color: #495057;" onchange="updateBarChart()">
                <option value="stock">Total Stok</option>
                <option value="value">Nilai Inventori</option>
            </select>
        </div>
        <canvas id="categoryAnalysisChart" style="max-height: 280px;"></canvas>
        <div id="chartLegend" style="margin-top: 15px; text-align: center; color: #6C757D; font-size: 12px;">
            Menampilkan: <strong id="chartTypeLabel">Total Stok per Kategori</strong>
        </div>
    </div>

    <!-- Category Distribution - Donut Chart -->
    <div style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
        <h3 style="color: #6C757D; font-size: 14px; font-weight: 500; margin: 0 0 20px 0;">Distribusi Kategori Produk</h3>
        <div style="display: flex; flex-direction: column; align-items: center;">
            <canvas id="categoryChart" style="max-height: 220px; max-width: 220px;"></canvas>
            <div style="margin-top: 20px; width: 100%;">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(100px, 1fr)); gap: 10px;">
                    @foreach($categoryDistribution as $index => $cat)
                    <div style="text-align: center;">
                        <div style="display: flex; align-items: center; justify-content: center; gap: 5px; margin-bottom: 5px;">
                            <span style="width: 12px; height: 12px; background: {{ ['#5B8DEE', '#2DD4BF', '#60A5FA', '#F59E0B', '#EF4444'][$index % 5] }}; border-radius: 50%; display: inline-block;"></span>
                            <span style="font-size: 11px; color: #6C757D;">{{ $cat['name'] }}</span>
                        </div>
                        <div style="font-size: 12px; color: #212529; font-weight: 600;">{{ $cat['count'] }} ({{ $cat['percentage'] }}%)</div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<h2 style="margin-bottom: 15px; color: #212529;">Produk Terbaru</h2>
<table>
    <thead>
        <tr>
            <th>Thumbnail</th>
            <th>Nama Produk</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Tanggal Ditambahkan</th>
        </tr>
    </thead>
    <tbody>
        @forelse($recentProducts as $product)
        <tr>
            <td>
                @if($product->thumbnail)
                    <img src="{{ asset('storage/' . $product->thumbnail) }}" alt="{{ $product->name }}" class="thumbnail-img">
                @else
                    <div style="width: 80px; height: 80px; background: #E9ECEF; border-radius: 5px; display: flex; align-items: center; justify-content: center; font-size: 24px; color: #6C757D;">
                        IMG
                    </div>
                @endif
            </td>
            <td><strong>{{ $product->name }}</strong></td>
            <td>{{ $product->category->name }}</td>
            <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
            <td>{{ $product->stock }}</td>
            <td>{{ $product->created_at->format('d/m/Y') }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="6" style="text-align: center; color: #7f8c8d;">Belum ada produk</td>
        </tr>
        @endforelse
    </tbody>
</table>

<div style="margin-top: 20px; text-align: center;">
    <a href="{{ route('admin.products.index') }}" class="btn btn-primary">Lihat Semua Produk →</a>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Data dari Laravel
    const categoryNames = {!! json_encode($categoryNamesChart) !!};
    const stockData = {!! json_encode($categoryStockData) !!};
    const valueData = {!! json_encode($categoryValueData) !!};
    
    let barChart; // Variable global untuk chart
    
    // Warna untuk chart - tetap colorful
    const categoryColors = [
        'rgba(91, 141, 238, 0.8)',   // Biru
        'rgba(45, 212, 191, 0.8)',   // Hijau terang
        'rgba(96, 165, 250, 0.8)',   // Biru muda
        'rgba(245, 158, 11, 0.8)',   // Orange
        'rgba(239, 68, 68, 0.8)'     // Merah
    ];
    
    const categoryBorderColors = [
        'rgba(91, 141, 238, 1)',
        'rgba(45, 212, 191, 1)',
        'rgba(96, 165, 250, 1)',
        'rgba(245, 158, 11, 1)',
        'rgba(239, 68, 68, 1)'
    ];

    // 1. Category Analysis - Bar Chart dengan Filter
    function initBarChart() {
        const ctx = document.getElementById('categoryAnalysisChart');
        barChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: categoryNames,
                datasets: [{
                    label: 'Total Stok',
                    data: stockData,
                    backgroundColor: categoryColors,
                    borderColor: categoryBorderColors,
                    borderWidth: 2,
                    borderRadius: 6,
                    barThickness: 40
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#fff',
                        titleColor: '#1f2937',
                        bodyColor: '#6b7280',
                        borderColor: '#e5e7eb',
                        borderWidth: 1,
                        padding: 12,
                        displayColors: true,
                        callbacks: {
                            label: function(context) {
                                const type = document.getElementById('chartTypeSelector').value;
                                if (type === 'stock') {
                                    return 'Stok: ' + context.parsed.y.toLocaleString('id-ID') + ' unit';
                                } else {
                                    return 'Nilai: Rp ' + context.parsed.y.toLocaleString('id-ID') + ' juta';
                                }
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#9ca3af',
                            font: {
                                size: 11
                            }
                        }
                    },
                    y: {
                        border: {
                            display: false
                        },
                        grid: {
                            color: '#f3f4f6',
                            drawBorder: false
                        },
                        ticks: {
                            color: '#9ca3af',
                            font: {
                                size: 11
                            },
                            callback: function(value) {
                                const type = document.getElementById('chartTypeSelector').value;
                                if (type === 'stock') {
                                    return value.toLocaleString('id-ID');
                                } else {
                                    return 'Rp' + value + 'jt';
                                }
                            }
                        },
                        beginAtZero: true
                    }
                }
            }
        });
    }
    
    // Function untuk update chart saat filter berubah
    function updateBarChart() {
        const chartType = document.getElementById('chartTypeSelector').value;
        const chartLabel = document.getElementById('chartTypeLabel');
        
        if (chartType === 'stock') {
            barChart.data.datasets[0].label = 'Total Stok';
            barChart.data.datasets[0].data = stockData;
            chartLabel.textContent = 'Total Stok per Kategori';
        } else {
            barChart.data.datasets[0].label = 'Nilai Inventori';
            barChart.data.datasets[0].data = valueData;
            chartLabel.textContent = 'Nilai Inventori per Kategori (Jutaan Rupiah)';
        }
        
        barChart.update();
    }
    
    // Initialize bar chart saat halaman load
    initBarChart();

    // 2. Category Distribution - Donut Chart (Data dari database)
    const categoryCtx = document.getElementById('categoryChart');
    
    const donutColors = ['#5B8DEE', '#2DD4BF', '#60A5FA', '#F59E0B', '#EF4444'];
    const categoryData = {!! json_encode($categoryDistribution) !!};
    
    new Chart(categoryCtx, {
        type: 'doughnut',
        data: {
            labels: categoryData.map(cat => cat.name),
            datasets: [{
                data: categoryData.map(cat => cat.count),
                backgroundColor: donutColors.slice(0, categoryData.length),
                borderWidth: 0,
                spacing: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            cutout: '75%',
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: '#fff',
                    titleColor: '#1f2937',
                    bodyColor: '#6b7280',
                    borderColor: '#e5e7eb',
                    borderWidth: 1,
                    padding: 12,
                    displayColors: true,
                    boxWidth: 10,
                    boxHeight: 10,
                    usePointStyle: true,
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.parsed || 0;
                            const dataset = context.dataset.data;
                            const total = dataset.reduce((acc, data) => acc + data, 0);
                            const percentage = ((value / total) * 100).toFixed(1);
                            return label + ': ' + value + ' produk (' + percentage + '%)';
                        }
                    }
                }
            }
        }
    });
</script>
@endsection
