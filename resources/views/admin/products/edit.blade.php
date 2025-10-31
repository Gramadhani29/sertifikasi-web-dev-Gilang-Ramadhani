@extends('admin.layout')

@section('title', 'Edit Produk')

@section('content')
<div style="max-width: 800px;">
    <a href="{{ route('admin.products.index') }}" class="btn btn-primary" style="margin-bottom: 20px;">← Kembali</a>

    <h2 style="color: #2c3e50; margin-bottom: 20px;">Edit Produk: {{ $product->name }}</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Terdapat kesalahan:</strong>
            <ul style="margin: 10px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="category_id">Kategori *</label>
            <select name="category_id" id="category_id" class="form-control" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="name">Nama Produk *</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $product->name) }}" required placeholder="Contoh: Samsung Galaxy S21">
        </div>

        <div class="form-group">
            <label for="description">Deskripsi</label>
            <textarea name="description" id="description" class="form-control" placeholder="Deskripsi produk...">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="form-group">
            <label for="price">Harga *</label>
            <input type="number" name="price" id="price" class="form-control" value="{{ old('price', $product->price) }}" required min="0" step="0.01" placeholder="0">
        </div>

        <div class="form-group">
            <label for="stock">Stok *</label>
            <input type="number" name="stock" id="stock" class="form-control" value="{{ old('stock', $product->stock) }}" required min="0" placeholder="0">
        </div>

        <div class="form-group">
            <label for="thumbnail">Thumbnail Produk</label>
            @if($product->thumbnail)
                <div style="margin-bottom: 10px;">
                    <img src="{{ asset('storage/' . $product->thumbnail) }}" alt="{{ $product->name }}" class="image-preview" id="currentImage">
                    <p style="color: #7f8c8d; font-size: 12px;">Thumbnail saat ini</p>
                </div>
            @endif
            <input type="file" name="thumbnail" id="thumbnail" class="form-control" accept="image/*" onchange="previewImage(event)">
            <small style="color: #7f8c8d;">Format: JPG, PNG, GIF. Maksimal 2MB. Kosongkan jika tidak ingin mengubah.</small>
            <img id="preview" src="" alt="" class="image-preview" style="display: none;">
        </div>

        <div style="display: flex; gap: 10px; margin-top: 30px;">
            <button type="submit" class="btn btn-success">Update Produk</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-danger">Batal</a>
        </div>
    </form>
</div>

<script>
function previewImage(event) {
    const preview = document.getElementById('preview');
    const currentImage = document.getElementById('currentImage');
    const file = event.target.files[0];
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
            if (currentImage) {
                currentImage.style.display = 'none';
            }
        }
        reader.readAsDataURL(file);
    }
}
</script>
@endsection
