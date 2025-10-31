@extends('admin.layout')

@section('title', 'Detail Produk')

@section('content')
<div style="margin-bottom: 20px;">
    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
        ← Kembali ke Daftar Produk
    </a>
</div>

<div class="card" style="background: white; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); overflow: hidden;">
    <!-- Header Card -->
    <div style="background: linear-gradient(135deg, #495057 0%, #343A40 100%); padding: 30px; color: white;">
        <h2 style="margin: 0 0 10px 0; font-size: 28px;">{{ $product->name }}</h2>
        <div style="display: flex; gap: 15px; align-items: center;">
            <span class="badge" style="background: rgba(255,255,255,0.3); color: white; padding: 8px 15px; border-radius: 20px; font-size: 14px;">
                {{ $product->category->name }}
            </span>
            <span style="font-size: 14px; opacity: 0.9;">
                Ditambahkan: {{ $product->created_at->format('d M Y, H:i') }}
            </span>
        </div>
    </div>

    <!-- Body Card -->
    <div style="padding: 30px;">
        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 30px;">
            <!-- Thumbnail -->
            <div>
                <h3 style="color: #212529; margin-bottom: 15px; font-size: 18px; border-bottom: 2px solid #DEE2E6; padding-bottom: 10px;">
                    Thumbnail Produk
                </h3>
                <div style="background: #F8F9FA; border-radius: 10px; padding: 20px; text-align: center;">
                    @if($product->thumbnail)
                        <img src="{{ asset('storage/' . $product->thumbnail) }}" 
                             alt="{{ $product->name}}"
                             style="max-width: 100%; height: auto; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                    @else
                        <div style="background: #DEE2E6; height: 200px; display: flex; align-items: center; justify-content: center; border-radius: 8px; color: #6C757D; font-size: 24px;">
                            IMG
                        </div>
                        <p style="color: #6C757D; margin-top: 10px;">Tidak ada thumbnail</p>
                    @endif
                </div>
            </div>

            <!-- Detail Info -->
            <div>
                <h3 style="color: #212529; margin-bottom: 15px; font-size: 18px; border-bottom: 2px solid #DEE2E6; padding-bottom: 10px;">
                    Informasi Detail
                </h3>
                
                <div style="display: grid; gap: 20px;">
                    <!-- Nama Produk -->
                    <div style="background: #F8F9FA; padding: 15px; border-radius: 8px; border-left: 4px solid #495057;">
                        <label style="color: #6C757D; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; display: block; margin-bottom: 5px;">
                            Nama Produk
                        </label>
                        <div style="color: #212529; font-size: 16px; font-weight: 600;">
                            {{ $product->name }}
                        </div>
                    </div>

                    <!-- Kategori -->
                    <div style="background: #F8F9FA; padding: 15px; border-radius: 8px; border-left: 4px solid #3498db;">
                        <label style="color: #6C757D; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; display: block; margin-bottom: 5px;">
                            Kategori
                        </label>
                        <div>
                            <span class="badge badge-primary" style="font-size: 14px;">
                                {{ $product->category->name }}
                            </span>
                        </div>
                    </div>

                    <!-- Harga -->
                    <div style="background: #F8F9FA; padding: 15px; border-radius: 8px; border-left: 4px solid #27ae60;">
                        <label style="color: #6C757D; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; display: block; margin-bottom: 5px;">
                            Harga
                        </label>
                        <div style="color: #27ae60; font-size: 24px; font-weight: 700;">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </div>
                    </div>

                    <!-- Stok -->
                    <div style="background: #F8F9FA; padding: 15px; border-radius: 8px; border-left: 4px solid #f39c12;">
                        <label style="color: #6C757D; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; display: block; margin-bottom: 5px;">
                            Stok Tersedia
                        </label>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <span style="color: #212529; font-size: 20px; font-weight: 600;">
                                {{ $product->stock }} Unit
                            </span>
                            @if($product->stock < 10)
                                <span class="badge badge-danger" style="font-size: 11px;">Stok Menipis!</span>
                            @elseif($product->stock < 50)
                                <span class="badge badge-warning" style="font-size: 11px;">Stok Terbatas</span>
                            @else
                                <span class="badge badge-success" style="font-size: 11px;">Stok Aman</span>
                            @endif
                        </div>
                    </div>

                    <!-- Deskripsi -->
                    <div style="background: #F8F9FA; padding: 15px; border-radius: 8px; border-left: 4px solid #343A40;">
                        <label style="color: #6C757D; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; display: block; margin-bottom: 8px;">
                            Deskripsi Produk
                        </label>
                        <div style="color: #212529; font-size: 14px; line-height: 1.6;">
                            @if($product->description)
                                {{ $product->description }}
                            @else
                                <span style="color: #6C757D; font-style: italic;">Tidak ada deskripsi</span>
                            @endif
                        </div>
                    </div>

                    <!-- Informasi Tambahan -->
                    <div style="background: #E9ECEF; padding: 15px; border-radius: 8px;">
                        <label style="color: #6C757D; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; display: block; margin-bottom: 8px;">
                            Informasi Tambahan
                        </label>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; font-size: 13px; color: #212529;">
                            <div>
                                <strong>ID Produk:</strong> #{{ $product->id }}
                            </div>
                            <div>
                                <strong>Nilai Stok:</strong> Rp {{ number_format($product->stock * $product->price, 0, ',', '.') }}
                            </div>
                            <div>
                                <strong>Dibuat:</strong> {{ $product->created_at->format('d/m/Y H:i') }}
                            </div>
                            <div>
                                <strong>Update Terakhir:</strong> {{ $product->updated_at->format('d/m/Y H:i') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div style="margin-top: 30px; padding-top: 20px; border-top: 2px solid #DEE2E6; display: flex; gap: 10px; justify-content: flex-end;">
            <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-warning" style="min-width: 120px;">
                Edit Produk
            </a>
            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" style="min-width: 120px;">
                    Hapus Produk
                </button>
            </form>
        </div>
    </div>
</div>

<style>
    .badge-primary {
        background: #3498db;
        color: white;
        padding: 6px 12px;
        border-radius: 4px;
    }
    .badge-warning {
        background: #f39c12;
        color: white;
    }
    .badge-danger {
        background: #e74c3c;
        color: white;
    }
    .badge-success {
        background: #27ae60;
        color: white;
    }
</style>
@endsection
