@extends('layouts.merchant')

@section('title', 'Kelola Menu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Kelola Menu</h4>
    <a href="{{ route('merchant.menu.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Tambah Menu
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if($menus->isEmpty())
            <div class="text-center py-5">
                <i class="bi bi-menu-button-wide fs-1 text-muted"></i>
                <p class="text-muted mt-2">Belum ada menu. <a href="{{ route('merchant.menu.create') }}">Tambah menu pertama Anda!</a></p>
            </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Foto</th>
                        <th>Nama Menu</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Min. Order</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($menus as $menu)
                    <tr>
                        <td>
                            @if($menu->photo)
                                <img src="{{ asset('storage/' . $menu->photo) }}" width="50" height="50" class="rounded object-fit-cover" alt="{{ $menu->name }}">
                            @else
                                <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width:50px;height:50px;">
                                    <i class="bi bi-image text-muted"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $menu->name }}</div>
                            <small class="text-muted">{{ Str::limit($menu->description, 60) }}</small>
                        </td>
                        <td><span class="badge bg-secondary">{{ ucfirst($menu->category) }}</span></td>
                        <td class="fw-semibold">{{ $menu->formatted_price }}</td>
                        <td>{{ $menu->min_order }} porsi</td>
                        <td>
                            @if($menu->is_available)
                                <span class="badge bg-success">Tersedia</span>
                            @else
                                <span class="badge bg-secondary">Tidak Tersedia</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('merchant.menu.edit', $menu) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('merchant.menu.destroy', $menu) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus menu ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $menus->links() }}</div>
        @endif
    </div>
</div>
@endsection
