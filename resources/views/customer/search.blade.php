@extends('layouts.customer')

@section('title', 'Cari Katering')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Cari Katering</h4>
</div>

{{-- Search Form --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <label class="form-label small">Kata Kunci</label>
                <input type="text" name="keyword" class="form-control" placeholder="Nama katering, jenis makanan..."
                       value="{{ request('keyword') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small">Kota</label>
                <select name="city" class="form-select">
                    <option value="">Semua Kota</option>
                    @foreach($cities as $city)
                        <option value="{{ $city }}" @selected(request('city') == $city)>{{ $city }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small">Jenis Makanan</label>
                <select name="food_type" class="form-select">
                    <option value="">Semua Jenis</option>
                    @foreach($foodTypes as $type)
                        <option value="{{ $type }}" @selected(request('food_type') == $type)>{{ $type }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end gap-2">
                <button class="btn btn-primary flex-grow-1"><i class="bi bi-search"></i> Cari</button>
                <a href="{{ route('customer.search') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

{{-- Results --}}
<div class="row g-4">
    @forelse($merchants as $merchant)
    <div class="col-md-4 col-lg-3">
        <div class="card merchant-card h-100">
            <div class="card-body p-3">
                <div class="text-center mb-3">
                    @if($merchant->logo)
                        <img src="{{ asset('storage/' . $merchant->logo) }}" width="64" height="64"
                             class="rounded-circle object-fit-cover border" alt="{{ $merchant->company_name }}">
                    @else
                        <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-1"
                             style="width:64px;height:64px;">
                            <i class="bi bi-shop fs-2 text-warning"></i>
                        </div>
                    @endif
                </div>
                <h6 class="fw-bold text-center mb-1">{{ $merchant->company_name }}</h6>
                <p class="text-muted text-center small mb-2"><i class="bi bi-geo-alt me-1"></i>{{ $merchant->city }}</p>
                @if($merchant->food_type)
                <div class="text-center mb-2">
                    <span class="badge bg-warning text-dark">{{ $merchant->food_type }}</span>
                </div>
                @endif
                <p class="text-muted small text-center mb-3">{{ Str::limit($merchant->description, 80) }}</p>
                <a href="{{ route('customer.search.merchant', $merchant->slug) }}" class="btn btn-sm btn-primary w-100">
                    <i class="bi bi-eye me-1"></i>Lihat Menu & Pesan
                </a>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center py-5">
        <i class="bi bi-search fs-1 text-muted"></i>
        <p class="text-muted mt-2">Tidak ada katering yang ditemukan.</p>
        <a href="{{ route('customer.search') }}" class="btn btn-outline-primary">Tampilkan Semua</a>
    </div>
    @endforelse
</div>

<div class="mt-4">{{ $merchants->links() }}</div>
@endsection
