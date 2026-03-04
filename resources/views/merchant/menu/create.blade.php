@extends('layouts.merchant')

@section('title', 'Tambah Menu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Tambah Menu Baru</h4>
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

    <form action="{{ route('merchant.menu.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">
            <div class="col-12">
                <label class="form-label fw-semibold">Nama Menu <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name') }}" placeholder="Nasi Gudeg Campuran, dll." required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                <select name="category" class="form-select @error('category') is-invalid @enderror" required>
                    <option value="">Pilih Kategori</option>
                    <option value="makanan" @selected(old('category') == 'makanan')>Makanan</option>
                    <option value="minuman" @selected(old('category') == 'minuman')>Minuman</option>
                    <option value="paket" @selected(old('category') == 'paket')>Paket</option>
                </select>
                @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Harga per Porsi (Rp) <span class="text-danger">*</span></label>
                <input type="number" name="price" class="form-control @error('price') is-invalid @enderror"
                       value="{{ old('price') }}" placeholder="25000" min="0" step="500" required>
                @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Minimum Order (porsi) <span class="text-danger">*</span></label>
                <input type="number" name="min_order" class="form-control @error('min_order') is-invalid @enderror"
                       value="{{ old('min_order', 10) }}" min="1" required>
                @error('min_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Foto Menu</label>
                <input type="file" name="photo" class="form-control @error('photo') is-invalid @enderror" accept="image/*"
                       onchange="previewImage(this)">
                @error('photo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <img id="preview" src="" class="mt-2 rounded d-none" style="max-width: 200px; max-height: 150px;">
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold">Deskripsi <span class="text-danger">*</span></label>
                <textarea name="description" class="form-control @error('description') is-invalid @enderror"
                          rows="4" placeholder="Deskripsi menu, bahan-bahan, dll." required>{{ old('description') }}</textarea>
                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-12">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_available" id="is_available" @checked(old('is_available', true))>
                    <label class="form-check-label" for="is_available">Menu Tersedia</label>
                </div>
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i>Simpan Menu</button>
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
