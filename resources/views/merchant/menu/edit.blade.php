@extends('layouts.merchant')

@section('title', 'Edit Menu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Edit Menu</h4>
    <a href="{{ route('merchant.menu.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="card p-4" style="max-width: 700px;">
    @if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('merchant.menu.update', $menu) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-12">
                <label class="form-label fw-semibold">Nama Menu <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $menu->name) }}" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                <select name="category" class="form-select @error('category') is-invalid @enderror" required>
                    <option value="makanan" @selected(old('category', $menu->category) == 'makanan')>Makanan</option>
                    <option value="minuman" @selected(old('category', $menu->category) == 'minuman')>Minuman</option>
                    <option value="paket" @selected(old('category', $menu->category) == 'paket')>Paket</option>
                </select>
                @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Harga per Porsi (Rp) <span class="text-danger">*</span></label>
                <input type="number" name="price" class="form-control @error('price') is-invalid @enderror"
                       value="{{ old('price', $menu->price) }}" min="0" step="500" required>
                @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Minimum Order (porsi) <span class="text-danger">*</span></label>
                <input type="number" name="min_order" class="form-control @error('min_order') is-invalid @enderror"
                       value="{{ old('min_order', $menu->min_order) }}" min="1" required>
                @error('min_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Foto Menu (biarkan kosong jika tidak diubah)</label>
                @if($menu->photo)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $menu->photo) }}" class="rounded" style="max-width:150px; max-height:100px; object-fit:cover;" alt="Current photo">
                    </div>
                @endif
                <input type="file" name="photo" class="form-control @error('photo') is-invalid @enderror" accept="image/*"
                       onchange="previewImage(this)">
                @error('photo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <img id="preview" src="" class="mt-2 rounded d-none" style="max-width: 150px; max-height: 100px;">
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold">Deskripsi <span class="text-danger">*</span></label>
                <textarea name="description" class="form-control @error('description') is-invalid @enderror"
                          rows="4" required>{{ old('description', $menu->description) }}</textarea>
                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-12">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_available" id="is_available"
                           @checked(old('is_available', $menu->is_available))>
                    <label class="form-check-label" for="is_available">Menu Tersedia</label>
                </div>
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i>Update Menu</button>
            <a href="{{ route('merchant.menu.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>

@push('scripts')
<script>
function previewImage(input) {
    const preview = document.getElementById('preview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => { preview.src = e.target.result; preview.classList.remove('d-none'); };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
@endsection
