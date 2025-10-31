@extends('admin.layout')

@section('title', 'Daftar Produk')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2 style="color: #212529;">Semua Produk</h2>
    <div style="display: flex; gap: 10px;">
        <a href="{{ route('admin.reports.products') }}" class="btn btn-primary">Download PDF</a>
        <a href="{{ route('admin.products.create') }}" class="btn btn-success">+ Tambah Produk</a>
    </div>
</div>

<!-- Search Bar -->
<div style="margin-bottom: 25px;">
    <form action="{{ route('admin.products.index') }}" method="GET" style="display: flex; gap: 10px; max-width: 500px;">
        <div style="position: relative; flex: 1;">
            <input 
                type="text" 
                name="search" 
                value="{{ $search ?? '' }}"
                placeholder="🔍 Cari produk berdasarkan nama, deskripsi, atau kategori..." 
                style="width: 100%; padding: 12px 40px 12px 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; transition: all 0.3s;"
                onfocus="this.style.borderColor='#3498db'; this.style.boxShadow='0 0 0 3px rgba(52, 152, 219, 0.1)'"
                onblur="this.style.borderColor='#ddd'; this.style.boxShadow='none'"
            >
            @if($search)
            <a href="{{ route('admin.products.index') }}" 
               style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); color: #95a5a6; text-decoration: none; font-size: 18px; padding: 0 5px;"
               title="Clear search">
                ✕
            </a>
            @endif
        </div>
        <button type="submit" class="btn btn-primary" style="padding: 12px 24px; white-space: nowrap;">
            🔍 Cari
        </button>
    </form>
    
    @if($search)
    <div style="margin-top: 10px; color: #6b7280; font-size: 14px;">
        Hasil pencarian untuk: <strong>"{{ $search }}"</strong>
        @if($products->total() > 0)
            - Ditemukan {{ $products->total() }} produk
        @else
            - Tidak ada produk yang ditemukan
        @endif
    </div>
    @endif
</div>

<table>
    <thead>
        <tr>
            <th style="width: 50px;">ID</th>
            <th>Thumbnail</th>
            <th>Nama Produk</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
            <th style="width: 200px;">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($products as $product)
        <tr>
            <td>{{ $product->id }}</td>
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
            <td>
                <span style="background: #3498db; color: white; padding: 4px 10px; border-radius: 3px; font-size: 12px;">
                    {{ $product->category->name }}
                </span>
            </td>
            <td><strong>Rp {{ number_format($product->price, 0, ',', '.') }}</strong></td>
            <td>
                <span style="background: {{ $product->stock > 10 ? '#27ae60' : '#e74c3c' }}; color: white; padding: 4px 10px; border-radius: 3px; font-size: 12px;">
                    {{ $product->stock }}
                </span>
            </td>
            <td>
                <div class="action-buttons">
                    <a href="{{ route('admin.products.show', $product->id) }}" class="btn btn-info btn-sm" title="Detail">Detail</a>
                    <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-warning btn-sm" title="Edit">Edit</a>
                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus">Hapus</button>
                    </form>
                </div>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" style="text-align: center; color: #6C757D; padding: 40px;">
                <div style="font-size: 48px; margin-bottom: 10px; color: #CED4DA;">•</div>
                @if($search)
                    <p>Tidak ada produk yang cocok dengan pencarian "{{ $search }}"</p>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-primary" style="margin-top: 10px;">Lihat Semua Produk</a>
                @else
                    <p>Belum ada produk. Silakan tambahkan produk baru.</p>
                @endif
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

@if($products->hasPages())
<div style="margin-top: 30px;">
    {{ $products->links('vendor.pagination.custom') }}
</div>
@endif
@endsection
