@extends('main')
@section('title', 'Product')
@section('breadcrumb', 'Product')
@section('page-title', 'Product')

@section('content')

{{-- ================= STYLE ================= --}}
<style>
/* CARD */
.product-card {
    border: none;
    border-radius: 18px;
    background: #fff;
    box-shadow: 0 10px 25px rgba(0,0,0,0.05);
    transition: 0.3s;
}

.product-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.08);
}

/* TABLE */
.table {
    border-collapse: separate;
    border-spacing: 0 10px;
}

.table thead th {
    border: none;
    font-size: 13px;
    color: #777;
    font-weight: 600;
}

.table tbody tr {
    background: #f9fafb;
    transition: 0.2s;
    border-radius: 12px;
}

.table tbody tr:hover {
    background: #eef2ff;
}

/* IMAGE */
.product-img {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 12px;
}

/* BUTTON */
.btn-primary {
    border-radius: 10px;
    padding: 8px 14px;
    font-size: 14px;
}

/* DROPDOWN */
.dropdown-menu {
    border-radius: 12px;
    border: none;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
}

/* STOCK COLOR */
.stock-safe {
    background: #dcfce7;
    color: #166534;
}

.stock-low {
    background: #fef9c3;
    color: #854d0e;
}

.stock-empty {
    background: #fee2e2;
    color: #991b1b;
}

/* MODAL */
.modal-content {
    border-radius: 16px;
    border: none;
}
</style>

<div class="container my-4">
    <div class="card product-card">
        <div class="card-body p-4">

            {{-- HEADER --}}
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <h5 class="fw-bold mb-0">Product List</h5>

                @if (Auth::user()->role == 'admin')
                <a class="btn btn-primary" href="{{ route('products.create') }}">
                    + Add Product
                </a>
                @endif
            </div>

            {{-- TABLE --}}
            <table class="table align-middle">
                <thead>
                    <tr class="text-center">
                        <th>#</th>
                        <th class="text-start">Product</th>
                        <th>Price</th>
                        <th>Stock</th>
                        @if (Auth::user()->role == 'admin')
                        <th>Action</th>
                        @endif
                    </tr>
                </thead>

                <tbody>
                    @forelse ($products as $index => $product)

                    @php
                        $stockClass = $product->stock == 0 
                            ? 'stock-empty' 
                            : ($product->stock <= 5 ? 'stock-low' : 'stock-safe');
                    @endphp

                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>

                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ asset('storage/' . $product->image) }}"
                                     class="product-img"
                                     alt="{{ $product->name }}">

                                <span class="fw-semibold">{{ $product->name }}</span>
                            </div>
                        </td>

                        <td class="text-center">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </td>

                        <td class="text-center">
                            <span class="badge px-3 py-2 {{ $stockClass }}">
                                {{ $product->stock }}
                            </span>
                        </td>

                        @if (Auth::user()->role == 'admin')
                        <td class="text-center">
                            <div class="dropdown">
                                <button class="btn btn-light border-0"
                                        data-bs-toggle="dropdown">
                                    <i class="mdi mdi-dots-vertical"></i>
                                </button>

                                <ul class="dropdown-menu">
                                    <li>
                                        <a class="dropdown-item"
                                           href="{{ route('products.edit', $product->id) }}">
                                            Edit
                                        </a>
                                    </li>

                                    <li>
                                        <button class="dropdown-item btn-update-stock"
                                            data-bs-toggle="modal"
                                            data-bs-target="#updateStockModal"
                                            data-id="{{ $product->id }}"
                                            data-name="{{ $product->name }}"
                                            data-stock="{{ $product->stock }}">
                                            Update Stock
                                        </button>
                                    </li>

                                    <li>
                                        <form action="{{ route('products.destroy', $product->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin hapus produk ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="dropdown-item text-danger">
                                                Delete
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </td>
                        @endif
                    </tr>

                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            Data produk kosong
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>
</div>

{{-- ================= MODAL ================= --}}
<div class="modal fade" id="updateStockModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Update Stok</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form id="updateStockForm" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" class="form-control" id="product_name" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Stok Baru</label>
                        <input type="number" class="form-control" name="stock" id="stock" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-primary">Simpan</button>
                </div>
            </form>

        </div>
    </div>
</div>

{{-- ================= SCRIPT ================= --}}
<script>
document.addEventListener("DOMContentLoaded", function () {
    let modal = document.getElementById("updateStockModal");
    let form = document.getElementById("updateStockForm");

    modal.addEventListener("show.bs.modal", function (event) {
        let button = event.relatedTarget;

        let id = button.getAttribute("data-id");
        let name = button.getAttribute("data-name");
        let stock = button.getAttribute("data-stock");

        document.getElementById("product_name").value = name;
        document.getElementById("stock").value = stock;

        form.action = `/product/${id}/updateStock`;
    });
});
</script>

@endsection